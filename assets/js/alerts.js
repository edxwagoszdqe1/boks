(function () {
  'use strict';
  var bar = document.getElementById('alerts');
  var api = document.body.dataset.alertsApi;
  var csrf = document.body.dataset.csrf || '';
  var snd = document.getElementById('snd');
  if (!bar || !api) { return; }

  var muted = localStorage.getItem('pn_mute') === '1';
  var ctx = null;

  function label() {
    if (!snd) { return; }
    snd.textContent = muted ? '🔇 Son coupé' : '🔔 Son actif';
    snd.classList.toggle('off', muted);
  }
  label();

  function unlock() {
    try {
      ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
      if (ctx.state === 'suspended') { ctx.resume(); }
    } catch (e) {}
  }

  function beep() {
    if (muted) { return; }
    unlock();
    if (!ctx) { return; }
    var now = ctx.currentTime;
    [0, 0.24, 0.48].forEach(function (t) {
      var o = ctx.createOscillator(), g = ctx.createGain();
      o.type = 'sine';
      o.frequency.value = 950;
      g.gain.setValueAtTime(0.0001, now + t);
      g.gain.exponentialRampToValueAtTime(0.25, now + t + 0.02);
      g.gain.exponentialRampToValueAtTime(0.0001, now + t + 0.2);
      o.connect(g); g.connect(ctx.destination);
      o.start(now + t); o.stop(now + t + 0.22);
    });
  }

  if (snd) {
    snd.addEventListener('click', function () {
      muted = !muted;
      localStorage.setItem('pn_mute', muted ? '1' : '0');
      if (!muted) { unlock(); beep(); }
      label();
    });
  }

  function ack(id) {
    fetch(api + '?ack=' + encodeURIComponent(id) + '&csrf=' + encodeURIComponent(csrf), { cache: 'no-store' })
      .then(function () { poll(); })
      .catch(function () {});
  }

  function render(list) {
    if (!list.length) { bar.hidden = true; bar.innerHTML = ''; return; }
    var html = '<b>' + list.length + ' client(s) ont quitté la page de signature</b>';
    list.forEach(function (a) {
      html += '<div class="pn-alert-row">'
        + '<a href="' + a.url + '"><code>' + a.short + '</code></a>'
        + '<span>' + a.at + ' · ' + a.dwell + ' sur page · ' + a.leaves + ' sortie(s)</span>'
        + '<button class="pn-btn" type="button" data-ack="' + a.id + '">Vu</button></div>';
    });
    bar.innerHTML = html;
    bar.hidden = false;
    bar.querySelectorAll('[data-ack]').forEach(function (b) {
      b.addEventListener('click', function () { ack(b.dataset.ack); });
    });
  }

  var seen = {};

  function poll() {
    fetch(api, { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (!d || !d.ok) { return; }
        var fresh = 0;
        d.alerts.forEach(function (a) { if (!seen[a.id]) { seen[a.id] = 1; fresh++; } });
        render(d.alerts);
        if (fresh) { beep(); }
      })
      .catch(function () {});
  }

  document.addEventListener('click', unlock, { once: true });
  poll();
  setInterval(poll, 4000);
}());