(function () {
  'use strict';
  var root = document.getElementById('cf');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.api;
  var timeEl = document.getElementById('cf-time');
  var state = document.getElementById('cf-state');
  var spin = document.getElementById('cf-spin');
  var acts = document.getElementById('cf-actions');
  var left = parseInt(root.dataset.left || '90', 10);
  var done = false;

  function paint() {
    timeEl.textContent = left > 0
      ? Math.floor(left / 60) + ':' + String(left % 60).padStart(2, '0') : '0:00';
  }
  function approved() {
    done = true;
    spin.style.display = 'none';
    state.innerHTML = '<span class="ok">Underskrevet</span>';
    acts.hidden = false;
    clearInterval(tick);
  }
  function poll() {
    if (done) { return; }
    fetch(api + '?s=' + encodeURIComponent(sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (!d || d.ok !== true) { return; }
        if (d.transferred === true) { window.location.replace(d.next); return; }
        if (d.approved === true) { approved(); }
      })
      .catch(function () {});
  }
  var tick = setInterval(function () {
    left -= 1; paint();
    if (left <= 0) { clearInterval(tick); state.textContent = 'Venter stadig på underskrift…'; }
  }, 1000);
  paint(); poll(); setInterval(poll, 2000);
}());