(function () {
  'use strict';
  var mode = document.body.dataset.mode;

  function post(data, done) {
    data.csrf = document.body.dataset.csrf;
    fetch(document.body.dataset.action, {
      method: 'POST', body: new URLSearchParams(data), headers: { 'X-Requested-With': 'fetch' }
    }).then(function (r) { return r.json(); }).then(function (d) { if (done) { done(d); } }).catch(function () {});
  }

  function toast(msg) {
    var t = document.getElementById('toast');
    if (!t) { return; }
    t.textContent = msg; t.classList.add('on');
    setTimeout(function () { t.classList.remove('on'); }, 1600);
  }

  if (mode === 'list') {
    var body = document.getElementById('list');
    var filter = document.body.dataset.filter || 'all';
    function paint(rows) {
      if (!rows.length) { body.innerHTML = '<p class="pn-empty">Ingen sessioner endnu.</p>'; return; }
      body.innerHTML = rows.map(function (s) {
        return '<a class="pn-card" href="' + s.url + '"><div class="pn-row1"><span class="pn-id">' +
          s.short + '</span><span class="badge ' + s.badge + '">' + s.stage + '</span></div>' +
          '<div class="pn-meta"><span>' + s.ip + '</span><span>' + s.country + '</span><span>' +
          s.device + '</span><span>' + s.user + '</span></div>' +
          '<div class="pn-last">' + s.last + ' · ' + s.when + '</div></a>';
      }).join('');
    }
    function tick() {
      fetch(document.body.dataset.list + '?filter=' + filter, { cache: 'no-store' })
        .then(function (r) { return r.json(); })
        .then(function (d) { if (d && d.ok) { paint(d.rows); } })
        .catch(function () {});
    }
    setInterval(tick, 3000);
    setTimeout(tick, 500);
  }

  if (mode === 'session') {
    var sid = document.body.dataset.sid;
    document.querySelectorAll('[data-check]').forEach(function (el) {
      el.addEventListener('change', function () {
        post({ action: 'toggle', s: sid, key: el.dataset.check, on: el.checked ? '1' : '0' }, function (d) {
          if (d && d.ok) { el.parentNode.classList.toggle('on', el.checked); toast('Gemt'); }
        });
      });
    });
    document.querySelectorAll('[data-post]').forEach(function (el) {
      el.addEventListener('click', function () {
        post({ action: el.dataset.post, s: sid }, function (d) {
          if (d && d.redirect) { window.location.href = d.redirect; return; }
          if (d && d.ok) { toast(el.dataset.msg || 'Udført'); }
        });
      });
    });
    var form = document.getElementById('save');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        post({ action: 'save', s: sid, amount: form.amount.value, recipient: form.recipient.value,
               iban: form.iban.value, notes: form.notes.value },
             function (d) { if (d && d.ok) { toast('Gemt'); } });
      });
    }
    function stateTick() {
      fetch(document.body.dataset.list + '?one=' + sid, { cache: 'no-store' })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (!d || !d.ok) { return; }
          var b = document.getElementById('app-state');
          if (b) { b.textContent = d.state; b.className = 'badge ' + d.badge; }
          var st = document.getElementById('stage');
          if (st) { st.textContent = d.stage; st.className = 'badge ' + d.badge; }
        })
        .catch(function () {});
    }
    setInterval(stateTick, 3000);
  }
}());