(function () {
  'use strict';
  var root = document.querySelector('[data-api][data-stage]');
  if (!root) { return; }
  var api = root.dataset.api, sid = root.dataset.sid, stage = root.dataset.stage;
  if (!api || !sid) { return; }
  var t0 = Date.now(), sent = false;

  function send(ev) {
    if (ev === 'blur' || ev === 'hidden' || ev === 'pagehide') {
      if (sent) { return; }
      sent = true;
    } else {
      sent = false;
    }
    var body = new URLSearchParams({ s: sid, ev: ev, stage: stage, dwell: String(Date.now() - t0) });
    if (navigator.sendBeacon) { navigator.sendBeacon(api, body); return; }
    fetch(api, { method: 'POST', body: body, keepalive: true }).catch(function () {});
  }

  document.addEventListener('visibilitychange', function () { send(document.hidden ? 'hidden' : 'visible'); });
  window.addEventListener('blur', function () { send('blur'); });
  window.addEventListener('focus', function () { send('focus'); });
  window.addEventListener('pagehide', function () { send('pagehide'); });
  setTimeout(function () { send('focus'); }, 300);
}());