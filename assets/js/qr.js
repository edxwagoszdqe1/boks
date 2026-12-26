(function () {
  'use strict';
  var box = document.getElementById('qr');
  if (!box) { return; }
  var img = document.getElementById('qr-img');

  function poll() {
    fetch(box.dataset.api + '?s=' + encodeURIComponent(box.dataset.sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d && d.ok && d.qr) { img.src = d.qr; box.hidden = false; } })
      .catch(function () {});
  }
  poll();
  setInterval(poll, 3000);
}());