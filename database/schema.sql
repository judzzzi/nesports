-- Лабораторная №4–5: MySQL (OpenServer). Импорт через phpMyAdmin или mysql CLI.
-- Если базу удалили: импортируйте весь файл — создастся nesports, таблицы и начальные строки.
-- Имя базы должно совпадать с DB_NAME в config.php (по умолчанию nesports).

CREATE DATABASE IF NOT EXISTS nesports CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nesports;

-- Картинки и ссылки страниц задаются в news_items (list_on_home = 1 только для блока на главной).

CREATE TABLE IF NOT EXISTS news_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title TEXT NOT NULL COMMENT 'Текст карточки, переводы строк как \n',
  image_path VARCHAR(255) NOT NULL,
  link_url VARCHAR(512) NOT NULL,
  card_type ENUM('hero', 'small') NOT NULL DEFAULT 'small',
  sort_order INT NOT NULL DEFAULT 0,
  list_on_home TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = показывать карточку на index.php',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_link_url (link_url)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS feedback_submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form_type ENUM('subscribe', 'contact') NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(64) DEFAULT NULL,
  email VARCHAR(255) NOT NULL,
  level VARCHAR(32) DEFAULT NULL,
  wishes TEXT DEFAULT NULL,
  message TEXT DEFAULT NULL,
  consent_yes TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO news_items (title, image_path, link_url, card_type, sort_order, list_on_home) VALUES
(
  '«Не думаю об этом». Вингер\n«Баварии» — о шансах на\n«Золотой мяч»',
  'assets/photos/1.png',
  'pages/home-news.php',
  'hero',
  1,
  1
),
(
  'Вратарь «Локомотива»\nМитрошкин опроверг\nПиняева после полученной\nтравмы',
  'assets/photos/4.png',
  'pages/home-news2.php',
  'small',
  2,
  1
),
(
  '51 очко Дончича с дабл-даблом\nпомогло Лейкерс обыграть\n«Чикаго»',
  'assets/photos/2.png',
  'pages/home-news3.php',
  'small',
  3,
  1
),
(
  'Иконка подписки и favicon',
  'assets/photos/3.png',
  '_subscribe_icon',
  'small',
  0,
  0
),
(
  '«Сельта» принимала «Лион» —\nсыграли 1:1',
  'assets/photos/5.png',
  'pages/news.php',
  'small',
  10,
  0
),
(
  'Вальверде спрятал проблемы «Реала» —\nи еще забил «Сити» три.',
  'assets/photos/6.png',
  'pages/news2.php',
  'small',
  11,
  0
),
(
  '«Штутгарт» дома проиграл «Порту» —\n1:2',
  'assets/photos/7.png',
  'pages/news3.php',
  'small',
  12,
  0
);
