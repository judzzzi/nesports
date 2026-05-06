<?php
/**
 * Скопируйте в config.php и укажите доступ к MySQL (OpenServer: домен OSPanel, пользователь root и т.д.).
 */
declare(strict_types=1);

/* Если сайт в подпапке: const SITE_BASE_URI = '/nesports'; иначе оставьте ''. */
const SITE_BASE_URI = '';

/* OSPanel: DB_HOST = имя модуля MySQL из меню «Модули» (MySQL-8.0 и т.д.) или 127.0.0.1. script.php перебирает типичные варианты. */
const DB_HOST = 'MySQL-8.0';
const DB_NAME = 'nesports';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';
const DB_PORT = '';
