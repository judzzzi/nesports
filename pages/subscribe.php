<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/page_bootstrap.php';

$subImg = db_asset_pages(get_subscribe_image_path());
?><!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Неспортс — подписка</title>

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
        <a class="custom-nav-segment" href="football.php">футбол)</a>
        <a class="custom-nav-segment" href="#">гандбол)</a>
        <a class="custom-nav-segment" href="#">баскетбол)</a>
      </div>
    </nav>

    <main class="news-bar py-5">
      <div class="py-5">
        <h1 class="text-center fw-bold" style="color: var(--green); margin-bottom: 0">Подписка</h1>
      </div>
    </main>

    <footer class="custom-footer border-top py-3">
      <div class="news-bar position-relative">
        <div class="text-center text-muted small">
          © Неспортс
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

<?php
ob_start();
include __DIR__ . '/../includes/pages_footer.php';
$footerHtml = ob_get_clean();
$inject = '<script>document.addEventListener("DOMContentLoaded",function(){var el=document.getElementById("subscribeModal");if(el&&typeof bootstrap!=="undefined"){bootstrap.Modal.getOrCreateInstance(el).show();}});</script>';
echo str_replace('</body>', $inject . "\n  </body>", $footerHtml);
