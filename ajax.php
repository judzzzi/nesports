<?php
/**
 * Лабораторная №5: Ajax + PHP.
 * GET — список обращений из БД (таймер / кнопка) или GET ?news=1 — карточки новостей для главной (автообновление).
 * POST — сохранение данных формы (подписка или обратная связь) без перезагрузки, в ответе — актуальный список.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/api_helpers.php';

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/script.php';

/**
 * @return list<array<string, mixed>>
 */
function feedback_list_rows(): array
{
    $sql = 'SELECT id, form_type, full_name, phone, email, level, wishes, message, consent_yes, created_at
            FROM feedback_submissions
            ORDER BY id DESC
            LIMIT 100';

    return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * @param array{ok: bool, error?: string, items?: list<array<string, mixed>>} $payload
 */
function json_response(int $httpCode, array $payload): never
{
    if (!isset($payload['items'])) {
        try {
            $payload['items'] = feedback_list_rows();
        } catch (Throwable) {
            $payload['items'] = [];
        }
    }
    http_response_code($httpCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    try {
        if (isset($_GET['news'])) {
            $newsRows = get_news_items();
            foreach ($newsRows as $i => $row) {
                $newsRows[$i]['image_path'] = web_public_asset_versioned($row['image_path'] ?? '');
            }
            json_response(200, ['ok' => true, 'news' => $newsRows, 'items' => []]);
        }
        json_response(200, ['ok' => true, 'items' => feedback_list_rows()]);
    } catch (Throwable $e) {
        json_response(500, ['ok' => false, 'error' => api_db_error_hint($e), 'items' => []]);
    }
}

if ($method !== 'POST') {
    json_response(405, ['ok' => false, 'error' => 'Допустимы только GET и POST']);
}

try {
    if (array_key_exists('level', $_POST)) {
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $level = trim((string) ($_POST['level'] ?? ''));
        $wishes = trim((string) ($_POST['wishes'] ?? ''));
        $consent = isset($_POST['consent_yes']);

        if ($name === '' || $phone === '' || $email === '' || $level === '' || $wishes === '') {
            json_response(400, ['ok' => false, 'error' => 'Заполните все обязательные поля подписки']);
        }

        insert_subscribe_feedback($name, $phone, $email, $level, $wishes, $consent);
        json_response(200, ['ok' => true, 'items' => feedback_list_rows()]);
    }

    if (array_key_exists('message', $_POST)) {
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $message === '') {
            json_response(400, ['ok' => false, 'error' => 'Заполните обязательные поля обратной связи']);
        }

        insert_contact_feedback($name, $phone !== '' ? $phone : null, $email, $message);
        json_response(200, ['ok' => true, 'items' => feedback_list_rows()]);
    }

    json_response(400, ['ok' => false, 'error' => 'Не удалось определить тип формы']);
} catch (Throwable $e) {
    json_response(500, ['ok' => false, 'error' => api_db_error_hint($e)]);
}
