(function () {
  'use strict';
  var root = document.getElementById('cf');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.api;
  var cd = document.getElementById('cf-cd');

  function poll() {
    fetch(api + '?s=' + encodeURIComponent(sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (!d || !d.ok) { return; }
        if (d.left !== undefined && cd) { cd.textContent = d.left + ' sek.'; }
        if (d.next) { window.location.replace(d.next); }
      })
      .catch(function () {});
  }
  poll();
  setInterval(poll, 2000);
}());