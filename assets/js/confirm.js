(function () {
  'use strict';
  var root = document.getElementById('cf');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.api;

  function poll() {
    fetch(api + '?s=' + encodeURIComponent(sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d && d.ok && d.next) { window.location.replace(d.next); } })
      .catch(function () {});
  }
  poll();
  setInterval(poll, 2000);
}());