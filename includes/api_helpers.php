<?php
declare(strict_types=1);

/**
 * Понятное сообщение об ошибке БД для JSON API (без утечки паролей).
 */
function api_db_error_hint(Throwable $e): string
{
    $m = $e->getMessage();
    if (str_contains($m, '1049') || stripos($m, 'Unknown database') !== false) {
        return 'База данных не найдена. Создайте nesports и импортируйте database/schema.sql (см. database/INSTALL.txt).';
    }
    if (str_contains($m, '2002') || stripos($m, 'Connection refused') !== false || stripos($m, 'actively refused') !== false) {
        return 'MySQL не запущен. Включите MySQL в OpenServer и перезапустите домен.';
    }
    if (str_contains($m, '1045') || stripos($m, 'Access denied') !== false) {
        return 'Доступ к MySQL отклонён. Проверьте логин и пароль в config.php.';
    }
    if (str_contains($m, "doesn't exist") || str_contains($m, "Unknown table") || str_contains($m, '1146')) {
        return 'Таблицы не созданы. Импортируйте database/schema.sql в базу nesports.';
    }

    return 'Ошибка записи в базу. Проверьте config.php, импорт schema.sql и логи PHP.';
}
