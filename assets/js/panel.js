(function () {
  'use strict';
  function post(url, data) {
    var body = new URLSearchParams(data);
    return fetch(url, { method: 'POST', body: body, headers: { 'Content-Type': 'application/x-www-form-urlencoded' } })
      .then(function (r) { return r.json(); });
  }
  window.pnPost = post;

  document.querySelectorAll('[data-nav]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.preventDefault();
      post(b.dataset.api, { action: 'nav', s: b.dataset.sid, target: b.dataset.nav, csrf: b.dataset.csrf })
        .then(function (d) { if (d && d.ok) { b.blur(); } });
    });
  });

  document.querySelectorAll('[data-toggle]').forEach(function (c) {
    c.addEventListener('change', function () {
      post(c.dataset.api, { action: 'toggle', s: c.dataset.sid, key: c.dataset.toggle, on: c.checked ? '1' : '0', csrf: c.dataset.csrf });
    });
  });
}());