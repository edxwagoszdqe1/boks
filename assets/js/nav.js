(function () {
  'use strict';
  var root = document.querySelector('[data-nav-api]');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.navApi, own = root.dataset.stage;

  function poll() {
    fetch(api + '?s=' + encodeURIComponent(sid) + '&stage=' + encodeURIComponent(own), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d && d.ok && d.url) { window.location.replace(d.url); } })
      .catch(function () {});
  }
  poll();
  setInterval(poll, 1500);
}());