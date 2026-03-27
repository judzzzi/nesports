/**
 * Лабораторная №3: обработка формы обратной связи, поиск по списку на главной.
 * Требуется Bootstrap 5 (модальные окна).
 */
(function () {
  "use strict";

  /**
   * Локальная часть: буквы, цифры и ._%+-
   * После @: только метки из букв и цифр, разделённые точкой (без «..», без точки в начале/конце домена).
   * Пример: user@mail.ru, a@sub1.domain.com — не проходит: den4ik@..ru
   */
  function validateEmail(value) {
    const s = String(value).trim();
    return /^[a-zA-Z0-9._%+\-]+@([a-zA-Z0-9]+\.)+[a-zA-Z]{2,}$/.test(s);
  }

  /** Мобильный РФ: 10 цифр с 9… или 11 с 7/8 и второй 9 */
  function validateRussianMobile(value) {
    const d = String(value).replace(/\D/g, "");
    if (d.length === 11 && (d[0] === "7" || d[0] === "8")) {
      return d[1] === "9" && /^\d{9}$/.test(d.slice(2));
    }
    if (d.length === 10) return d[0] === "9" && /^\d{9}$/.test(d.slice(1));
    return false;
  }

  function collectSubscribePayload(form) {
    const nameEl = form.querySelector('[name="name"]');
    const phoneEl = form.querySelector('[name="phone"]');
    const emailEl = form.querySelector('[name="email"]');
    const levelEl = form.querySelector('[name="level"]');
    const wishesEl = form.querySelector('[name="wishes"]');
    const consentYes = form.querySelector('input.form-check-input[type="checkbox"][value="yes"]');

    return {
      name: nameEl ? nameEl.value.trim() : "",
      phone: phoneEl ? phoneEl.value.trim() : "",
      email: emailEl ? emailEl.value.trim() : "",
      level: levelEl ? levelEl.value : "",
      wishes: wishesEl ? wishesEl.value.trim() : "",
      consentNewsletter: consentYes ? consentYes.checked : false,
    };
  }

  function collectContactPayload(form) {
    const nameEl = form.querySelector('[name="name"]');
    const phoneEl = form.querySelector('[name="phone"]');
    const emailEl = form.querySelector('[name="email"]');
    const messageEl = form.querySelector('[name="message"]');
    return {
      name: nameEl ? nameEl.value.trim() : "",
      phone: phoneEl ? phoneEl.value.trim() : "",
      email: emailEl ? emailEl.value.trim() : "",
      message: messageEl ? messageEl.value.trim() : "",
    };
  }

  function setFieldInvalid(field, invalid) {
    if (!field) return;
    field.classList.toggle("is-invalid", invalid);
    field.classList.toggle("is-valid", !invalid && field.value.trim() !== "");
  }

  function bindLiveValidation(form) {
    const phone = form.querySelector('[name="phone"]');
    const email = form.querySelector('[name="email"]');
    if (phone) {
      phone.addEventListener("input", function () {
        const v = phone.value.trim();
        if (v === "") {
          phone.classList.remove("is-invalid", "is-valid");
          return;
        }
        setFieldInvalid(phone, !validateRussianMobile(phone.value));
      });
    }
    if (email) {
      email.addEventListener("input", function () {
        const v = email.value.trim();
        if (v === "") {
          email.classList.remove("is-invalid", "is-valid");
          return;
        }
        setFieldInvalid(email, !validateEmail(email.value));
      });
    }
  }

  function showResultModal(success, message) {
    const el = document.getElementById("formResultModal");
    const body = document.getElementById("formResultModalBody");
    const title = document.getElementById("formResultModalLabel");
    if (!el || !body || typeof bootstrap === "undefined") {
      window.alert(message);
      return;
    }
    if (title) {
      title.textContent = success ? "Данные отправлены" : "Данные некорректны";
    }
    body.textContent = message;
    const modal = bootstrap.Modal.getOrCreateInstance(el);
    modal.show();
  }

  function hideModalById(id) {
    const el = document.getElementById(id);
    if (!el || typeof bootstrap === "undefined") return;
    const inst = bootstrap.Modal.getInstance(el);
    if (inst) inst.hide();
  }

  function validateSubscribeForm(form) {
    const payload = collectSubscribePayload(form);
    const errors = [];

    if (!payload.name) errors.push("Укажите ФИО.");
    if (!payload.phone) errors.push("Укажите номер телефона.");
    else if (!validateRussianMobile(payload.phone)) errors.push("Некорректный номер мобильного телефона (ожидается формат РФ, например +7 900 000-00-00).");

    if (!payload.email) errors.push("Укажите электронную почту.");
    else if (!validateEmail(payload.email)) {
      errors.push(
        "Некорректный e-mail: после @ допустимы только буквы и цифры в имени хоста (через точку), без «..»."
      );
    }

    if (!payload.level) errors.push("Выберите уровень подписки.");
    if (!payload.wishes) errors.push("Заполните пожелания к рассылке.");

    const phoneField = form.querySelector('[name="phone"]');
    const emailField = form.querySelector('[name="email"]');
    setFieldInvalid(phoneField, payload.phone !== "" && !validateRussianMobile(payload.phone));
    setFieldInvalid(emailField, payload.email !== "" && !validateEmail(payload.email));

    return { ok: errors.length === 0, payload, errors };
  }

  function validateContactForm(form) {
    const payload = collectContactPayload(form);
    const errors = [];

    if (!payload.name) errors.push("Укажите ФИО.");
    if (!payload.email) errors.push("Укажите электронную почту.");
    else if (!validateEmail(payload.email)) {
      errors.push(
        "Некорректный e-mail: после @ допустимы только буквы и цифры в имени хоста (через точку), без «..»."
      );
    }

    if (payload.phone && !validateRussianMobile(payload.phone)) {
      errors.push("Некорректный номер мобильного телефона (ожидается формат РФ или оставьте поле пустым).");
    }
    if (!payload.message) errors.push("Введите текст сообщения.");

    const phoneField = form.querySelector('[name="phone"]');
    const emailField = form.querySelector('[name="email"]');
    setFieldInvalid(phoneField, payload.phone !== "" && !validateRussianMobile(payload.phone));
    setFieldInvalid(emailField, payload.email !== "" && !validateEmail(payload.email));

    return { ok: errors.length === 0, payload, errors };
  }

  function initSubscribeForms() {
    document.querySelectorAll("#subscribeForm").forEach(function (form) {
      bindLiveValidation(form);

      form.addEventListener("submit", function (e) {
        e.preventDefault();

        const { ok, payload, errors } = validateSubscribeForm(form);

        console.log("Данные формы подписки (мяч):", payload);

        if (ok) {
          console.log("Подписка: форма проверена (демо, сервер не вызывается).");
          if (typeof gtag === "function") {
            gtag("event", "subscribe_form_success", { event_category: "form" });
          }
          hideModalById("subscribeModal");
          window.setTimeout(function () {
            showResultModal(
              true,
              "Спасибо! Подписка оформлена (учебный проект — данные не уходят на сервер)."
            );
          }, 350);
        } else {
          const msg = errors.join(" ");
          console.warn("Ошибка валидации подписки:", errors);
          if (typeof gtag === "function") {
            gtag("event", "subscribe_form_error", { event_category: "form" });
          }
          showResultModal(false, msg);
        }
      });
    });
  }

  function initContactForms() {
    document.querySelectorAll("#contactForm").forEach(function (form) {
      bindLiveValidation(form);

      form.addEventListener("submit", function (e) {
        e.preventDefault();

        const { ok, payload, errors } = validateContactForm(form);

        console.log("Данные формы обратной связи:", payload);

        if (ok) {
          console.log("Обратная связь: форма проверена (демо, сервер не вызывается).");
          if (typeof gtag === "function") {
            gtag("event", "contact_form_success", { event_category: "form" });
          }
          hideModalById("contactFeedbackModal");
          window.setTimeout(function () {
            showResultModal(
              true,
              "Сообщение принято (учебный проект — запрос не отправляется на сервер)."
            );
          }, 350);
        } else {
          const msg = errors.join(" ");
          console.warn("Ошибка валидации обратной связи:", errors);
          if (typeof gtag === "function") {
            gtag("event", "contact_form_error", { event_category: "form" });
          }
          showResultModal(false, msg);
        }
      });
    });
  }

  function initNewsSearch() {
    const input = document.getElementById("newsSearchFilter");
    if (!input) return;

    /**
     * Оставляем только буквы и цифры (Unicode), без кавычек, тире, скобок и т.п.
     * Тогда «локомотив» находится в «Локомотива» и в ««Локомотива»».
     */
    function lettersAndDigitsOnly(s) {
      return String(s || "")
        .toLowerCase()
        .replace(/[^\p{L}\p{N}]/gu, "");
    }

    /** Слова из запроса (пустой запрос → показать всё) */
    function queryTokens(q) {
      const raw = String(q || "")
        .trim()
        .toLowerCase()
        .split(/\s+/)
        .map(function (t) {
          return lettersAndDigitsOnly(t);
        })
        .filter(function (t) {
          return t.length > 0;
        });
      return raw;
    }

    function setColumnsVisible(grid, filterActive) {
      if (!grid) return;
      if (!filterActive) {
        grid.classList.remove("home-grid--single");
        grid.querySelectorAll("section, aside.home-right-stack").forEach(function (el) {
          el.style.display = "";
        });
        return;
      }
      grid.querySelectorAll("section").forEach(function (section) {
        const cards = section.querySelectorAll(".home-card");
        const anyVisible = Array.prototype.some.call(cards, function (c) {
          return c.style.display !== "none";
        });
        section.style.display = anyVisible ? "" : "none";
      });
      const aside = grid.querySelector(".home-right-stack");
      if (aside) {
        const cards = aside.querySelectorAll(".home-card");
        const anyVisible = Array.prototype.some.call(cards, function (c) {
          return c.style.display !== "none";
        });
        aside.style.display = anyVisible ? "" : "none";
      }
      const visibleCards = Array.prototype.filter.call(grid.querySelectorAll(".home-card"), function (c) {
        return c.style.display !== "none";
      });
      grid.classList.toggle("home-grid--single", visibleCards.length === 1);
    }

    function applyFilter() {
      const tokens = queryTokens(input.value);
      const grid = document.querySelector(".home-grid");

      document.querySelectorAll(".home-card").forEach(function (card) {
        const hay = lettersAndDigitsOnly(card.textContent || "");
        if (tokens.length === 0) {
          card.style.display = "";
          return;
        }
        const match = tokens.every(function (word) {
          return hay.indexOf(word) !== -1;
        });
        card.style.display = match ? "" : "none";
      });

      setColumnsVisible(grid, tokens.length > 0);
    }

    input.addEventListener("input", applyFilter);
    input.addEventListener("search", applyFilter);
  }

  document.addEventListener("DOMContentLoaded", function () {
    initSubscribeForms();
    initContactForms();
    initNewsSearch();
  });
})();
