/**
 * Лаб. №3–5: формы, поиск по новостям, Ajax (jQuery) — см. ajax.php.
 * Нужны jQuery 3 и Bootstrap 5.
 */
(function () {
  "use strict";

  /** Интервал опроса БД без перезагрузки страницы (мс). */
  var DB_POLL_MS = 1500;

  function ajaxPhpUrl() {
    return /\/pages\//.test(window.location.pathname || "") ? "../ajax.php" : "ajax.php";
  }

  function escapeHtml(s) {
    return String(s)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function nl2brEscaped(text) {
    return escapeHtml(String(text || "")).replace(/\r\n|\r|\n/g, "<br />");
  }

  /** Перерисовка главной сетки из ответа ajax.php?news=1 (как в index.php). */
  function renderHomeGridFromNews(rows) {
    var grid = document.querySelector(".home-grid");
    if (!grid || !rows) return;

    var hero = null;
    var smalls = [];
    rows.forEach(function (row) {
      if (row.card_type === "hero") hero = row;
      else smalls.push(row);
    });

    var parts = [];
    if (hero) {
      parts.push('<section><a class="home-card home-card--hero" href="' + escapeHtml(hero.link_url || "") + '">');
      parts.push('<img src="' + escapeHtml(hero.image_path || "") + '" alt="" />');
      parts.push('<div class="home-card-text">' + nl2brEscaped(hero.title) + "</div>");
      parts.push("</a></section>");
    }
    parts.push('<aside class="home-right-stack">');
    smalls.forEach(function (item) {
      parts.push('<a class="home-card home-card--small" href="' + escapeHtml(item.link_url || "") + '">');
      parts.push('<img src="' + escapeHtml(item.image_path || "") + '" alt="" />');
      parts.push('<div class="home-card-text">' + nl2brEscaped(item.title) + "</div>");
      parts.push("</a>");
    });
    parts.push("</aside>");
    grid.innerHTML = parts.join("");

    var input = document.getElementById("newsSearchFilter");
    if (input && input.value && input.value.trim()) {
      input.dispatchEvent(new Event("input", { bubbles: true }));
    }
  }

  function loadNewsFromDbAjax() {
    if (typeof window.jQuery === "undefined") return;
    if (!document.querySelector(".home-grid")) return;

    window.jQuery.get(ajaxPhpUrl() + "?news=1", function (data) {
      if (data && data.ok && data.news) {
        renderHomeGridFromNews(data.news);
      }
    }, "json");
  }

  function initNewsDbAutoRefresh() {
    if (typeof window.jQuery === "undefined") return;
    if (!document.querySelector(".home-grid")) return;

    window.setInterval(loadNewsFromDbAjax, DB_POLL_MS);
  }

  function renderAjaxFeedbackItems(items) {
    var $el = window.jQuery ? jQuery("#ajaxFeedbackList") : null;
    if (!$el || !$el.length) return;

    if (!items || !items.length) {
      $el.html('<p class="text-muted mb-0">Пока нет записей из форм.</p>');
      return;
    }

    var parts = ['<ul class="list-group list-group-flush border rounded overflow-hidden">'];
    items.forEach(function (row) {
      var typeLabel = row.form_type === "subscribe" ? "Подписка" : "Обратная связь";
      var line2 =
        row.form_type === "subscribe"
          ? "уровень: " + escapeHtml(row.level || "—")
          : escapeHtml((row.message || "").slice(0, 120)) + (String(row.message || "").length > 120 ? "…" : "");
      parts.push(
        '<li class="list-group-item py-2 px-3">' +
          '<div class="fw-semibold">' +
          escapeHtml(typeLabel) +
          " · " +
          escapeHtml(row.full_name || "") +
          "</div>" +
          '<div class="text-muted small">' +
          escapeHtml(row.email || "") +
          (row.phone ? " · " + escapeHtml(row.phone) : "") +
          "</div>" +
          '<div class="small mt-1">' +
          line2 +
          "</div>" +
          '<div class="text-muted small mt-1">' +
          escapeHtml(String(row.created_at || "")) +
          "</div>" +
          "</li>"
      );
    });
    parts.push("</ul>");
    $el.html(parts.join(""));
  }

  function loadFeedbackListAjax() {
    var $status = window.jQuery ? jQuery("#ajaxFeedbackStatus") : null;
    if ($status && $status.length) {
      $status.text("Загрузка…");
    }
    window.jQuery
      .get(ajaxPhpUrl(), function (data) {
        if (data && data.ok && data.items) {
          renderAjaxFeedbackItems(data.items);
          if ($status && $status.length) {
            $status.text("Обновлено; следующее — через 15 с");
          }
        } else {
          renderAjaxFeedbackItems([]);
          if ($status && $status.length) {
            $status.text(data && data.error ? data.error : "Ошибка ответа");
          }
        }
      }, "json")
      .fail(function () {
        jQuery("#ajaxFeedbackList").html(
          '<p class="text-danger mb-0">Не удалось загрузить список. Проверьте ajax.php и MySQL.</p>'
        );
        if ($status && $status.length) {
          $status.text("Ошибка сети");
        }
      });
  }

  function initAjaxFeedbackPanel() {
    if (typeof window.jQuery === "undefined") return;
    if (!jQuery("#ajaxFeedbackList").length) return;

    loadFeedbackListAjax();
    window.setInterval(loadFeedbackListAjax, DB_POLL_MS);

    jQuery("#ajaxFeedbackRefreshBtn").on("click", function () {
      loadFeedbackListAjax();
    });
  }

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
    const consentYes = form.querySelector('input[name="consent_yes"]');

    return {
      name: nameEl ? nameEl.value.trim() : "",
      phone: phoneEl ? phoneEl.value.trim() : "",
      email: emailEl ? emailEl.value.trim() : "",
      level: levelEl ? levelEl.value : "",
      wishes: wishesEl ? wishesEl.value.trim() : "",
      consentNewsletter: consentYes ? consentYes.checked : false,
    };
  }

  function postFormAjax(form) {
    return window.jQuery.ajax({
      url: ajaxPhpUrl(),
      type: "POST",
      data: new FormData(form),
      processData: false,
      contentType: false,
      dataType: "json",
    });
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
          postFormAjax(form)
            .done(function (data) {
              if (!data || !data.ok) {
                showResultModal(false, (data && data.error) || "Ошибка сервера");
                return;
              }
              if (data.items) {
                renderAjaxFeedbackItems(data.items);
              }
              console.log("Подписка: данные сохранены через ajax.php.");
              if (typeof gtag === "function") {
                gtag("event", "subscribe_form_success", { event_category: "form" });
              }
              hideModalById("subscribeModal");
              window.setTimeout(function () {
                showResultModal(true, "Спасибо! Подписка оформлена, данные сохранены.");
              }, 350);
            })
            .fail(function (xhr) {
              console.error(xhr);
              var data = xhr.responseJSON;
              if (data && data.items) {
                renderAjaxFeedbackItems(data.items);
              }
              var msg = "Не удалось сохранить на сервере (ajax.php).";
              if (data && data.error) {
                msg = data.error;
              }
              showResultModal(false, msg);
            });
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
          postFormAjax(form)
            .done(function (data) {
              if (!data || !data.ok) {
                showResultModal(false, (data && data.error) || "Ошибка сервера");
                return;
              }
              if (data.items) {
                renderAjaxFeedbackItems(data.items);
              }
              console.log("Обратная связь: данные сохранены через ajax.php.");
              if (typeof gtag === "function") {
                gtag("event", "contact_form_success", { event_category: "form" });
              }
              hideModalById("contactFeedbackModal");
              window.setTimeout(function () {
                showResultModal(true, "Сообщение принято и сохранено.");
              }, 350);
            })
            .fail(function (xhr) {
              console.error(xhr);
              var data = xhr.responseJSON;
              if (data && data.items) {
                renderAjaxFeedbackItems(data.items);
              }
              var msg = "Не удалось сохранить на сервере (ajax.php).";
              if (data && data.error) {
                msg = data.error;
              }
              showResultModal(false, msg);
            });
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
    if (typeof window.jQuery === "undefined") {
      console.error("Подключите jQuery перед assets/js/script.js (лаб. №5).");
    }
    initSubscribeForms();
    initContactForms();
    initNewsSearch();
    initNewsDbAutoRefresh();
    initAjaxFeedbackPanel();
  });
})();
