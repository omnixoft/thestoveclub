(function(){
  "use strict";
  var form = document.getElementById('contactForm');
  var thanks = document.getElementById('cfThanks');
  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault();
      form.style.display = 'none';
      if (thanks) thanks.classList.add('show');
    });
  }
})();
