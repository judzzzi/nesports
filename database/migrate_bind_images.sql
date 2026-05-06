-- Уже существующая БД: добавить колонку, поправить ссылки .html → .php, добавить строки для иконки и футбольных новостей.
-- Выполняйте в phpMyAdmin по шагам; если колонка уже есть — пропустите ALTER.

ALTER TABLE news_items ADD COLUMN list_on_home TINYINT(1) NOT NULL DEFAULT 1 AFTER sort_order;

UPDATE news_items SET link_url = REPLACE(link_url, '.html', '.php') WHERE link_url LIKE '%.html';

INSERT IGNORE INTO news_items (title, image_path, link_url, card_type, sort_order, list_on_home) VALUES
('Иконка подписки и favicon', 'assets/photos/3.png', '_subscribe_icon', 'small', 0, 0),
('«Сельта» принимала «Лион» —\nсыграли 1:1', 'assets/photos/5.png', 'pages/news.php', 'small', 10, 0),
('Вальверде спрятал проблемы «Реала» —\nи еще забил «Сити» три.', 'assets/photos/6.png', 'pages/news2.php', 'small', 11, 0),
('«Штутгарт» дома проиграл «Порту» —\n1:2', 'assets/photos/7.png', 'pages/news3.php', 'small', 12, 0);

UPDATE news_items SET list_on_home = 0 WHERE link_url IN ('_subscribe_icon', 'pages/news.php', 'pages/news2.php', 'pages/news3.php');
UPDATE news_items SET list_on_home = 1 WHERE link_url IN ('pages/home-news.php', 'pages/home-news2.php', 'pages/home-news3.php');
