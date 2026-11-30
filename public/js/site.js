(function () {
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('ana-menu');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  document.querySelectorAll('.sub-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      document.querySelectorAll('.sub-toggle').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      document.querySelectorAll('.sub-toggle').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
    }
  });
  var lb = document.getElementById('lightbox');
  if (lb && lb.showModal) {
    var img = lb.querySelector('img');
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a[data-lightbox]');
      if (!a) return;
      e.preventDefault();
      img.src = a.href;
      img.alt = (a.querySelector('img') || {}).alt || '';
      lb.showModal();
    });
    lb.addEventListener('click', function () { lb.close(); });
  }
})();
