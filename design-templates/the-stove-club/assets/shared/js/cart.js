(function(){
  "use strict";
  var ROOT = document.body.getAttribute('data-root') || '.';
  var STORAGE_KEY = 'stoveClubCart';
  var fmt = function(n){ return "Rs. " + n.toLocaleString("en-US"); };
  var cartCount = document.getElementById('cartCount');
  var cartItems = document.getElementById('cartItems');
  var cartEmpty = document.getElementById('cartEmpty');
  var cartFoot = document.getElementById('cartFoot');
  var DELIVERY = 200;

  function loadCart(){
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {}; }
    catch(e){ return {}; }
  }
  function saveCart(){
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(cart)); }
    catch(e){}
  }

  var cart = loadCart();

  function cartQty(){ var t=0; for(var k in cart) t += cart[k].qty; return t; }
  function cartSubtotal(){ var t=0; for(var k in cart) t += cart[k].qty * cart[k].price; return t; }

  function resolveImg(imgPath){
    if (!imgPath) return '';
    if (imgPath.indexOf('http') === 0 || imgPath.indexOf('../') === 0 || imgPath.indexOf('./') === 0) return imgPath;
    return ROOT + '/' + imgPath;
  }

  function renderCart(){
    var q = cartQty();
    if (cartCount) {
      cartCount.textContent = q;
      cartCount.classList.remove('bump'); void cartCount.offsetWidth; cartCount.classList.add('bump');
    }
    var ids = Object.keys(cart);
    if (cartEmpty) cartEmpty.style.display = ids.length ? 'none' : 'block';
    if (cartFoot) cartFoot.style.display = ids.length ? 'block' : 'none';
    if (cartItems) {
      cartItems.innerHTML = '';
      ids.forEach(function(id){
        var it = cart[id];
        var row = document.createElement('div');
        row.className = 'cart-item';
        row.innerHTML = '<img src="' + resolveImg(it.img) + '" alt="">' +
          '<div class="ci-info"><h5></h5><div class="ci-price">' + fmt(it.price) + ' each</div>' +
          '<span class="qty"><button aria-label="Decrease quantity">−</button><span>' + it.qty + '</span><button aria-label="Increase quantity">+</button></span><br>' +
          '<button class="ci-remove">Remove</button></div>' +
          '<div class="ci-line">' + fmt(it.price * it.qty) + '</div>';
        row.querySelector('h5').textContent = it.name;
        var btns = row.querySelectorAll('.qty button');
        btns[0].addEventListener('click', function(){ changeQty(id, -1); });
        btns[1].addEventListener('click', function(){ changeQty(id, 1); });
        row.querySelector('.ci-remove').addEventListener('click', function(){
          delete cart[id]; saveCart(); syncCards(); renderCart();
        });
        cartItems.appendChild(row);
      });
    }
    var sub = cartSubtotal();
    var subEl = document.getElementById('subTotal');
    var grandEl = document.getElementById('grandTotal');
    if (subEl) subEl.textContent = fmt(sub);
    if (grandEl) grandEl.textContent = fmt(sub + (ids.length ? DELIVERY : 0));
    syncCards();
  }

  function changeQty(id, d){
    if (!cart[id]) return;
    cart[id].qty += d;
    if (cart[id].qty <= 0) delete cart[id];
    saveCart();
    renderCart();
  }

  function syncCards(){
    document.querySelectorAll('[data-stepper]').forEach(function(st){
      var id = st.getAttribute('data-stepper');
      var q = cart[id] ? cart[id].qty : 0;
      st.classList.toggle('show', q > 0);
      st.querySelector('[data-qty]').textContent = q;
      var card = st.closest('.dish');
      if (card) {
        var b = card.querySelector('[data-add]');
        if (b) {
          var inBand = !!card.closest('.menu-band');
          b.textContent = q > 0 ? (inBand ? '+ More' : 'In Cart — Add More') : (inBand ? 'Add' : 'Add to Cart');
          b.classList.toggle('added', q > 0);
        }
      }
    });
  }

  document.querySelectorAll('[data-add]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var id = btn.getAttribute('data-id');
      if (!cart[id]) {
        cart[id] = {
          name: btn.getAttribute('data-name'),
          price: parseInt(btn.getAttribute('data-price'), 10),
          img: btn.getAttribute('data-img'),
          qty: 0
        };
      }
      cart[id].qty++;
      saveCart();
      renderCart();
      btn.textContent = 'Added ✓';
      setTimeout(function(){ syncCards(); }, 900);
    });
  });

  document.querySelectorAll('[data-stepper]').forEach(function(st){
    var id = st.getAttribute('data-stepper');
    st.querySelector('[data-dec]').addEventListener('click', function(){ changeQty(id, -1); });
    st.querySelector('[data-inc]').addEventListener('click', function(){ changeQty(id, 1); });
  });

  var checkoutBtn = document.getElementById('checkoutBtn');
  if (checkoutBtn) {
    checkoutBtn.addEventListener('click', function(){
      var note = document.getElementById('checkoutNote');
      if (note) note.classList.add('show');
    });
  }

  renderCart();
})();
