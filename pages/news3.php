<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/page_bootstrap.php';

$pageLink = 'pages/news3.php';
$articleImg = article_image_for_page($pageLink, 'assets/photos/7.png');
$subImg = db_asset_pages(get_subscribe_image_path());
?><!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Несспортс — новость 3</title>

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

    <main class="news-bar py-4">
      <h1 class="custom-news-title fs-2">«Штутгарт» дома проиграл «Порту» — 1:2</h1>

      <div class="row align-items-center g-4">
        <section class="col-lg-7">
          <p class="text-muted" style="font-size: 18px; line-height: 1.5; margin-bottom: 0">
            Подопечные «Штутгарта» первыми создали несколько опасных моментов, но ближе к концовке
            матча «Порту» перехватил инициативу. Гости точнее воспользовались моментами в атаке и сумели
            удержать преимущество до финального свистка, несмотря на давление хозяев во второй половине.
          </p>
        </section>

        <aside class="col-lg-5">
          <div class="custom-photo-right">
            <img src="<?php echo h($articleImg); ?>" alt="Фото для новости" />
          </div>
        </aside>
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
