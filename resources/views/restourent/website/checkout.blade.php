@extends('restourent.website.layouts.app', ['pageKey' => 'checkout'])

@section('title', 'Checkout — ' . ($restaurant->name ?? 'The Stove Club'))

@push('styles')
<link rel="stylesheet" href="{{ asset('website-assets/assets/checkout/css/checkout.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<style>
  .iti{width:100%}
  .co-qty-row{display:inline-flex;align-items:center;border:1px solid var(--hairline);margin-top:6px;background:#fff}
  .co-qty-row button{width:28px;height:26px;font-weight:700;min-height:26px}
  .co-qty-row span{padding:0 8px;font-size:13px;font-weight:700}
  #print-section{display:none}
  @media print{
    body *{visibility:hidden}
    #print-section, #print-section *{visibility:visible}
    #print-section{display:block;position:absolute;left:0;top:0;width:80mm;padding:10px;font-family:'Courier New',monospace}
  }
</style>
@endpush

@section('content')
<section class="page-banner">
  <div class="wrap">
    <p class="eyebrow">Place Your Order</p>
    <h1>Checkout</h1>
    <p>Fresh off the stove in Gulshan-e-Iqbal — review your items and complete your order.</p>
  </div>
</section>

<section class="co-wrap">
  <div class="wrap">
    <form action="{{ route('order.place') }}" class="myform" method="POST">
      @csrf
      <input type="hidden" name="order_type" id="input_order_type" value="delivery">
      <input type="hidden" name="payment_method" id="payment_method" value="cod">
      <input type="hidden" name="stripe_token" id="stripe_token" value="">
      <input type="hidden" name="rating" id="rating_input" value="">
      <input type="hidden" name="area_id" id="input_area_id" value="{{ $areaId ?? '' }}">
      <input type="hidden" name="branch_id" id="input_branch_id" value="">
      <input type="hidden" name="subtotal" id="input_subtotal" value="{{ $subtotal }}">
      <input type="hidden" name="delivery_fee" id="input_delivery_fee" value="{{ $deliveryFee }}">
      <input type="hidden" name="grand_total" id="input_grand_total" value="{{ $grandTotal }}">

      @foreach($cart as $cartKey => $item)
        <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $item['id'] }}">
        <input type="hidden" name="items[{{ $loop->index }}][name]" value="{{ $item['name'] }}">
        <input type="hidden" name="items[{{ $loop->index }}][qty]" value="{{ $item['quantity'] }}">
        <input type="hidden" name="items[{{ $loop->index }}][price]" value="{{ $item['price'] }}">
        <input type="hidden" name="items[{{ $loop->index }}][variant]" value="{{ isset($item['variant']) ? json_encode($item['variant']) : '' }}">
        <input type="hidden" name="items[{{ $loop->index }}][option]" value="{{ $item['option'] ?? '' }}">
        <input type="hidden" name="items[{{ $loop->index }}][addons]" value="{{ isset($item['addons']) ? json_encode($item['addons']) : '[]' }}">
        <input type="hidden" name="items[{{ $loop->index }}][instructions]" value="{{ $item['instructions'] ?? '' }}">
        <input type="hidden" name="items[{{ $loop->index }}][restaurant_id]" value="{{ $item['restaurant_id'] ?? $restaurant->id }}">
      @endforeach

      <div class="co-grid">
        <div>
          {{-- Order Type & Customer Info --}}
          <div class="co-card">
            <div class="co-card-title">Order Type <small id="coOrderModeLabel">Delivery / Pickup</small></div>
            <div class="order-types">
              <button type="button" class="ot-btn active" data-co-type="delivery">
                <strong>Delivery</strong>
                <span>To your doorstep</span>
              </button>
              <button type="button" class="ot-btn" data-co-type="pickup">
                <strong>Pick-Up</strong>
                <span>Collect from branch</span>
              </button>
              <button type="button" class="ot-btn" data-co-type="dine_in">
                <strong>Dine-In</strong>
                <span>Served at table</span>
              </button>
            </div>

            <div class="co-card-title">Customer Information</div>
            <div class="co-fields">
              <div class="co-field">
                <label for="deliveryName">Full Name</label>
                <input type="text" id="deliveryName" name="delivery_name" required placeholder="Enter your name" value="{{ auth()->user()->name ?? '' }}">
              </div>
              <div class="co-field">
                <label for="phone">Mobile Number</label>
                <input type="tel" id="phone" name="delivery_phone" required placeholder="03XX XXXXXXX">
              </div>
              <div class="co-field full">
                <label for="coBranchSelect">Select Branch</label>
                <select id="coBranchSelect" name="branch_id" required>
                  @foreach(($branches ?? collect()) as $b)
                    @php
                      $bHours = method_exists($b, 'formattedHours') ? $b->formattedHours() : '7:00 PM – 2:00 AM';
                      $bOpen = method_exists($b, 'isCurrentlyOpen') ? $b->isCurrentlyOpen() : !$b->is_closed;
                      $bReason = $b->is_closed ? ($b->close_reason ?: 'Temporarily closed') : ('Ordering hours: ' . $bHours);
                    @endphp
                    <option value="{{ $b->id }}"
                            data-open="{{ $bOpen ? 1 : 0 }}"
                            data-reason="{{ $bReason }}">
                      {{ $b->name }} ({{ $bHours }}) — {{ $bOpen ? 'Open' : 'Closed' }}
                    </option>
                  @endforeach
                </select>
                <div id="coBranchClosedWarn" style="display:none;margin-top:8px;padding:10px 12px;background:#FBEAE6;border:1px solid #e6b8af;color:#B3402E;font-size:13px"></div>
              </div>
              <div class="co-field full" id="coAreaSelectWrap">
                <label for="coAreaSelect">Delivery Area</label>
                <select id="coAreaSelect">
                  <option value="">Select Delivery Area</option>
                  @foreach(($areas ?? collect()) as $a)
                    @php $aFee = $a->restaurantArea?->delivery_fee; @endphp
                    <option value="{{ $a->id }}" data-name="{{ $a->name }}" @selected(($areaId ?? '') == $a->id)>
                      {{ $a->name }}@if(!is_null($aFee)) (Normal Fee: Rs. {{ $aFee }})@endif
                    </option>
                  @endforeach
                </select>
                <div id="coFarBranchNotice" style="display:none;margin-top:8px;padding:10px 12px;background:#FBF0DA;border:1px solid #e6cfa0;color:#7a5c0d;font-size:13px"></div>
                <p style="margin-top:6px;font-size:12.5px;color:#666">Note: Standard delivery charges apply to areas covered by your selected branch. If your delivery area is far from the selected branch, an extra far-branch delivery fee will be added automatically.</p>
              </div>
              <div class="co-field full" id="coAddressField">
                <label for="fullAddress">Full Address (House No, Street, Landmark)</label>
                <textarea id="fullAddress" name="fulladdress" rows="3" placeholder="House / Flat No, Street, Landmark..."></textarea>
              </div>
            </div>
          </div>

          {{-- Optional Review --}}
          <div class="co-card">
            <div class="co-card-title">Leave a Review <small>Optional</small></div>
            <div class="star-row">
              <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                  <button type="button" class="star-btn" data-index="{{ $i }}" aria-label="{{ $i }} star">☆</button>
                @endfor
              </div>
              <span class="rating-label" id="rating-text">Tap to rate</span>
            </div>
            <div class="co-field" style="margin-bottom:0">
              <textarea name="review_comment" rows="2" placeholder="How was your experience today?"></textarea>
            </div>
          </div>

          {{-- Payment Method --}}
          <div class="co-card">
            <div class="co-card-title">Payment Method</div>
            <div class="pay-grid">
              <button type="button" class="pay-card active" data-pay="cod">
                <span class="p-icon">💵</span>
                <div>
                  <strong>Cash On Delivery</strong>
                  <small>Pay when your order arrives</small>
                </div>
              </button>
              @if(!empty($restaurant->integration?->stripe_key))
              <button type="button" class="pay-card" data-pay="stripe">
                <span class="p-icon">💳</span>
                <div>
                  <strong>Credit / Debit Card</strong>
                  <small>Pay online securely (Stripe)</small>
                </div>
              </button>
              @endif
            </div>
            <div class="stripe-box" id="stripe-card-container">
              <div id="card-element" style="padding:12px;border:1px solid var(--hairline);background:#fff"></div>
            </div>
          </div>
        </div>

        {{-- Order Summary --}}
        <div class="co-summary">
          <div class="co-sum-head">
            <h3>Order Summary</h3>
            <span class="co-sum-badge">{{ collect($cart)->sum('quantity') }} Items</span>
          </div>
          <div class="co-sum-items">
            @foreach($cart as $cartKey => $item)
              <div class="co-sum-item">
                <div>
                  <h5>{{ $item['name'] }}</h5>
                  @if(!empty($item['variant']['name']))
                    <small style="display:block;color:var(--gold-dark)">{{ $item['variant']['name'] }}</small>
                  @endif
                  @if(!empty($item['option']))
                    <small style="display:block">Option: {{ $item['option'] }}</small>
                  @endif
                  @if(!empty($item['addons']) && count($item['addons']) > 0)
                    <small style="display:block">+ {{ collect($item['addons'])->pluck('name')->implode(', ') }}</small>
                  @endif
                  <div class="co-qty-row">
                    <button type="button" onclick="changeCheckoutQty('{{ $cartKey }}', 'minus')">&minus;</button>
                    <span>{{ $item['quantity'] }}</span>
                    <button type="button" onclick="changeCheckoutQty('{{ $cartKey }}', 'plus')">+</button>
                  </div>
                </div>
                <div class="co-iprice">Rs. {{ number_format($item['price'] * $item['quantity']) }}</div>
              </div>
            @endforeach
          </div>
          <div class="co-totals">
            <div class="co-trow"><span>Subtotal</span><span>Rs. {{ number_format($subtotal) }}</span></div>
            <div class="co-trow"><span>Delivery Fee (Normal)</span><span id="displayDeliveryFee">Rs. {{ number_format($deliveryFee) }}</span></div>
            <div class="co-trow" id="coExtraFeeRow" style="display:none;color:#9A7B18"><span>Far-Branch Extra Fee</span><span id="displayExtraFee">+ Rs. 0</span></div>
            <div class="co-trow grand"><span>Grand Total</span><span id="displayGrandTotal">Rs. {{ number_format($grandTotal) }}</span></div>
          </div>
          <button type="submit" class="btn-gold" id="placeOrderBtn" style="margin-top:24px">Place Order</button>
        </div>
      </div>
    </form>
  </div>
</section>
<div id="print-section"></div>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script>
(function(){
  "use strict";
  const subtotal = parseFloat("{{ $subtotal }}") || 0;
  const stripeKey = "{{ $restaurant->integration->stripe_key ?? '' }}";
  let stripe, cardElement;

  if (stripeKey && document.getElementById('card-element')) {
    stripe = Stripe(stripeKey);
    const elements = stripe.elements();
    cardElement = elements.create('card', { hidePostalCode: true });
    cardElement.mount('#card-element');
  }

  /* Star Rating */
  const ratingLabels = { 1: 'Poor', 2: 'Fair', 3: 'Good', 4: 'Very Good', 5: 'Excellent' };
  $('.star-btn').on('click', function(){
    const val = parseInt($(this).data('index'), 10);
    $('#rating_input').val(val);
    $('#rating-text').text(ratingLabels[val] + ' (' + val + '/5)');
    $('.star-btn').each(function(){
      const idx = parseInt($(this).data('index'), 10);
      $(this).toggleClass('active', idx <= val).text(idx <= val ? '★' : '☆');
    });
  });

  /* Payment Toggle */
  $('[data-pay]').on('click', function(){
    $('[data-pay]').removeClass('active');
    $(this).addClass('active');
    const method = $(this).data('pay');
    $('#payment_method').val(method);
    $('#stripe-card-container').toggleClass('show', method === 'stripe');
  });

  /* Order Type Sync */
  function applyOrderType(type){
    $('[data-co-type]').removeClass('active');
    $(`[data-co-type="${type}"]`).addClass('active');
    $('#input_order_type').val(type);

    const areaId = localStorage.getItem('areas');
    const branchId = localStorage.getItem('selectedBranchId');
    const areaName = localStorage.getItem('selectedAreaName');
    const fee = parseFloat(localStorage.getItem('selectedDeliveryFee')) || 0;

    if (type === 'delivery') {
      $('#coAddressField').show();
      if (areaId) $('#input_area_id').val(areaId);
      $('#input_branch_id').val('');
      $('#input_delivery_fee').val(fee);
      $('#displayDeliveryFee').text('Rs. ' + fee.toLocaleString('en-US'));
      const grand = subtotal + fee;
      $('#displayGrandTotal').text('Rs. ' + grand.toLocaleString('en-US'));
      $('#input_grand_total').val(grand.toFixed(2));
      if (areaName) $('#coSelectedLocationText').text(areaName);
    } else {
      $('#coAddressField').hide();
      $('#input_area_id').val('');
      if (branchId) $('#input_branch_id').val(branchId);
      $('#input_delivery_fee').val(0);
      $('#displayDeliveryFee').text('Rs. 0 (' + (type === 'pickup' ? 'Pickup' : 'Dine-In') + ')');
      $('#displayGrandTotal').text('Rs. ' + subtotal.toLocaleString('en-US'));
      $('#input_grand_total').val(subtotal.toFixed(2));
      if (areaName) $('#coSelectedLocationText').text(areaName);
    }
  }

  $('[data-co-type]').on('click', function(){
    applyOrderType($(this).data('co-type'));
  });

  function checkSelectedBranchStatus(){
    const sel = document.getElementById('coBranchSelect');
    if (!sel) return true;
    const opt = sel.options[sel.selectedIndex];
    const isOpen = opt && opt.dataset.open === '1';
    const warn = document.getElementById('coBranchClosedWarn');
    const btn = document.getElementById('placeOrderBtn');
    if (!isOpen && opt) {
      warn.textContent = 'Cannot place order — ' + (opt.dataset.reason || 'Selected branch is currently closed.');
      warn.style.display = 'block';
      if (btn) btn.disabled = true;
      return false;
    }
    warn.style.display = 'none';
    if (btn) btn.disabled = false;
    return true;
  }

  function recalculateCheckoutFee(){
    const orderType = ($('#input_order_type').val() || 'delivery').toLowerCase();
    const notice = document.getElementById('coFarBranchNotice');
    if (orderType !== 'delivery') {
      if (notice) notice.style.display = 'none';
      return;
    }

    const areaSel = document.getElementById('coAreaSelect');
    const branchSel = document.getElementById('coBranchSelect');
    const addrEl = document.getElementById('fullAddress');
    const areaId = areaSel ? areaSel.value : ($('#input_area_id').val() || '');
    const branchId = branchSel ? branchSel.value : ($('#input_branch_id').val() || '');
    const addrText = addrEl ? addrEl.value.trim() : '';

    if (!areaId) {
      if (notice) notice.style.display = 'none';
      return;
    }

    $('#input_area_id').val(areaId);
    localStorage.setItem('areas', areaId);
    if (areaSel && areaSel.selectedIndex >= 0) {
      const aName = areaSel.options[areaSel.selectedIndex].dataset.name;
      if (aName) localStorage.setItem('selectedAreaName', aName);
    }

    const params = new URLSearchParams();
    if (branchId) params.set('branch_id', branchId);
    if (addrText) params.set('address', addrText);
    const feeUrl = "{{ route('get.delivery.fee', ':id') }}".replace(':id', areaId) + (params.toString() ? ('?' + params.toString()) : '');
    $.get(feeUrl, function(res){
      if (res.status === 'success') {
        localStorage.setItem('selectedDeliveryFee', res.delivery_fee);
        $('#input_delivery_fee').val(res.delivery_fee);
        const extraRow = document.getElementById('coExtraFeeRow');
        const extraEl = document.getElementById('displayExtraFee');
        $('#displayDeliveryFee').text('Rs. ' + res.base_fee.toLocaleString('en-US'));
        if (res.is_far_branch && res.extra_fee > 0) {
          if (extraRow) extraRow.style.display = 'flex';
          if (extraEl) extraEl.textContent = '+ Rs. ' + res.extra_fee.toLocaleString('en-US');
          if (notice) {
            notice.innerHTML = '<strong>Far-away branch selected:</strong> Normal Delivery Rs. ' + res.base_fee + ' + Extra Far-Branch Charge Rs. ' + res.extra_fee + ' = <strong>Rs. ' + res.delivery_fee + '</strong>';
            notice.style.display = 'block';
          }
        } else {
          if (extraRow) extraRow.style.display = 'none';
          if (notice) {
            notice.innerHTML = 'Nearby branch area — Normal Delivery Fee: <strong>Rs. ' + res.base_fee + '</strong>';
            notice.style.display = 'block';
          }
        }
        const grand = subtotal + parseFloat(res.delivery_fee);
        $('#displayGrandTotal').text('Rs. ' + grand.toLocaleString('en-US'));
        $('#input_grand_total').val(grand.toFixed(2));
      }
    });
  }

  document.getElementById('coAreaSelect')?.addEventListener('change', recalculateCheckoutFee);
  let addrTimer = null;
  document.getElementById('fullAddress')?.addEventListener('input', function(){
    clearTimeout(addrTimer);
    addrTimer = setTimeout(recalculateCheckoutFee, 350);
  });

  document.getElementById('coBranchSelect')?.addEventListener('change', function(){
    const branchId = this.value;
    $('#input_branch_id').val(branchId);
    localStorage.setItem('selectedBranchId', branchId);
    recalculateCheckoutFee();
    checkSelectedBranchStatus();
  });

  $(document).ready(function(){
    const savedType = localStorage.getItem('orderType') || 'delivery';
    applyOrderType(savedType);
    const savedBranch = localStorage.getItem('selectedBranchId');
    const savedArea = localStorage.getItem('areas');
    const bSel = document.getElementById('coBranchSelect');
    const aSel = document.getElementById('coAreaSelect');
    if (bSel && savedBranch) bSel.value = savedBranch;
    if (bSel) $('#input_branch_id').val(bSel.value);
    if (aSel && savedArea) aSel.value = savedArea;
    recalculateCheckoutFee();
    checkSelectedBranchStatus();

    if (typeof trackFbEvent === 'function') {
      trackFbEvent('InitiateCheckout', {
        value: parseFloat("{{ $grandTotal }}") || subtotal,
        currency: 'PKR',
        num_items: {{ count($cart) }}
      });
    }

    const phoneEl = document.querySelector('#phone');
    if (phoneEl && window.intlTelInput) {
      window.intlTelInput(phoneEl, { initialCountry: 'pk' });
    }
  });

  window.changeCheckoutQty = function(id, action){
    $.post("{{ route('cart.update') }}", {
      _token: "{{ csrf_token() }}",
      id: id,
      action: action,
      restaurant_id: "{{ $restaurant->id }}"
    }, function(res){
      if (res.status === 'success') location.reload();
    });
  };

  /* Form Submit */
  $(document).on('submit', '.myform', async function(e){
    e.preventDefault();
    const form = this;
    const $btn = $('#placeOrderBtn');
    const orig = $btn.text();
    const orderType = ($('#input_order_type').val() || 'delivery').toLowerCase();

    if (orderType === 'delivery' && !$('#input_area_id').val()) {
      Swal.fire('Select Area', 'Please select your delivery area first.', 'warning');
      return;
    }
    if (orderType === 'pickup' && !$('#input_branch_id').val()) {
      Swal.fire('Select Branch', 'Please select a pickup branch first.', 'warning');
      return;
    }

    $btn.prop('disabled', true).text('Placing Order...');

    if ($('#payment_method').val() === 'stripe' && stripe && cardElement) {
      const { token, error } = await stripe.createToken(cardElement);
      if (error) {
        $btn.prop('disabled', false).text(orig);
        Swal.fire('Card Error', error.message, 'error');
        return;
      }
      $('#stripe_token').val(token.id);
    }

    const formdata = new FormData(form);
    $.ajax({
      url: $(form).attr('action'),
      method: 'POST',
      data: formdata,
      processData: false,
      contentType: false,
      success: function(res){
        if (res.status === 'success') {
          if (typeof trackFbEvent === 'function') {
            trackFbEvent('Purchase', {
              value: parseFloat(String(res.total).replace(/[^0-9.]/g, '')) || 0,
              currency: 'PKR',
              content_type: 'product'
            }, res.event_id);
          }

          let rows = '';
          (res.items || []).forEach(function(it){
            rows += `<tr><td><b>${it.name}</b></td><td style="text-align:center">${it.qty}x</td><td style="text-align:right">${it.price}</td></tr>`;
          });
          const receiptHtml = `
            <div style="font-family:'Courier New',monospace;font-size:12px">
              <div style="text-align:center;border-bottom:1px dashed #000;padding-bottom:8px;margin-bottom:8px">
                <strong>${res.restaurant}</strong><br>${res.branch} Branch<br>Order #${res.order_id}
              </div>
              <div><b>Customer:</b> ${res.customer}</div>
              <div><b>Contact:</b> ${res.customerphone}</div>
              <div><b>Address:</b> ${res.customeraddress}</div>
              <table style="width:100%;margin-top:8px;border-collapse:collapse">
                <thead><tr><th align="left">ITEM</th><th>QTY</th><th align="right">PRICE</th></tr></thead>
                <tbody>${rows}</tbody>
              </table>
              <div style="border-top:1px dashed #000;margin-top:8px;padding-top:6px">
                <div>Subtotal: ${res.subtotal}</div>
                <div>Delivery: ${res.fee}</div>
                <div><strong>GRAND TOTAL: RS ${res.total}</strong></div>
              </div>
            </div>`;

          Swal.fire({
            title: 'Order Successful!',
            html: `<div style="text-align:left;border:1px solid #ddd;padding:10px;background:#fff">${receiptHtml}</div>`,
            width: '420px',
            showCancelButton: true,
            confirmButtonText: 'Download Receipt',
            confirmButtonColor: '#BB961F',
            cancelButtonText: 'Done',
            allowOutsideClick: false
          }).then(function(result){
            if (result.isConfirmed) {
              $('#print-section').html(receiptHtml).show();
              window.print();
              $('#print-section').hide().empty();
            }
            window.location.href = res.redirect || "{{ route('restaurant.home') }}";
          });
        } else {
          $btn.prop('disabled', false).text(orig);
          Swal.fire('Error', res.message || res.error || 'Something went wrong!', 'error');
        }
      },
      error: function(xhr){
        $btn.prop('disabled', false).text(orig);
        let msg = 'Something went wrong!';
        if (xhr.responseJSON) {
          msg = xhr.responseJSON.message || xhr.responseJSON.error || msg;
        }
        Swal.fire('Error', msg, 'error');
      }
    });
  });
})();
</script>
@endpush
