<script>
(function(){
  "use strict";
  const currentRestaurantId = "{{ $restaurant->id ?? '' }}";
  const imageBase = "{{ asset('public/restaurant_images/product') }}";
  const fallbackImg = "{{ asset('website-assets/assets/home/images/karahi.webp') }}";
  const csrfToken = "{{ csrf_token() }}";

  const esc = t => $('<div>').text(t ?? '').html().replace(/"/g, '&quot;');

  let selectedProduct = null;
  let currentQty = 1;
  let currentMode = localStorage.getItem('orderType') || 'delivery';

  /* ================= MODAL HELPERS ================= */
  function openScModal(id){
    const el = document.getElementById(id);
    if (el) { el.classList.add('open'); document.body.style.overflow = 'hidden'; }
  }
  function closeScModal(id){
    const el = document.getElementById(id);
    if (el) { el.classList.remove('open'); document.body.style.overflow = ''; }
  }

  $('#closeCityModal, #cancelCityModal').on('click', function(){ closeScModal('cityModal'); });
  $('#closeProductModal').on('click', function(){ closeScModal('productModal'); });
  $('.sc-modal-backdrop').on('click', function(e){
    if (e.target === this) closeScModal(this.id);
  });

  /* ================= LOCATION / ORDER TYPE ================= */
  let areasSelect2Ready = false;
  function initAreasSelect2(){
    if (areasSelect2Ready || !$.fn.select2) return;
    areasSelect2Ready = true;
    $('#areas').select2({
      dropdownParent: $('#cityModal'),
      placeholder: 'Search your area...',
      width: '100%',
      allowClear: true
    });
  }

  function updateLocationPill(){
    const mode = localStorage.getItem('orderType') || 'delivery';
    const areaName = localStorage.getItem('selectedAreaName');
    const cityName = localStorage.getItem('selectedCityName');
    if (mode === 'pickup' && areaName) {
      $('#currentLocationText').text('Pickup: ' + areaName);
    } else if (areaName) {
      $('#currentLocationText').text(areaName + (cityName ? ', ' + cityName : ''));
    } else {
      $('#currentLocationText').text('Select Location');
    }
  }

  function setModeUI(mode){
    currentMode = mode;
    $('.sc-mode-btn').removeClass('active');
    if (mode === 'pickup') {
      $('#modePickupBtn').addClass('active');
      $('#deliveryFieldsWrap').hide();
      $('#pickupFieldsWrap').show();
      $('#confirmLocationBtn').prop('disabled', !$('#pickupBranch').val());
    } else {
      $('#modeDeliveryBtn').addClass('active');
      $('#pickupFieldsWrap').hide();
      $('#deliveryFieldsWrap').show();
      $('#confirmLocationBtn').prop('disabled', !$('#areas').val());
    }
  }

  $('.sc-mode-btn').on('click', function(){
    setModeUI($(this).data('mode'));
  });

  $('#changeLocationBtn, #drawerLocationBtn').on('click', function(){
    // Close drawer if open
    $('#menuDrawer').removeClass('open');
    $('#overlay').removeClass('show');
    setModeUI(localStorage.getItem('orderType') || 'delivery');
    openScModal('cityModal');
    initAreasSelect2();

    // Auto-select first city if only one or none selected
    const $city = $('#citySelect');
    if (!$city.val() && $city.find('option').length === 2) {
      $city.val($city.find('option').eq(1).val()).trigger('change');
    }
  });

  $('#citySelect').on('change', function(){
    const cityId = $(this).val();
    const $area = $('#areas');
    if (!cityId) {
      $area.empty().append('<option value="">Select Area</option>').trigger('change');
      return;
    }
    $area.empty().append('<option value="">Loading Areas...</option>');
    $.get("{{ url('get-areas') }}/" + cityId, function(data){
      $area.empty().append('<option value="">Select Area</option>');
      if (data && data.length > 0) {
        data.forEach(function(v){
          const fee = (v.restaurant_area && v.restaurant_area.delivery_fee) ? ' — Rs. ' + v.restaurant_area.delivery_fee : '';
          const time = (v.restaurant_area && v.restaurant_area.delivery_time) ? ' (' + v.restaurant_area.delivery_time + ' mins)' : '';
          $area.append(`<option value="${v.id}" data-name="${v.name}">${v.name}${fee}${time}</option>`);
        });
        const savedArea = localStorage.getItem('areas');
        if (savedArea && $area.find(`option[value="${savedArea}"]`).length) {
          $area.val(savedArea);
        }
      } else {
        $area.append('<option value="">No areas found</option>');
      }
      $area.trigger('change');
    });
  });

  function previewDeliveryFee(){
    const areaId = $('#areas').val();
    const branchId = $('#deliveryBranch').val();
    const $opt = $('#deliveryBranch option:selected');
    const isOpen = String($opt.data('open')) === '1';
    const reason = $opt.data('reason') || 'This branch is currently closed.';

    if (!isOpen && branchId) {
      $('#deliveryBranchFeePreview').html('<span style="color:#b91c1c">' + esc(reason) + '</span>');
      $('#confirmLocationBtn').prop('disabled', true);
      return;
    }

    if (!areaId) {
      $('#deliveryBranchFeePreview').text('');
      $('#confirmLocationBtn').prop('disabled', true);
      return;
    }

    const feeUrl = "{{ route('get.delivery.fee', ':id') }}".replace(':id', areaId) + (branchId ? ('?branch_id=' + branchId) : '');
    $.get(feeUrl, function(res){
      if (res.status !== 'success') {
        $('#deliveryBranchFeePreview').text(res.message);
        $('#confirmLocationBtn').prop('disabled', true);
        return;
      }
      if (res.status === 'success') {
        let txt = 'Delivery Fee: <strong>Rs. ' + res.delivery_fee.toLocaleString('en-US') + '</strong>';
        if (res.is_far_branch && res.extra_fee > 0) {
          txt += ' <small style="color:#9A7B18">(Base Rs. ' + res.base_fee + ' + Far Branch Extra Rs. ' + res.extra_fee + ')</small>';
        }
        $('#deliveryBranchFeePreview').html(txt);
        $('#confirmLocationBtn').prop('disabled', false);
      }
    });
  }

  $('#areas, #deliveryBranch').on('change', function(){
    if (currentMode === 'delivery') previewDeliveryFee();
  });
  $('#pickupBranch').on('change', function(){
    if (currentMode === 'pickup') {
      const $opt = $(this).find('option:selected');
      const isClosed = String($opt.data('closed')) === '1';
      const reason = $opt.data('reason') || 'This branch is temporarily closed.';
      if (isClosed && $(this).val()) {
        $('#pickupBranchClosedMsg').text('Branch Closed: ' + reason).show();
        $('#confirmLocationBtn').prop('disabled', true);
      } else {
        $('#pickupBranchClosedMsg').hide().text('');
        $('#confirmLocationBtn').prop('disabled', !$(this).val());
      }
    }
  });

  window.saveAndClose = function(){
    const $btn = $('#confirmLocationBtn');
    $btn.prop('disabled', true).text('Saving...');

    if (currentMode === 'delivery') {
      const areaId = $('#areas').val();
      const areaName = $('#areas option:selected').data('name') || $('#areas option:selected').text();
      const cityName = $('#citySelect option:selected').text();
      const branchId = $('#deliveryBranch').val();
      if (!areaId) {
        $btn.prop('disabled', false).text('Confirm');
        return;
      }
      const feeUrl = "{{ route('get.delivery.fee', ':id') }}".replace(':id', areaId) + (branchId ? ('?branch_id=' + branchId) : '');
      $.get(feeUrl, function(res){
        if (res.status === 'success') {
          localStorage.setItem('orderType', 'delivery');
          localStorage.setItem('areas', areaId);
          localStorage.setItem('selectedAreaName', areaName);
          localStorage.setItem('selectedCityName', cityName);
          localStorage.setItem('selectedDeliveryFee', res.delivery_fee);
          if (branchId) localStorage.setItem('selectedBranchId', branchId);
          else localStorage.removeItem('selectedBranchId');
          $.post("{{ url('set-order-type') }}", { _token: csrfToken, type: 'delivery' });
          updateLocationPill();
          loadCartItems();
          closeScModal('cityModal');
        } else {
          Swal.fire('Unavailable', 'Delivery charges are not configured for this area.', 'warning');
        }
        $btn.prop('disabled', false).text('Confirm');
      }).fail(function(){
        $btn.prop('disabled', false).text('Confirm');
      });
    } else {
      const branchId = $('#pickupBranch').val();
      const branchName = $('#pickupBranch option:selected').data('name') || $('#pickupBranch option:selected').text();
      if (!branchId) {
        $btn.prop('disabled', false).text('Confirm');
        return;
      }
      localStorage.setItem('orderType', 'pickup');
      localStorage.setItem('selectedBranchId', branchId);
      localStorage.setItem('selectedAreaName', branchName);
      localStorage.setItem('selectedDeliveryFee', 0);
      localStorage.removeItem('areas');
      $.post("{{ url('set-order-type') }}", { _token: csrfToken, type: 'pickup' });
      updateLocationPill();
      loadCartItems();
      closeScModal('cityModal');
      $btn.prop('disabled', false).text('Confirm');
    }
  };

  function matchNearestArea(lat, lng, silent, detectedLabel){
    $.get("{{ route('get.all.areas.coords') }}", function(areasFromDB){
      let nearest = null, minDist = Infinity;
      (areasFromDB || []).forEach(function(a){
        if (a.latitude && a.longitude) {
          const d = haversine(lat, lng, parseFloat(a.latitude), parseFloat(a.longitude));
          if (d < minDist) { minDist = d; nearest = a; }
        }
      });

      const isFarCity = !nearest || minDist > 25;

      if (silent) {
        if (isFarCity) {
          const cityLabel = detectedLabel || 'Outside Service Area';
          localStorage.setItem('detectedRealLocation', cityLabel);
          localStorage.removeItem('areas');
          if (!localStorage.getItem('selectedAreaName')) {
            $('#currentLocationText').text(cityLabel);
          }
          return;
        }
        const $openOpt = $('#deliveryBranch option[data-open="1"]').first();
        const branchId = $openOpt.length ? $openOpt.val() : ($('#deliveryBranch').val() || '');
        const feeUrl = "{{ route('get.delivery.fee', ':id') }}".replace(':id', nearest.id) + (branchId ? ('?branch_id=' + branchId) : '');
        $.get(feeUrl, function(res){
          if (res.status === 'success') {
            localStorage.setItem('orderType', 'delivery');
            localStorage.setItem('areas', nearest.id);
            localStorage.setItem('selectedAreaName', nearest.name);
            localStorage.setItem('selectedCityName', 'Karachi');
            localStorage.setItem('selectedDeliveryFee', res.delivery_fee);
            if (branchId) localStorage.setItem('selectedBranchId', branchId);
            updateLocationPill();
            loadCartItems();
          }
        });
      } else {
        if (isFarCity) {
          const label = detectedLabel || 'your current city';
          $('#locationMessage').html(`<span style="color:#9A7B18">Your location is <strong>${esc(label)}</strong> (~${Math.round(minDist)} km from nearest branch). Please select a delivery area below — far-branch extra charges will apply.</span>`);
          if (nearest) {
            $('#areas').val(nearest.id).trigger('change');
          }
          return;
        }
        if ($('#citySelect').val() != nearest.city_id) {
          $('#citySelect').val(nearest.city_id);
        }
        $('#areas').val(nearest.id).trigger('change');
        $('#locationMessage').html(`<span style="color:#14532D">Detected: ${esc(detectedLabel ? detectedLabel + ', ' : '')}${esc(nearest.name)} (${minDist.toFixed(1)} km away)</span>`);
        previewDeliveryFee();
      }
    }).fail(function(){
      if (!silent) $('#locationMessage').html('<span style="color:#b91c1c">Unable to load areas. Please select manually.</span>');
    });
  }

  function reverseGeocodeAndMatch(lat, lng, silent, fallbackLabel){
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
      .then(r => r.json())
      .then(geo => {
        const addr = geo && geo.address ? geo.address : {};
        const parts = [addr.suburb || addr.neighbourhood || addr.town, addr.city || addr.state_district || addr.state].filter(Boolean);
        const label = parts.length ? parts.join(', ') : (fallbackLabel || '');
        matchNearestArea(lat, lng, silent, label);
      })
      .catch(() => matchNearestArea(lat, lng, silent, fallbackLabel || ''));
  }

  function autoDetectLocation(silent){
    if (!silent) {
      $('#locationMessage').html('<span style="color:#9A7B18">Detecting your exact location...</span>');
    }
    const fallbackToIp = function(){
      fetch('https://ipwho.is/')
        .then(r => r.json())
        .then(d => {
          if (d && d.success && d.latitude && d.longitude) {
            const lbl = [d.city, d.region].filter(Boolean).join(', ');
            matchNearestArea(parseFloat(d.latitude), parseFloat(d.longitude), silent, lbl);
          } else {
            return fetch('https://ipapi.co/json/').then(r => r.json()).then(d2 => {
              if (d2 && d2.latitude && d2.longitude) {
                const lbl2 = [d2.city, d2.region].filter(Boolean).join(', ');
                matchNearestArea(parseFloat(d2.latitude), parseFloat(d2.longitude), silent, lbl2);
              } else if (!silent) {
                $('#locationMessage').html('<span style="color:#b91c1c">Could not detect location automatically. Please select your area manually.</span>');
              }
            });
          }
        })
        .catch(() => {
          if (!silent) $('#locationMessage').html('<span style="color:#b91c1c">Location permission denied or unavailable. Please select manually.</span>');
        });
    };

    if (!navigator.geolocation) {
      fallbackToIp();
      return;
    }

    navigator.geolocation.getCurrentPosition(
      function(pos){
        reverseGeocodeAndMatch(pos.coords.latitude, pos.coords.longitude, silent, '');
      },
      function(){
        fallbackToIp();
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
  }

  window.getCurrentLocation = function(){
    autoDetectLocation(false);
  };

  function haversine(lat1, lon1, lat2, lon2){
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  }

  /* ================= PRODUCT MODAL (VARIANTS + ADDONS) ================= */
  window.openProductModalById = function(productId){
    const catalog = window.productsCatalog || {};
    const product = catalog[productId];
    if (!product) return;

    selectedProduct = product;
    currentQty = 1;
    $('#modalQtyDisplay').text(currentQty);
    $('#modalProductName').text(product.name);
    $('#modalProductDescription').text(product.description || '');
    $('#specialInstructions').val('');

    const imgEl = document.getElementById('modalProductImage');
    imgEl.src = product.image ? `${imageBase}/${product.image}` : fallbackImg;
    imgEl.onerror = function(){ this.src = fallbackImg; };

    // Variants
    const $vList = $('#variantsList').empty();
    if (product.variants && product.variants.length > 0) {
      $('#variantsWrapper').show();
      product.variants.forEach(function(v, idx){
        $vList.append(`
          <label class="sc-opt-row">
            <span><strong>${esc(v.name)}</strong> <small style="color:var(--grey)">Rs. ${parseFloat(v.price).toLocaleString('en-US')}</small></span>
            <input type="radio" name="product_variant" value="${v.price}" data-name="${esc(v.name)}" ${idx === 0 ? 'checked' : ''} onchange="updateModalTotal()">
          </label>
        `);
      });
    } else {
      $('#variantsWrapper').hide();
    }

    // Options
    const $dList = $('#drinksList').empty();
    if (product.options && product.options.length > 0) {
      $('#drinksWrapper').show();
      product.options.forEach(function(opt, idx){
        $dList.append(`
          <label class="sc-opt-row">
            <span>${esc(opt)}</span>
            <input type="radio" name="product_option" value="${esc(opt)}" ${idx === 0 ? 'checked' : ''}>
          </label>
        `);
      });
    } else {
      $('#drinksWrapper').hide();
    }

    // Addons
    const $aList = $('#addonsList').empty();
    if (product.addons && product.addons.length > 0) {
      $('#addonsWrapper').show();
      product.addons.forEach(function(ad){
        $aList.append(`
          <label class="sc-opt-row">
            <span>${esc(ad.name)} <small style="color:var(--grey)">+ Rs. ${parseFloat(ad.price).toLocaleString('en-US')}</small></span>
            <input type="checkbox" class="addon-checkbox" value="${ad.price}" data-id="${ad.id}" data-name="${esc(ad.name)}" onchange="updateModalTotal()">
          </label>
        `);
      });
    } else {
      $('#addonsWrapper').hide();
    }

    updateModalTotal();
    openScModal('productModal');
  };

  window.changeModalQty = function(action){
    if (action === 'plus') currentQty++;
    else if (currentQty > 1) currentQty--;
    $('#modalQtyDisplay').text(currentQty);
    updateModalTotal();
  };

  window.updateModalTotal = function(){
    if (!selectedProduct) return;
    const $v = $('input[name="product_variant"]:checked');
    const base = $v.length ? parseFloat($v.val()) : parseFloat(selectedProduct.price || 0);
    let addons = 0;
    $('.addon-checkbox:checked').each(function(){ addons += parseFloat($(this).val()) || 0; });
    const total = (base + addons) * currentQty;
    $('#modalDisplayPrice').text(base.toLocaleString('en-US'));
    $('#modalTotalPrice').text(total.toLocaleString('en-US'));
  };

  $('#confirmAddToCart').on('click', function(){
    if (!selectedProduct) return;
    const $btn = $(this);
    const $v = $('input[name="product_variant"]:checked');
    const variantData = $v.length ? { name: $v.attr('data-name'), price: $v.val() } : null;
    const selectedOption = $('input[name="product_option"]:checked').val() || null;

    const selectedAddons = [];
    let addonsTotal = 0;
    $('.addon-checkbox:checked').each(function(){
      addonsTotal += parseFloat($(this).val()) || 0;
      selectedAddons.push({ id: $(this).attr('data-id'), name: $(this).attr('data-name'), price: $(this).val() });
    });

    const base = $v.length ? (parseFloat($v.val()) || 0) : (parseFloat(selectedProduct.price) || 0);
    const unitPrice = (base + addonsTotal).toFixed(2);
    const lineTotal = ((base + addonsTotal) * currentQty).toLocaleString('en-US');

    $btn.prop('disabled', true).html('<span>Adding...</span><span>Please wait</span>');

    $.ajax({
      url: "{{ route('cart.add') }}",
      method: "POST",
      data: {
        _token: csrfToken,
        id: selectedProduct.id,
        name: selectedProduct.name,
        variant: variantData,
        option: selectedOption,
        instructions: $('#specialInstructions').val(),
        price: unitPrice,
        quantity: currentQty,
        total_price: unitPrice,
        image: selectedProduct.image,
        addons: selectedAddons,
        area_id: localStorage.getItem('areas'),
        branch_id: localStorage.getItem('selectedBranchId'),
        restaurant_id: currentRestaurantId
      },
      success: function(res){
        if (res.status === 'time_error') {
          Swal.fire({
            icon: 'warning',
            title: 'Not available now',
            text: res.message,
            confirmButtonColor: '#BB961F',
            confirmButtonText: 'Back'
          });
          return;
        }
        if (res.status === 'success') {
          $('#cartCount').text(res.cartCount).removeClass('bump');
          void document.getElementById('cartCount').offsetWidth;
          $('#cartCount').addClass('bump');
          if (typeof trackFbEvent === 'function') {
            trackFbEvent('AddToCart', {
              content_ids: [String(selectedProduct.id)],
              content_name: selectedProduct.name,
              content_type: 'product',
              value: parseFloat(unitPrice) * currentQty,
              currency: 'PKR'
            });
          }
          closeScModal('productModal');
          loadCartItems();
          Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 1800 })
            .fire({ icon: 'success', title: 'Added to cart' });
        }
      },
      error: function(xhr){
        Swal.fire('Error', 'Could not add item to cart (' + xhr.status + ')', 'error');
      },
      complete: function(){
        $btn.prop('disabled', false).html(`<span>Rs. <span id="modalTotalPrice">${lineTotal}</span></span><span>Add to Cart &rarr;</span>`);
      }
    });
  });

  /* ================= CART DRAWER (LARAVEL SESSION) ================= */
  window.updateCartCount = function(){
    if (!currentRestaurantId) return;
    $.get("{{ route('cart.count') }}", { restaurant_id: currentRestaurantId }, function(data){
      $('#cartCount').text(data.count || 0);
    });
  };

  window.loadCartItems = function(){
    if (!currentRestaurantId) return;
    $.get("{{ route('cart.get.details') }}", { restaurant_id: currentRestaurantId }, function(res){
      const cart = res.cart || {};
      const keys = Object.keys(cart);
      const orderType = localStorage.getItem('orderType') || 'delivery';
      const deliveryFee = orderType === 'delivery' ? (parseFloat(localStorage.getItem('selectedDeliveryFee')) || 0) : 0;

      if (!keys.length) {
        $('#cartItems').empty();
        $('#cartEmpty').show();
        $('#cartFoot').hide();
        $('#clearCartBtn').hide();
        $('#cartCount').text(0);
        return;
      }

      let html = '';
      let subtotal = 0;
      let totalQty = 0;

      keys.forEach(function(id){
        const item = cart[id];
        const qty = parseInt(item.quantity, 10) || 1;
        const price = parseFloat(item.price) || 0;
        const line = qty * price;
        subtotal += line;
        totalQty += qty;

        const img = item.image ? `${imageBase}/${item.image}` : fallbackImg;
        let meta = '';
        if (item.variant && item.variant.name) meta += `<div>${esc(item.variant.name)}</div>`;
        if (item.option) meta += `<div>Option: ${esc(item.option)}</div>`;
        if (item.addons && item.addons.length) {
          meta += `<div>+ ${esc(item.addons.map(a => a.name).join(', '))}</div>`;
        }

        html += `
          <div class="cart-item">
            <img src="${img}" alt="" onerror="this.src='${fallbackImg}'">
            <div class="ci-info">
              <h5>${$('<div>').text(item.name).html()}</h5>
              <div class="ci-price">Rs. ${price.toLocaleString('en-US')} each ${meta}</div>
              <span class="qty">
                <button type="button" data-cart="${esc(id)}" data-act="minus" aria-label="Decrease quantity">&minus;</button>
                <span>${qty}</span>
                <button type="button" data-cart="${esc(id)}" data-act="plus" aria-label="Increase quantity">+</button>
              </span><br>
              <button type="button" class="ci-remove" data-cart="${esc(id)}" data-act="remove">Remove</button>
            </div>
            <div class="ci-line">Rs. ${line.toLocaleString('en-US')}</div>
          </div>`;
      });

      const grand = subtotal + deliveryFee;
      $('#cartItems').html(html);
      $('#cartEmpty').hide();
      $('#cartFoot').show();
      $('#clearCartBtn').show();
      $('#subTotal').text('Rs. ' + subtotal.toLocaleString('en-US'));
      $('#delFee').text(orderType === 'pickup' ? 'Rs. 0 (Pickup)' : 'Rs. ' + deliveryFee.toLocaleString('en-US'));
      $('#grandTotal').text('Rs. ' + grand.toLocaleString('en-US'));
      $('#cartCount').text(totalQty);
    });
  };

  window.changeCartQty = function(id, action){
    $.post("{{ route('cart.update') }}", {
      _token: csrfToken,
      id: id,
      action: action,
      restaurant_id: currentRestaurantId
    }, function(){
      loadCartItems();
      updateCartCount();
    });
  };

  $('#cartItems').on('click', '[data-cart]', function(){
    changeCartQty($(this).attr('data-cart'), $(this).attr('data-act'));
  });

  $('#clearCartBtn').on('click', function(){
    $.post("{{ route('cart.clear') }}", {
      _token: csrfToken,
      restaurant_id: currentRestaurantId
    }, function(){
      loadCartItems();
      updateCartCount();
    });
  });

  /* ================= INIT ================= */
  $(document).ready(function(){
    // Re-detect if not yet detected or if previously matched with old fallback
    if (!localStorage.getItem('areas') || localStorage.getItem('detectedRealLocation')) {
      autoDetectLocation(true);
    }
    updateLocationPill();
    updateCartCount();
    loadCartItems();
  });
})();
</script>
