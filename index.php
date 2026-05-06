<?php
declare(strict_types=1);

require_once __DIR__ . '/script.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$dbError = null;
try {
    $newsItems = get_news_items();
} catch (Throwable $e) {
    $newsItems = [];
    $dbError = 'Не удалось подключиться к базе. Создайте БД и импортируйте database/schema.sql, проверьте config.php.';
}

$hero = null;
$smalls = [];
foreach ($newsItems as $row) {
    if (($row['card_type'] ?? '') === 'hero') {
        $hero = $row;
    } else {
        $smalls[] = $row;
    }
}

$subscribeIcon = web_public_asset_versioned('assets/photos/3.png');
if ($dbError === null) {
    try {
        $subscribeIcon = web_public_asset_versioned(get_subscribe_image_path());
    } catch (Throwable) {
    }
}
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Неспортс — главная</title>

    <link rel="icon" type="image/png" href="<?php echo h($subscribeIcon); ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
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
        <a class="custom-nav-segment custom-nav-logo" href="index.php">
          <span>неспортс)</span>
          <span class="custom-nav-logo-caret" aria-hidden="true">▼</span>
        </a>
        <a class="custom-nav-segment" href="pages/football.php">футбол)</a>
        <a class="custom-nav-segment" href="#">гандбол)</a>
        <a class="custom-nav-segment" href="#">баскетбол)</a>
      </div>
    </nav>

    <main class="home-page news-bar">
      <?php if ($dbError !== null) : ?>
        <div class="alert alert-warning" role="alert"><?php echo h($dbError); ?></div>
      <?php endif; ?>

      <div class="mb-3">
        <label for="newsSearchFilter" class="form-label fw-bold">Поиск по новостям</label>
        <input
          type="text"
          id="newsSearchFilter"
          class="form-control"
          placeholder="Введите слово из заголовка — список отфильтруется"
          autocomplete="off"
        />
      </div>
      <div class="home-grid">
        <?php if ($hero !== null) : ?>
        <section>
          <a class="home-card home-card--hero" href="<?php echo h($hero['link_url']); ?>">
            <img src="<?php echo h(web_public_asset_versioned($hero['image_path'] ?? '')); ?>" alt="" />
            <div class="home-card-text"><?php echo nl2br(h($hero['title'])); ?></div>
          </a>
        </section>
        <?php endif; ?>

        <aside class="home-right-stack">
          <?php foreach ($smalls as $item) : ?>
          <a class="home-card home-card--small" href="<?php echo h($item['link_url']); ?>">
            <img src="<?php echo h(web_public_asset_versioned($item['image_path'] ?? '')); ?>" alt="" />
            <div class="home-card-text"><?php echo nl2br(h($item['title'])); ?></div>
          </a>
          <?php endforeach; ?>
        </aside>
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
          <img src="<?php echo h($subscribeIcon); ?>" alt="Подписка" />
        </button>
      </div>
    </footer>

    <div
      class="modal fade custom-subscribe-modal"
      id="subscribeModal"
      tabindex="-1"
      aria-labelledby="subscribeModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-subscribe-backdrop-blur">
          <div class="modal-header">
            <div class="w-100">
              <div class="text-center text-muted small mb-1">домашняя страница &gt; подписка &gt; оформление</div>
              <h2 class="modal-title text-center fs-5 mb-0" id="subscribeModalLabel">заполните данные</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
          </div>

          <div class="modal-body">
            <form id="subscribeForm" class="row g-3 subscribe-form" action="#" method="post" novalidate>
              <div class="col-12">
                <label class="form-label fw-bold" for="feedbackName">ФИО</label>
                <input
                  class="form-control"
                  type="text"
                  name="name"
                  id="feedbackName"
                  placeholder="Иванов Иван Иванович"
                  maxlength="120"
                  required
                  autocomplete="name"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="feedbackPhone">НОМЕР ТЕЛЕФОНА</label>
                <input
                  class="form-control"
                  type="tel"
                  name="phone"
                  id="feedbackPhone"
                  placeholder="+7 900 000-00-00"
                  required
                  autocomplete="tel"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="feedbackEmail">ЭЛЕКТРОННАЯ ПОЧТА</label>
                <input
                  class="form-control"
                  type="email"
                  name="email"
                  id="feedbackEmail"
                  placeholder="example@email.com"
                  required
                  autocomplete="email"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="feedbackLevel">ВЫБЕРИТЕ УРОВЕНЬ ПОДПИСКИ</label>
                <select class="form-select" name="level" id="feedbackLevel" required>
                  <option value="" selected disabled>выберите...</option>
                  <option value="football">футболист</option>
                  <option value="fan">спортсмен</option>
                  <option value="expert">диванный эксперт</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="feedbackWishes">ПОЖЕЛАНИЯ В РАССЫЛКЕ</label>
                <textarea
                  class="form-control"
                  name="wishes"
                  id="feedbackWishes"
                  rows="3"
                  placeholder="Напишите пожелания..."
                  required
                ></textarea>
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="consent_yes" value="1" id="consentYes" checked />
                  <label class="form-check-label" for="consentYes">Я согласен получать рассылки</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="no" id="consentNo" />
                  <label class="form-check-label" for="consentNo">Я не получаю рассылки</label>
                </div>
              </div>

              <div class="col-12 text-center">
                <button class="btn btn-primary px-5" type="submit">ОТПРАВИТЬ</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div
      class="modal fade custom-subscribe-modal"
      id="contactFeedbackModal"
      tabindex="-1"
      aria-labelledby="contactFeedbackModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-subscribe-backdrop-blur">
          <div class="modal-header">
            <div class="w-100">
              <div class="text-center text-muted small mb-1">обратная связь</div>
              <h2 class="modal-title text-center fs-5 mb-0" id="contactFeedbackModalLabel">напишите нам</h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
          </div>
          <div class="modal-body">
            <form id="contactForm" class="row g-3 contact-form" action="#" method="post" novalidate>
              <div class="col-12">
                <label class="form-label fw-bold" for="contactName">ФИО</label>
                <input
                  class="form-control"
                  type="text"
                  name="name"
                  id="contactName"
                  placeholder="Иванов Иван Иванович"
                  maxlength="120"
                  required
                  autocomplete="name"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="contactEmail">ЭЛЕКТРОННАЯ ПОЧТА</label>
                <input
                  class="form-control"
                  type="email"
                  name="email"
                  id="contactEmail"
                  placeholder="example@email.com"
                  required
                  autocomplete="email"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="contactPhone">ТЕЛЕФОН</label>
                <span class="d-block small text-muted mb-1">необязательно; если указан — проверяется как мобильный РФ</span>
                <input
                  class="form-control"
                  type="tel"
                  name="phone"
                  id="contactPhone"
                  placeholder="+7 900 000-00-00"
                  autocomplete="tel"
                />
              </div>
              <div class="col-12">
                <label class="form-label fw-bold" for="contactMessage">СООБЩЕНИЕ</label>
                <textarea
                  class="form-control"
                  name="message"
                  id="contactMessage"
                  rows="4"
                  placeholder="Ваш вопрос, замечание или предложение..."
                  required
                ></textarea>
              </div>
              <div class="col-12 text-center">
                <button class="btn btn-primary px-5" type="submit">ОТПРАВИТЬ</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div
      class="modal fade"
      id="formResultModal"
      tabindex="-1"
      aria-labelledby="formResultModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title fs-5" id="formResultModalLabel">Результат</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
          </div>
          <div class="modal-body" id="formResultModalBody"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
  </body>
</html>
