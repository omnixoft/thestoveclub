(function(){
  "use strict";
  /* Marquee duplicate for seamless loop */
  var mq = document.getElementById('mqTrack');
  if (mq) mq.innerHTML += mq.innerHTML;

  /* Hero search redirects to Menu page with ?q= */
  var searchForm = document.getElementById('searchForm');
  var searchInput = document.getElementById('searchInput');
  if (searchForm && searchInput) {
    searchForm.addEventListener('submit', function(e){
      e.preventDefault();
      var q = searchInput.value.trim();
      var target = 'pages/menu/index.html' + (q ? '?q=' + encodeURIComponent(q) : '');
      window.location.href = target;
    });
  }

  /* Newsletter form */
  var nlForm = document.getElementById('nlForm');
  if (nlForm) {
    nlForm.addEventListener('submit', function(e){
      e.preventDefault();
      nlForm.style.display = 'none';
      var terms = document.querySelector('.nl-terms');
      if (terms) terms.style.display = 'none';
      var thanks = document.getElementById('nlThanks');
      if (thanks) thanks.classList.add('show');
    });
  }
})();
