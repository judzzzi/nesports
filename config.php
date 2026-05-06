<?php
declare(strict_types=1);

/**
 * Префикс URL сайта без слэша в конце, напр. "/nesports", если открываете как http://localhost/nesports/
 * Пустая строка — вычисляется из SCRIPT_NAME (обычно не трогайте).
 */
const SITE_BASE_URI = '';

/** Сначала пробуется этот хост, затем запасные (см. script.php). Для OSPanel часто срабатывает имя модуля из «Модули». */
const DB_HOST = 'MySQL-8.0';
const DB_NAME = 'nesports';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';
/** Оставьте пустым для порта по умолчанию; если MySQL на нестандартном порту — укажите, например '3307'. */
const DB_PORT = '';
