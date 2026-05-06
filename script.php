<?php
/**
 * Лабораторная №4: подключение к БД и выгрузка данных для страниц сайта.
 */
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/** Путь из БД: убираем ведущий /, слэши Windows, старый вид photos/ без assets/. */
function normalize_image_path_for_web(string $path): string
{
    $path = str_replace('\\', '/', trim($path));
    if ($path === '') {
        return 'assets/photos/3.png';
    }
    if (preg_match('#^https?://#i', $path) === 1) {
        return $path;
    }
    $path = ltrim($path, '/');
    if (strpos($path, 'assets/') !== 0 && strpos($path, 'photos/') === 0) {
        return 'assets/' . $path;
    }

    return $path;
}

/**
 * Префикс каталога сайта в URL (/nesports) или '' для корня виртуального хоста.
 * При ручной настройке задайте SITE_BASE_URI в config.php.
 */
function site_base_uri(): string
{
    if (defined('SITE_BASE_URI') && SITE_BASE_URI !== '') {
        return rtrim((string) SITE_BASE_URI, '/');
    }

    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $dir = dirname($script);
    if ($dir === '/' || $dir === '.' || $dir === '\\') {
        $cached = '';

        return $cached;
    }
    $dir = rtrim($dir, '/');
    $pagesSuffix = '/pages';
    $suffixLen = strlen($pagesSuffix);
    if ($suffixLen > 0 && substr($dir, -$suffixLen) === $pagesSuffix) {
        $dir = substr($dir, 0, -$suffixLen);
    }
    $cached = $dir === '/' ? '' : $dir;

    return $cached;
}

/** URL картинки/статики для src и href (работает из подпапки и с путями из phpMyAdmin). */
function web_public_asset(?string $dbPath): string
{
    $p = normalize_image_path_for_web((string) ($dbPath ?? ''));
    if (preg_match('#^https?://#i', $p) === 1) {
        return $p;
    }
    $base = site_base_uri();
    if ($base === '') {
        return '/' . $p;
    }

    return $base . '/' . $p;
}

/** Тот же URL + ?v=mtime, чтобы браузер не показывал старый кэш после замены PNG. */
function web_public_asset_versioned(?string $dbPath): string
{
    $norm = normalize_image_path_for_web((string) ($dbPath ?? ''));
    if (preg_match('#^https?://#i', $norm) === 1) {
        return $norm;
    }
    $url = web_public_asset($dbPath);
    $fs = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $norm);
    if (!is_readable($fs)) {
        return $url;
    }
    $sep = strpos($url, '?') === false ? '?' : '&';

    return $url . $sep . 'v=' . filemtime($fs);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $hosts = array_values(array_unique(array_merge(
        [DB_HOST],
        defined('DB_HOST_FALLBACKS') && is_array(DB_HOST_FALLBACKS) ? DB_HOST_FALLBACKS : [],
        [
            'MySQL-8.0',
            'MySQL-8.4',
            'MySQL-8.3',
            'MySQL-5.7',
            '127.0.0.1',
            'localhost',
        ]
    )));

    $port = (defined('DB_PORT') && DB_PORT !== '' && DB_PORT !== null)
        ? ';port=' . (string) DB_PORT
        : '';

    $last = null;
    foreach ($hosts as $host) {
        $dsn = sprintf(
            'mysql:host=%s%s;dbname=%s;charset=%s',
            $host,
            $port,
            DB_NAME,
            DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            $last = $e;
        }
    }

    throw $last ?? new PDOException('Не удалось подключиться к MySQL');
}

function news_items_has_list_on_home_column(): bool
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    try {
        $cols = db()->query('SHOW COLUMNS FROM news_items')->fetchAll(PDO::FETCH_COLUMN);
        $cached = in_array('list_on_home', $cols, true);
    } catch (Throwable) {
        $cached = false;
    }
    return $cached;
}

/**
 * Элементы главной страницы (список новостей) — для foreach в index.php.
 *
 * @return list<array{id:int, title:string, image_path:string, link_url:string, card_type:string, sort_order:int, list_on_home?:int}>
 */
function get_news_items(): array
{
    if (news_items_has_list_on_home_column()) {
        $sql = 'SELECT id, title, image_path, link_url, card_type, sort_order
                FROM news_items
                WHERE list_on_home = 1
                ORDER BY sort_order ASC, id ASC';
    } else {
        $sql = 'SELECT id, title, image_path, link_url, card_type, sort_order
                FROM news_items
                ORDER BY sort_order ASC, id ASC';
    }
    return db()->query($sql)->fetchAll();
}

/**
 * Одна запись по link_url (страница статьи, слайд футбола, служебные ключи вроде _subscribe_icon).
 *
 * @return array{id:int, title:string, image_path:string, link_url:string, card_type:string, sort_order:int}|null
 */
function get_news_item_by_link(string $linkUrl): ?array
{
    $sql = 'SELECT id, title, image_path, link_url, card_type, sort_order
            FROM news_items WHERE link_url = :u LIMIT 1';
    $stmt = db()->prepare($sql);
    $stmt->execute([':u' => $linkUrl]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row !== false ? $row : null;
}

/**
 * Та же запись, что и по точному link_url, но с подстановкой .php ↔ .html (старые импорты в phpMyAdmin).
 */
function get_news_item_for_page(string $canonicalLink): ?array
{
    $candidates = [$canonicalLink];
    if (substr($canonicalLink, -4) === '.php') {
        $candidates[] = substr($canonicalLink, 0, -4) . '.html';
    }
    if (substr($canonicalLink, -5) === '.html') {
        $candidates[] = substr($canonicalLink, 0, -5) . '.php';
    }
    $candidates = array_values(array_unique($candidates));
    foreach ($candidates as $u) {
        $row = get_news_item_by_link($u);
        if ($row !== null) {
            return $row;
        }
    }

    return null;
}

/** Иконка подписки / favicon: путь как в БД (от корня сайта). */
function get_subscribe_image_path(): string
{
    $row = get_news_item_by_link('_subscribe_icon');
    $p = trim((string) ($row['image_path'] ?? ''));
    return $p !== '' ? $p : 'assets/photos/3.png';
}

function insert_subscribe_feedback(
    string $fullName,
    string $phone,
    string $email,
    string $level,
    string $wishes,
    bool $consentYes
): void {
    $sql = 'INSERT INTO feedback_submissions
            (form_type, full_name, phone, email, level, wishes, message, consent_yes)
            VALUES (\'subscribe\', :name, :phone, :email, :level, :wishes, NULL, :consent)';
    $stmt = db()->prepare($sql);
    $stmt->execute([
        ':name' => $fullName,
        ':phone' => $phone,
        ':email' => $email,
        ':level' => $level,
        ':wishes' => $wishes,
        ':consent' => $consentYes ? 1 : 0,
    ]);
}

function insert_contact_feedback(
    string $fullName,
    ?string $phone,
    string $email,
    string $message
): void {
    $sql = 'INSERT INTO feedback_submissions
            (form_type, full_name, phone, email, level, wishes, message, consent_yes)
            VALUES (\'contact\', :name, :phone, :email, NULL, NULL, :message, 0)';
    $stmt = db()->prepare($sql);
    $stmt->execute([
        ':name' => $fullName,
        ':phone' => $phone === '' ? null : $phone,
        ':email' => $email,
        ':message' => $message,
    ]);
}
