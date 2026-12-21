(function(){
  "use strict";
  var ROOT = document.body.getAttribute('data-root') || '.';
  var header = document.getElementById('siteHeader');
  var overlay = document.getElementById('overlay');
  var menuDrawer = document.getElementById('menuDrawer');
  var cartDrawer = document.getElementById('cartDrawer');
  var hamburger = document.getElementById('hamburger');
  var cartOpenBtn = document.getElementById('cartOpen');

  function onScroll(){
    if (header) header.classList.toggle('scrolled', window.scrollY > 60);
  }
  window.addEventListener('scroll', onScroll, {passive:true});
  onScroll();

  function openDrawer(d, btn){
    closeDrawers();
    if (!d) return;
    d.classList.add('open');
    if (overlay) overlay.classList.add('show');
    if (btn) btn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeDrawers(){
    if (menuDrawer) menuDrawer.classList.remove('open');
    if (cartDrawer) cartDrawer.classList.remove('open');
    if (overlay) overlay.classList.remove('show');
    if (hamburger) hamburger.setAttribute('aria-expanded', 'false');
    if (cartOpenBtn) cartOpenBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (hamburger) hamburger.addEventListener('click', function(){ openDrawer(menuDrawer, hamburger); });
  var menuClose = document.getElementById('menuClose');
  if (menuClose) menuClose.addEventListener('click', closeDrawers);
  if (cartOpenBtn) cartOpenBtn.addEventListener('click', function(){ openDrawer(cartDrawer, cartOpenBtn); });
  var cartClose = document.getElementById('cartClose');
  if (cartClose) cartClose.addEventListener('click', closeDrawers);
  if (overlay) overlay.addEventListener('click', closeDrawers);
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeDrawers(); });

  var searchJump = document.getElementById('searchJump');
  if (searchJump) {
    searchJump.addEventListener('click', function(){
      var si = document.getElementById('searchInput');
      if (si) {
        window.scrollTo({top: 0, behavior: 'smooth'});
        setTimeout(function(){ si.focus(); }, 450);
      } else {
        window.location.href = ROOT + '/pages/menu/index.html';
      }
    });
  }

  var revObs = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if (en.isIntersecting) {
        en.target.classList.add('in');
        revObs.unobserve(en.target);
      }
    });
  }, {threshold: .08});
  document.querySelectorAll('.reveal').forEach(function(el){ revObs.observe(el); });
})();
