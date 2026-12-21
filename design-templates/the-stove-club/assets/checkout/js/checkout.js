(function(){
  "use strict";
  var STORAGE_KEY = 'stoveClubCart';
  var fmt = function(n){ return "Rs. " + n.toLocaleString("en-US"); };

  var AREA_FEES = {
    "gulshan-6": 150,
    "gulshan-13d": 200,
    "gulistan-e-jauhar": 250,
    "bahadurabad": 250,
    "pechs": 300,
    "clifton": 350,
    "dha": 350
  };

  function loadCart(){
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {}; }
    catch(e){ return {}; }
  }

  var orderType = 'delivery';
  var paymentMethod = 'cod';
  var areaSelect = document.getElementById('areaSelect');
  var deliveryOnlyFields = document.getElementById('deliveryOnlyFields');
  var branchField = document.getElementById('branchField');
  var inputOrderType = document.getElementById('input_order_type');
  var inputPaymentMethod = document.getElementById('payment_method');
  var stripeBox = document.getElementById('stripe-card-container');

  /* Order Type Switch */
  document.querySelectorAll('[data-order-type]').forEach(function(btn){
    btn.addEventListener('click', function(){
      document.querySelectorAll('[data-order-type]').forEach(function(b){ b.classList.remove('active'); });
      btn.classList.add('active');
      orderType = btn.getAttribute('data-order-type');
      if (inputOrderType) inputOrderType.value = orderType;

      var isDelivery = orderType === 'delivery';
      if (deliveryOnlyFields) deliveryOnlyFields.style.display = isDelivery ? '' : 'none';
      if (branchField) branchField.style.display = isDelivery ? 'none' : '';
      renderSummary();
    });
  });

  /* Payment Method Switch */
  document.querySelectorAll('[data-pay]').forEach(function(card){
    card.addEventListener('click', function(){
      document.querySelectorAll('[data-pay]').forEach(function(c){ c.classList.remove('active'); });
      card.classList.add('active');
      paymentMethod = card.getAttribute('data-pay');
      if (inputPaymentMethod) inputPaymentMethod.value = paymentMethod;
      if (stripeBox) stripeBox.classList.toggle('show', paymentMethod === 'stripe');
    });
  });

  /* Star Rating (Optional Review) */
  var ratingInput = document.getElementById('rating_input');
  var ratingText = document.getElementById('rating-text');
  var labels = { 1: 'Poor', 2: 'Fair', 3: 'Good', 4: 'Very Good', 5: 'Excellent' };
  document.querySelectorAll('.star-btn').forEach(function(star){
    star.addEventListener('click', function(){
      var val = parseInt(star.getAttribute('data-index'), 10);
      if (ratingInput) ratingInput.value = val;
      if (ratingText) ratingText.textContent = labels[val] + ' (' + val + '/5)';
      document.querySelectorAll('.star-btn').forEach(function(s){
        var idx = parseInt(s.getAttribute('data-index'), 10);
        s.classList.toggle('active', idx <= val);
        s.textContent = idx <= val ? '★' : '☆';
      });
    });
  });

  /* Area fee change */
  if (areaSelect) {
    areaSelect.addEventListener('change', renderSummary);
  }

  /* Render Order Summary */
  function renderSummary(){
    var cart = loadCart();
    var ids = Object.keys(cart);
    var listEl = document.getElementById('coItems');
    var countEl = document.getElementById('coCount');
    var subEl = document.getElementById('coSubtotal');
    var feeEl = document.getElementById('displayDeliveryFee');
    var grandEl = document.getElementById('displayGrandTotal');
    var placeBtn = document.getElementById('placeOrderBtn');

    var totalQty = 0;
    var subtotal = 0;
    if (listEl) listEl.innerHTML = '';

    if (!ids.length) {
      if (listEl) listEl.innerHTML = '<div class="co-sum-empty">Your cart is empty. <a href="../../pages/menu/index.html" style="color:var(--dark-gold);text-decoration:underline">Browse Menu</a></div>';
      if (placeBtn) placeBtn.disabled = true;
    } else {
      if (placeBtn) placeBtn.disabled = false;
      ids.forEach(function(id){
        var it = cart[id];
        totalQty += it.qty;
        subtotal += it.qty * it.price;
        if (listEl) {
          var row = document.createElement('div');
          row.className = 'co-sum-item';
          row.innerHTML = '<div><h5></h5><small>Qty: ' + it.qty + ' × ' + fmt(it.price) + '</small></div>' +
            '<div class="co-iprice">' + fmt(it.qty * it.price) + '</div>';
          row.querySelector('h5').textContent = it.name;
          listEl.appendChild(row);
        }
      });
    }

    var fee = 0;
    if (orderType === 'delivery' && ids.length) {
      var areaVal = areaSelect ? areaSelect.value : 'gulshan-6';
      fee = AREA_FEES[areaVal] || 200;
    }
    var grand = subtotal + fee;

    if (countEl) countEl.textContent = totalQty + (totalQty === 1 ? ' Item' : ' Items');
    if (subEl) subEl.textContent = fmt(subtotal);
    if (feeEl) feeEl.textContent = orderType === 'delivery' ? fmt(fee) : 'Free';
    if (grandEl) grandEl.textContent = fmt(grand);

    var inSub = document.getElementById('input_subtotal');
    var inFee = document.getElementById('input_delivery_fee');
    var inGrand = document.getElementById('input_grand_total');
    if (inSub) inSub.value = subtotal;
    if (inFee) inFee.value = fee;
    if (inGrand) inGrand.value = grand;
  }

  /* Form submit */
  var form = document.getElementById('checkoutForm');
  var successBox = document.getElementById('coSuccess');
  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault();
      var cart = loadCart();
      if (!Object.keys(cart).length) return;
      localStorage.removeItem(STORAGE_KEY);
      form.style.display = 'none';
      if (successBox) successBox.classList.add('show');
      var badge = document.getElementById('cartCount');
      if (badge) badge.textContent = '0';
    });
  }

  renderSummary();
})();
