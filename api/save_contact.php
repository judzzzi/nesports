<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/api_helpers.php';

function json_response(int $httpCode, bool $ok, ?string $error = null): void
{
    http_response_code($httpCode);
    $out = ['ok' => $ok];
    if ($error !== null) {
        $out['error'] = $error;
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        json_response(405, false, 'Только POST');
    }

    require_once __DIR__ . '/../script.php';

    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $message === '') {
        json_response(400, false, 'Заполните обязательные поля');
    }

    insert_contact_feedback($name, $phone !== '' ? $phone : null, $email, $message);
    json_response(200, true);
} catch (Throwable $e) {
    json_response(500, false, api_db_error_hint($e));
}
