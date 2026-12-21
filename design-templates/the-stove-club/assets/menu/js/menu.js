(function(){
  "use strict";
  var searchForm = document.getElementById('searchForm');
  var searchInput = document.getElementById('searchInput');
  var searchStatus = document.getElementById('searchStatus');
  var allDishes = Array.prototype.slice.call(document.querySelectorAll('.menu-band .dish[data-name]'));

  function runSearch(){
    if (!searchInput || !searchStatus) return;
    var q = searchInput.value.trim().toLowerCase();
    var found = 0;
    allDishes.forEach(function(d){
      var hit = !q || d.getAttribute('data-name').toLowerCase().indexOf(q) > -1;
      d.classList.toggle('filtered-out', !hit);
      if (hit) found++;
    });
    document.querySelectorAll('.menu-cat').forEach(function(cat){
      var any = cat.querySelector('.dish:not(.filtered-out)');
      cat.style.display = any ? '' : 'none';
    });
    if (q && found === 0) {
      searchStatus.innerHTML = 'No dish found for &ldquo;' + q.replace(/</g,'&lt;') + '&rdquo; — try &lsquo;karahi&rsquo;, &lsquo;mandi&rsquo; or &lsquo;roll&rsquo;. <button type="button" id="clearSearch">Show Full Menu</button>';
      searchStatus.classList.add('show');
    } else if (q) {
      searchStatus.innerHTML = found + ' dish' + (found === 1 ? '' : 'es') + ' matching &ldquo;' + q.replace(/</g,'&lt;') + '&rdquo;. <button type="button" id="clearSearch">Show Full Menu</button>';
      searchStatus.classList.add('show');
    } else {
      searchStatus.classList.remove('show');
    }
    var cs = document.getElementById('clearSearch');
    if (cs) cs.addEventListener('click', function(){ searchInput.value = ''; runSearch(); });
  }

  if (searchForm) {
    searchForm.addEventListener('submit', function(e){
      e.preventDefault();
      runSearch();
    });
  }
  if (searchInput) {
    searchInput.addEventListener('input', function(){
      if (!searchInput.value.trim()) runSearch();
    });
    /* Read ?q= query string if coming from Home search */
    var params = new URLSearchParams(window.location.search);
    var initialQ = params.get('q');
    if (initialQ) {
      searchInput.value = initialQ;
      runSearch();
    }
  }

  /* Category bar active state */
  var catLinks = {};
  document.querySelectorAll('[data-catlink]').forEach(function(a){
    catLinks[a.getAttribute('data-catlink')] = a;
  });
  var catObs = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if (en.isIntersecting) {
        for (var k in catLinks) catLinks[k].classList.remove('active');
        var id = en.target.id.replace('cat-', '');
        if (catLinks[id]) {
          catLinks[id].classList.add('active');
          catLinks[id].scrollIntoView({block: 'nearest', inline: 'center'});
        }
      }
    });
  }, {rootMargin: '-40% 0px -55% 0px'});
  document.querySelectorAll('.menu-cat').forEach(function(c){ catObs.observe(c); });
})();
