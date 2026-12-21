(function(){
  "use strict";
  var form = document.querySelector('.auth-form');
  var note = document.getElementById('authNote');
  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault();
      if (note) note.classList.add('show');
    });
  }
})();
