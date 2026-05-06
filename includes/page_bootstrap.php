<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/script.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Путь image_path из БД → готовый URL с cache-bust (как на главной). */
function db_asset_pages(string $dbPath): string
{
    return web_public_asset_versioned($dbPath);
}

/**
 * Картинка статьи/карусели: только из news_items.image_path по link_url страницы (или .html-вариант в БД).
 */
function article_image_for_page(string $pageLink, string $fallbackDbPath): string
{
    $row = get_news_item_for_page($pageLink);
    $path = ($row !== null && !empty($row['image_path'])) ? trim((string) $row['image_path']) : '';
    return db_asset_pages($path !== '' ? $path : $fallbackDbPath);
}
