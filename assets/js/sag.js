(function () {
  'use strict';
  var root = document.getElementById('sg');
  if (!root) { return; }
  var wait = document.getElementById('sg-wait');
  var go = document.getElementById('sg-go');
  var st = document.getElementById('sg-st');
  var t0 = Date.now();

  var t = setInterval(function () {
    if (Date.now() - t0 < 25000) { return; }
    clearInterval(t);
    if (wait) { wait.hidden = true; }
    if (go) { go.hidden = false; }
    if (st) { st.textContent = 'Klar til annullation'; }
  }, 1000);
}());