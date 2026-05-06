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
    <script src="../assets/js/script.js"></script>
  </body>
</html>
