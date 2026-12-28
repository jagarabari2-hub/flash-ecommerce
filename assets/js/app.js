/*
 * FLASH storefront - small progressive enhancements.
 * Every feature works without this file (plain forms + server redirects);
 * this just makes adding to the cart faster. No libraries, no inline scripts.
 */
(function () {
  'use strict';

  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  /* ---- toast ---- */
  function toast(message, isError) {
    var area = document.querySelector('.toast-area');
    if (!area) {
      area = document.createElement('div');
      area.className = 'toast-area';
      area.setAttribute('role', 'status');
      area.setAttribute('aria-live', 'polite');
      document.body.appendChild(area);
    }
    var el = document.createElement('div');
    el.className = 'toast' + (isError ? ' is-error' : '');
    el.textContent = message;                 // textContent: never interpreted as HTML
    area.appendChild(el);
    setTimeout(function () { el.remove(); }, 3500);
  }

  function setCartCount(count) {
    document.querySelectorAll('[data-cart-count]').forEach(function (badge) {
      badge.textContent = count;
      badge.hidden = !count;
    });
  }

  /* ---- add to cart without a page reload ---- */
  document.addEventListener('submit', function (event) {
    var form = event.target;

    if (form.matches('[data-confirm]') && !window.confirm(form.getAttribute('data-confirm'))) {
      event.preventDefault();
      return;
    }
    if (!form.matches('[data-cart-form]') || !window.fetch) { return; }

    event.preventDefault();
    var button = form.querySelector('button[type="submit"]');
    if (button) { button.disabled = true; }

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'Accept': 'application/json', 'X-CSRF-Token': csrf },
      credentials: 'same-origin'
    })
      .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
      .then(function (r) {
        if (typeof r.data.count === 'number') { setCartCount(r.data.count); }
        toast(r.data.message || (r.ok ? 'Added to cart.' : 'Something went wrong.'), !r.ok);
      })
      .catch(function () {
        form.removeAttribute('data-cart-form');   // network/parse problem: do a normal submit instead
        form.submit();
      })
      .then(function () { if (button) { button.disabled = false; } });
  });

  /* ---- cart: save quantity as soon as it changes ---- */
  document.addEventListener('change', function (event) {
    var input = event.target;
    if (input.matches && input.matches('input[data-autosubmit]') && input.form && input.form.reportValidity()) {
      input.form.requestSubmit();
    }
  });

  /* ---- swap broken product/category images for the generated placeholder ---- */
  document.addEventListener('error', function (event) {
    var img = event.target;
    if (img.tagName === 'IMG' && img.hasAttribute('data-fallback') && !img.dataset.failed) {
      img.dataset.failed = '1';
      img.src = 'placeholder.php?text=' + encodeURIComponent(img.getAttribute('data-fallback') || img.alt || 'No image');
    }
  }, true);
})();
