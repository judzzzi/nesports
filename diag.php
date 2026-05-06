<?php
/**
 * Открой в браузере: http://твой-домен/diag.php
 * Покажет: связь с MySQL, число строк, есть ли файлы картинок, префикс URL.
 * После отладки файл можно удалить.
 */
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');
echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Диагностика nesports</title></head><body><pre>';

require_once __DIR__ . '/config.php';

echo "DB_HOST: " . DB_HOST . "\n";
echo "DB_NAME: " . DB_NAME . "\n";
echo "DB_USER: " . DB_USER . "\n\n";

require_once __DIR__ . '/script.php';

try {
    $n = (int) db()->query('SELECT COUNT(*) FROM news_items')->fetchColumn();
    echo "Таблица news_items: строк = {$n} (ожидается 7 после импорта schema.sql)\n";

    $f = (int) db()->query('SELECT COUNT(*) FROM feedback_submissions')->fetchColumn();
    echo "Таблица feedback_submissions: строк = {$f}\n\n";

    $home = (int) db()->query('SELECT COUNT(*) FROM news_items WHERE list_on_home = 1')->fetchColumn();
    echo "Карточек на главной (list_on_home=1): {$home} (ожидается 3: герой + 2 малых)\n\n";

    $ph = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'photos' . DIRECTORY_SEPARATOR . '1.png';
    echo 'Файл assets/photos/1.png на диске: ' . (is_readable($ph) ? 'есть' : 'НЕ НАЙДЕН — положи PNG в папку проекта') . "\n\n";

    echo 'site_base_uri(): "' . site_base_uri() . "\"\n";
    echo 'Пример URL картинки: ' . web_public_asset('assets/photos/1.png') . "\n\n";

    echo "<strong style=\"color:green\">Связь PHP → MySQL работает.</strong>\n";
} catch (Throwable $e) {
    echo "<strong style=\"color:red\">Ошибка:</strong> " . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    echo "\n\nПроверь: MySQL запущен в OSPanel, в config.php верные DB_HOST (имя модуля, напр. MySQL-8.0), DB_NAME = имя базы в phpMyAdmin.";
}

echo '</pre><p><small>Удали diag.php с сервера, когда разберёшься.</small></p></body></html>';
