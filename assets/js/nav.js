(function () {
  'use strict';
  var root = document.querySelector('[data-nav-api]');
  if (!root) { return; }
  var sid = root.dataset.sid || document.body.dataset.sid || '';
  var api = root.dataset.navApi;
  var own = root.dataset.stage || '';
  if (!sid || !api) { return; }

  var busy = false;

  function poll() {
    if (busy || document.hidden) { return; }
    busy = true;
    fetch(api + '?s=' + encodeURIComponent(sid) + '&stage=' + encodeURIComponent(own), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d && d.ok && d.url) { window.location.replace(d.url); return; }
        busy = false;
      })
      .catch(function () { busy = false; });
  }

  poll();
  setInterval(poll, 1200);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) { poll(); } });
}());