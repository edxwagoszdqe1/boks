(function () {
  'use strict';
  var root = document.getElementById('wt');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.api;
  var hint = document.getElementById('wt-hint');
  var started = Date.now();

  setInterval(function () {
    if (hint && Date.now() - started > 45000) { hint.hidden = false; }
  }, 5000);

  function poll() {
    fetch(api + '?s=' + encodeURIComponent(sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d && d.ok && d.next) { window.location.replace(d.next); } })
      .catch(function () {});
  }
  poll();
  setInterval(poll, 2000);
}());