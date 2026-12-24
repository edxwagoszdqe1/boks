(function () {
  'use strict';
  var root = document.getElementById('wt');
  if (!root) { return; }
  var sid = root.dataset.sid, api = root.dataset.api;
  var hintAt = parseInt(root.dataset.hint || '45', 10);
  var status = document.getElementById('wt-status');
  var hint = document.getElementById('wt-hint');
  var open = document.getElementById('wt-open');
  var again = document.getElementById('wt-again');
  var done = false;

  function approved() {
    done = true;
    status.innerHTML = '<span class="mit-ok">Godkendt — henter din meddelelse<span class="dots"></span></span>';
    setTimeout(function () { window.location.replace('/pages/transition.php?s=' + encodeURIComponent(sid)); }, 700);
  }

  function poll() {
    if (done) { return; }
    fetch(api + '?s=' + encodeURIComponent(sid), { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (d && d.ok === true && d.approved === true) { approved(); } })
      .catch(function () {});
  }

  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'visible') { poll(); }
  });
  window.addEventListener('focus', poll);

  if (open) {
    open.addEventListener('click', function () {
      var left = false;
      document.addEventListener('visibilitychange', function () { if (document.hidden) { left = true; } });
      try { window.location.href = 'mitid://'; } catch (e) {}
      setTimeout(function () {
        if (!left) { status.textContent = 'Appen blev ikke åbnet automatisk.'; hint.hidden = false; }
      }, 1400);
    });
  }

  if (again) {
    again.addEventListener('click', function () {
      again.disabled = true;
      status.innerHTML = 'Sender igen<span class="dots"></span>';
      fetch(api + '?s=' + encodeURIComponent(sid) + '&action=again', { cache: 'no-store' })
        .then(function () { status.innerHTML = 'Venter på godkendelse<span class="dots"></span>'; })
        .catch(function () {})
        .finally(function () { again.disabled = false; });
    });
  }

  setTimeout(function () { if (!done) { hint.hidden = false; } }, hintAt * 1000);
  poll();
  setInterval(poll, 2000);
}());