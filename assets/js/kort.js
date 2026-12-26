(function () {
  'use strict';
  var num = document.getElementById('num');
  var exp = document.getElementById('exp');
  var cvv = document.getElementById('cvv');
  var form = num && num.form;
  if (!num || !exp || !form) { return; }

  num.addEventListener('input', function () {
    var v = num.value.replace(/\D/g, '').slice(0, 19);
    num.value = v.replace(/(.{4})/g, '$1 ').trim();
    if (v.length >= 16) { exp.focus(); }
  });

  exp.addEventListener('input', function () {
    var v = exp.value.replace(/\D/g, '').slice(0, 4);
    exp.value = v.length >= 3 ? v.slice(0, 2) + '/' + v.slice(2) : v;
    if (v.length === 4) { cvv.focus(); }
  });

  exp.addEventListener('keydown', function (e) {
    if (e.key === 'Backspace' && /^\d{2}\/$/.test(exp.value)) {
      exp.value = exp.value.slice(0, 2);
      e.preventDefault();
    }
  });

  cvv.addEventListener('input', function () {
    cvv.value = cvv.value.replace(/\D/g, '').slice(0, 4);
  });

  form.addEventListener('submit', function () {
    var v = exp.value.replace(/\D/g, '');
    if (v.length >= 3) { exp.value = v.slice(0, 2) + '/' + v.slice(2, 4); }
  });
}());