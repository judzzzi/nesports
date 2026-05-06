<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/page_bootstrap.php';

$n1 = get_news_item_for_page('pages/news.php');
$n2 = get_news_item_for_page('pages/news2.php');
$n3 = get_news_item_for_page('pages/news3.php');

$img1 = article_image_for_page('pages/news.php', 'assets/photos/5.png');
$img2 = article_image_for_page('pages/news2.php', 'assets/photos/6.png');
$img3 = article_image_for_page('pages/news3.php', 'assets/photos/7.png');

$alt1 = str_replace(["\r\n", "\r", "\n"], ' ', (string) ($n1['title'] ?? ''));
$alt2 = str_replace(["\r\n", "\r", "\n"], ' ', (string) ($n2['title'] ?? ''));
$alt3 = str_replace(["\r\n", "\r", "\n"], ' ', (string) ($n3['title'] ?? ''));

$subImg = db_asset_pages(get_subscribe_image_path());
?><!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Несспортс — футбол</title>

    <link rel="icon" type="image/png" href="<?php echo h($subImg); ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag() {
        dataLayer.push(arguments);
      }
      gtag("js", new Date());
      gtag("config", "G-XXXXXXXXXX");
    </script>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark custom-navbar">
      <div class="custom-nav-segments">
        <a class="custom-nav-segment custom-nav-logo" href="../index.php">
          <span>неспортс)</span>
          <span class="custom-nav-logo-caret" aria-hidden="true">▼</span>
        </a>
        <a class="custom-nav-segment active" href="football.php">футбол)</a>
        <a class="custom-nav-segment" href="#">гандбол)</a>
        <a class="custom-nav-segment" href="#">баскетбол)</a>
      </div>
    </nav>

    <main class="football-main news-bar">
      <h1 class="football-title">футбол)</h1>

      <div
        id="footballNewsCarousel"
        class="carousel slide football-carousel"
        data-bs-ride="carousel"
        data-bs-interval="4500"
        data-bs-wrap="true"
        aria-label="Новости футбола"
      >
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#footballNewsCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Слайд 1"
          ></button>
          <button type="button" data-bs-target="#footballNewsCarousel" data-bs-slide-to="1" aria-label="Слайд 2"></button>
          <button type="button" data-bs-target="#footballNewsCarousel" data-bs-slide-to="2" aria-label="Слайд 3"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <a class="football-carousel-slide" href="news.php" aria-label="Открыть новость 1">
              <div class="football-carousel-photo">
                <img src="<?php echo h($img1); ?>" alt="<?php echo h($alt1); ?>" />
              </div>
              <div class="football-carousel-caption">
                <?php echo nl2br(h((string) ($n1['title'] ?? '«Сельта» принимала «Лион» — сыграли 1:1'))); ?>
              </div>
            </a>
          </div>
          <div class="carousel-item">
            <a class="football-carousel-slide" href="news2.php" aria-label="Открыть новость 2">
              <div class="football-carousel-photo">
                <img src="<?php echo h($img2); ?>" alt="<?php echo h($alt2); ?>" />
              </div>
              <div class="football-carousel-caption">
                <?php echo nl2br(h((string) ($n2['title'] ?? 'Вальверде спрятал проблемы «Реала» — и еще забил «Сити» три.'))); ?>
              </div>
            </a>
          </div>
          <div class="carousel-item">
            <a class="football-carousel-slide" href="news3.php" aria-label="Открыть новость 3">
              <div class="football-carousel-photo">
                <img src="<?php echo h($img3); ?>" alt="<?php echo h($alt3); ?>" />
              </div>
              <div class="football-carousel-caption">
                <?php echo nl2br(h((string) ($n3['title'] ?? '«Штутгарт» дома проиграл «Порту» — 1:2'))); ?>
              </div>
            </a>
          </div>
        </div>

        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#footballNewsCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Предыдущая</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#footballNewsCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Следующая</span>
        </button>
      </div>
    </main>

    <footer class="custom-footer border-top py-3">
      <div class="news-bar position-relative">
        <div class="text-center text-muted small">
          © Несспортс
          <button
            type="button"
            class="btn btn-link footer-feedback-open"
            data-bs-toggle="modal"
            data-bs-target="#contactFeedbackModal"
          >
            обратная связь
          </button>
        </div>
        <button
          type="button"
          class="custom-subscribe-btn"
          data-bs-toggle="modal"
          data-bs-target="#subscribeModal"
          aria-label="Открыть форму подписки"
          title="Подписка"
        >
          <img src="<?php echo h($subImg); ?>" alt="Подписка" />
        </button>
      </div>
    </footer>

<?php include __DIR__ . '/../includes/pages_footer.php'; ?>
