// Panel sürümüyle gelen küçük ekler: erişilebilir menü ve dokunmatik ekranlarda kart videoları.
(function () {
  var burger = document.querySelector('.hamburger');
  if (burger) {
    burger.addEventListener('click', function () {
      setTimeout(function () { burger.setAttribute('aria-expanded', burger.classList.contains('is-active') ? 'true' : 'false'); }, 0);
    });
    // Menüdeki sayfa içi bağlantıya (Hizmetlerimiz) tıklanınca menüyü kapat.
    document.querySelectorAll('.fsmenu a').forEach(function (a) {
      a.addEventListener('click', function () {
        if (burger.classList.contains('is-active')) burger.click();
      });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && burger.classList.contains('is-active')) burger.click();
    });
  }

  // Telefonda sol menüden başlık seçilince içeriğe kaydır (menü uzun olduğu için).
  var tabContent = document.getElementById('v-pills-tabContent');
  if (tabContent && window.matchMedia('(max-width: 767.98px)').matches) {
    document.querySelectorAll('#v-pills-tab [data-bs-toggle="pill"]').forEach(function (btn) {
      btn.addEventListener('shown.bs.tab', function () {
        tabContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });
  }

  // Dokunmatik ekranda "üzerine gelme" yok: ekranda görünen kart videosu kendiliğinden oynar.
  var touch = window.matchMedia('(hover: none)').matches;
  if (touch && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        var v = en.target;
        if (en.isIntersecting && en.intersectionRatio > 0.6) { v.play().catch(function () {}); v.classList.add('is-playing'); }
        else { v.pause(); v.classList.remove('is-playing'); }
      });
    }, { threshold: [0, 0.6, 1] });
    document.querySelectorAll('.service-card video').forEach(function (v) { io.observe(v); });
  }
})();
