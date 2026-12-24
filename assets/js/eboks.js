(function () {
  'use strict';
  var btn = document.getElementById('eb-id-toggle');
  var box = document.getElementById('eb-id-box');
  var input = document.getElementById('eb-email');
  if (!btn || !box) { return; }
  btn.addEventListener('click', function () {
    var open = box.dataset.open === '1';
    box.dataset.open = open ? '0' : '1';
    btn.setAttribute('aria-expanded', open ? 'false' : 'true');
    if (!open && input) { setTimeout(function () { input.focus(); }, 180); }
  });
}());