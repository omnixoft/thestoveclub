<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="data:,">
<title>Counter POS — The Stove Club</title>
<link rel="stylesheet" href="{{ asset('admin-assets/css/style.css') }}">
</head>
<body>
<div id="view-pos" class="on">
  <div class="pos-top">
    <div class="mark">
      <span class="flame"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c1 3-1.5 4.6-2.6 6C8.6 9.2 8 10.4 8 12a4.5 4.5 0 0 0 9 0c0-1.2-.4-2.2-1-3.1-.4 1-1 1.7-1.9 2.1.3-2.3-.6-5.4-2.1-7.5C11.6 3 12 2 12 2Z"/></svg></span>
      <div><h2>The Stove Club</h2><small>Counter · POS Terminal</small></div>
    </div>
    <a href="{{ route('order.home') }}" class="btn btn-line btn-sm">Orders Board</a>
    <a href="{{ route('restaurant.dashboard') }}" class="btn btn-ghost btn-sm" style="color:#DCE7DE">&larr; Back to Admin</a>
    <div class="clock" id="posClock">--:--</div>
  </div>

  <div class="pos-body">
    <div class="pos-left">
      <div class="pos-search">
        <div class="searchbox">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input id="posSearch" type="search" placeholder="Search dishes… (F2)">
        </div>
        <select class="inp" id="posCatSel" style="width:auto;min-width:180px">
          <option value="">All Categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="chips" id="posChips">
        <button type="button" class="chip active" data-cat="">All</button>
        @foreach($categories as $cat)
          <button type="button" class="chip" data-cat="{{ $cat->id }}">{{ $cat->name }}</button>
        @endforeach
      </div>

      <div class="pos-grid" id="posGrid">
        <p class="muted">Loading dishes...</p>
      </div>
    </div>

    <aside class="pos-right">
      <div class="bill-h">
        <h3>Current Bill</h3>
        <span class="badge b-plain" style="background:var(--cream2);color:var(--ink2)" id="billCount">0 items</span>
      </div>
      <div class="bill-items" id="billItems">
        <p class="muted" style="text-align:center;padding:30px 10px">Tap any dish to add it to the bill.</p>
      </div>
      <div class="bill-f">
        <label>Order Type</label>
        <div class="pills" id="billType">
          <button class="pill active" type="button" data-type="takeaway">Takeaway</button>
          <button class="pill" type="button" data-type="delivery">Delivery</button>
          <button class="pill" type="button" data-type="dine_in">Dine-in</button>
          <button class="pill" type="button" data-type="pickup">Pickup</button>
        </div>
        <label for="billPay">Payment Method</label>
        <select id="billPay">
          <option value="Cash">Cash</option>
          <option value="cod">COD</option>
          <option value="online">Online</option>
        </select>
        <label for="billSrc">Source</label>
        <select id="billSrc">
          <option value="offline">Offline</option>
          <option value="website">Website</option>
          <option value="whatsapp">WhatsApp</option>
          <option value="instagram">Instagram</option>
        </select>
        <div class="bill-total"><span>TOTAL</span><span class="t" id="billTotal">Rs. 0</span></div>
        <div class="bill-btns">
          <button class="btn btn-line" type="button" id="clearBillBtn">Clear</button>
          <button class="btn btn-gold" type="button" id="payBtn" style="min-height:48px">Pay &amp; Save</button>
        </div>
      </div>
    </aside>
  </div>
</div>

<div class="modal-scrim" id="posVarModalScrim">
  <div class="modal" style="max-width:460px">
    <div class="modal-h">
      <h3 id="posVarTitle">Select Variant</h3>
      <button type="button" class="x" onclick="closePosVarModal()">&times;</button>
    </div>
    <div class="modal-b">
      <div id="posVarGroup" style="margin-bottom:14px;display:none">
        <div style="font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;color:var(--ink2);margin-bottom:8px">Size / Variant</div>
        <div id="posVarList"></div>
      </div>
      <div id="posOptGroup" style="margin-bottom:14px;display:none">
        <div style="font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;color:var(--ink2);margin-bottom:8px">Option</div>
        <div id="posOptList"></div>
      </div>
      <div id="posAddonGroup" style="display:none">
        <div style="font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;color:var(--ink2);margin-bottom:8px">Add-ons</div>
        <div id="posAddonList"></div>
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" onclick="closePosVarModal()">Cancel</button>
      <button type="button" class="btn btn-gold" id="posVarConfirmBtn" onclick="confirmPosVariant()">Add to Bill · Rs. 0</button>
    </div>
  </div>
</div>

<div class="toasts" id="toasts"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  let allProducts = [];
  let bill = {};
  let selectedCat = '';
  let orderType = 'takeaway';

  function toast(msg, kind){
    const t = document.createElement('div');
    t.className = 'toast' + (kind === 'err' ? ' err' : '');
    t.textContent = msg;
    document.getElementById('toasts').appendChild(t);
    setTimeout(() => t.remove(), 3000);
  }

  function updateClock(){
    const d = new Date();
    document.getElementById('posClock').textContent = d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }
  updateClock(); setInterval(updateClock, 15000);

  document.addEventListener('keydown', e => {
    if (e.key === 'F2') { e.preventDefault(); document.getElementById('posSearch').focus(); }
  });

  function loadProducts(){
    const q = document.getElementById('posSearch').value.trim();
    $.get("{{ route('orders.pos.getProducts') }}", { category_id: selectedCat, search: q }, function(data){
      allProducts = data || [];
      renderGrid();
    });
  }

  function renderGrid(){
    const grid = document.getElementById('posGrid');
    const imgBase = "{{ asset('restaurant_images/product') }}";
    const fallbackImg = "{{ asset('website-assets/assets/home/images/karahi.webp') }}";
    if (!allProducts.length) {
      grid.innerHTML = '<p class="muted">No dishes match your filter.</p>';
      return;
    }
    grid.innerHTML = allProducts.map(p => {
      const src = p.image ? `${imgBase}/${p.image}` : fallbackImg;
      const hasVariants = Array.isArray(p.variants) && p.variants.length > 0;
      const hasOptions = Array.isArray(p.options) && p.options.length > 0;
      const hasAddons = Array.isArray(p.addons) && p.addons.length > 0;
      const badge = (hasVariants || hasOptions || hasAddons)
        ? `<span class="badge b-plain" style="margin-top:4px;font-size:11px">${hasVariants ? p.variants.length + ' sizes' : 'Options'}</span>`
        : '';
      return `
      <button type="button" class="pos-item" onclick="addToBill(${p.id})">
        <img src="${src}" alt="${p.name}" onerror="this.src='${fallbackImg}'" style="width:100%;height:96px;object-fit:cover;border-radius:10px;margin-bottom:8px;background:var(--cream2)">
        <div class="p-name">${p.name}</div>
        <div class="p-price">Rs. ${parseFloat(p.price).toLocaleString('en-US')}</div>
        ${badge}
      </button>`;
    }).join('');
  }

  let pendingPosProduct = null;

  window.closePosVarModal = function(){
    document.getElementById('posVarModalScrim').classList.remove('open');
    pendingPosProduct = null;
  };

  window.updatePosVarPrice = function(){
    if (!pendingPosProduct) return;
    const vEl = document.querySelector('input[name="pos_variant"]:checked');
    const base = vEl ? parseFloat(vEl.value) : parseFloat(pendingPosProduct.price);
    let addons = 0;
    document.querySelectorAll('.pos-addon-cb:checked').forEach(cb => { addons += parseFloat(cb.value) || 0; });
    document.getElementById('posVarConfirmBtn').textContent = 'Add to Bill · Rs. ' + (base + addons).toLocaleString('en-US');
  };

  window.confirmPosVariant = function(){
    if (!pendingPosProduct) return;
    const p = pendingPosProduct;
    const vEl = document.querySelector('input[name="pos_variant"]:checked');
    const oEl = document.querySelector('input[name="pos_option"]:checked');
    const base = vEl ? parseFloat(vEl.value) : parseFloat(p.price);
    const vName = vEl ? vEl.dataset.name : '';
    const oName = oEl ? oEl.value : '';

    let addonTotal = 0;
    const addonNames = [];
    const addonIds = [];
    document.querySelectorAll('.pos-addon-cb:checked').forEach(cb => {
      addonTotal += parseFloat(cb.value) || 0;
      addonNames.push(cb.dataset.name);
      addonIds.push(cb.dataset.id);
    });

    const parts = [];
    if (vName) parts.push(vName);
    if (oName) parts.push(oName);
    if (addonNames.length) parts.push('+ ' + addonNames.join(', '));

    const label = parts.length ? `${p.name} (${parts.join(' · ')})` : p.name;
    const billKey = `${p.id}_${vName}_${oName}_${addonIds.sort().join('_')}`;
    const unitPrice = base + addonTotal;

    if (!bill[billKey]) bill[billKey] = { key: billKey, product_id: p.id, name: label, price: unitPrice, qty: 0 };
    bill[billKey].qty++;
    renderBill();
    closePosVarModal();
  };

  window.addToBill = function(id){
    const p = allProducts.find(x => x.id === id);
    if (!p) return;
    const hasVariants = Array.isArray(p.variants) && p.variants.length > 0;
    const hasOptions = Array.isArray(p.options) && p.options.length > 0;
    const hasAddons = Array.isArray(p.addons) && p.addons.length > 0;

    if (!hasVariants && !hasOptions && !hasAddons) {
      const billKey = String(p.id);
      if (!bill[billKey]) bill[billKey] = { key: billKey, product_id: p.id, name: p.name, price: parseFloat(p.price), qty: 0 };
      bill[billKey].qty++;
      renderBill();
      return;
    }

    pendingPosProduct = p;
    document.getElementById('posVarTitle').textContent = p.name;

    const vGroup = document.getElementById('posVarGroup');
    const vList = document.getElementById('posVarList');
    if (hasVariants) {
      vGroup.style.display = '';
      vList.innerHTML = p.variants.map((v, i) => `
        <label style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:10px;margin-bottom:6px;cursor:pointer">
          <span><b>${v.name}</b> — Rs. ${parseFloat(v.price).toLocaleString('en-US')}</span>
          <input type="radio" name="pos_variant" value="${v.price}" data-name="${v.name}" ${i === 0 ? 'checked' : ''} onchange="updatePosVarPrice()" style="min-height:auto">
        </label>`).join('');
    } else {
      vGroup.style.display = 'none';
      vList.innerHTML = '';
    }

    const oGroup = document.getElementById('posOptGroup');
    const oList = document.getElementById('posOptList');
    if (hasOptions) {
      oGroup.style.display = '';
      oList.innerHTML = p.options.map((opt, i) => `
        <label style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:10px;margin-bottom:6px;cursor:pointer">
          <span>${opt}</span>
          <input type="radio" name="pos_option" value="${opt}" ${i === 0 ? 'checked' : ''} style="min-height:auto">
        </label>`).join('');
    } else {
      oGroup.style.display = 'none';
      oList.innerHTML = '';
    }

    const aGroup = document.getElementById('posAddonGroup');
    const aList = document.getElementById('posAddonList');
    if (hasAddons) {
      aGroup.style.display = '';
      aList.innerHTML = p.addons.map(ad => `
        <label style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:10px;margin-bottom:6px;cursor:pointer">
          <span>${ad.name} (+ Rs. ${parseFloat(ad.price).toLocaleString('en-US')})</span>
          <input type="checkbox" class="pos-addon-cb" value="${ad.price}" data-id="${ad.id}" data-name="${ad.name}" onchange="updatePosVarPrice()" style="min-height:auto">
        </label>`).join('');
    } else {
      aGroup.style.display = 'none';
      aList.innerHTML = '';
    }

    updatePosVarPrice();
    document.getElementById('posVarModalScrim').classList.add('open');
  };

  window.changeBillQty = function(billKey, d){
    if (!bill[billKey]) return;
    bill[billKey].qty += d;
    if (bill[billKey].qty <= 0) delete bill[billKey];
    renderBill();
  };

  function renderBill(){
    const keys = Object.keys(bill);
    let total = 0, count = 0;
    const host = document.getElementById('billItems');
    if (!keys.length) {
      host.innerHTML = '<p class="muted" style="text-align:center;padding:30px 10px">Tap any dish to add it to the bill.</p>';
    } else {
      host.innerHTML = keys.map(k => {
        const it = bill[k];
        total += it.price * it.qty;
        count += it.qty;
        return `
          <div class="bill-row">
            <div style="flex:1"><b>${it.name}</b><br><small class="muted">Rs. ${it.price.toLocaleString('en-US')}</small></div>
            <div class="qty">
              <button type="button" onclick="changeBillQty('${k}', -1)">&minus;</button>
              <span>${it.qty}</span>
              <button type="button" onclick="changeBillQty('${k}', 1)">+</button>
            </div>
            <b style="min-width:75px;text-align:right">Rs. ${(it.price * it.qty).toLocaleString('en-US')}</b>
          </div>`;
      }).join('');
    }
    document.getElementById('billCount').textContent = count + (count === 1 ? ' item' : ' items');
    document.getElementById('billTotal').textContent = 'Rs. ' + total.toLocaleString('en-US');
  }

  document.querySelectorAll('#posChips .chip').forEach(c => {
    c.addEventListener('click', function(){
      document.querySelectorAll('#posChips .chip').forEach(x => x.classList.remove('active'));
      this.classList.add('active');
      selectedCat = this.dataset.cat;
      document.getElementById('posCatSel').value = selectedCat;
      loadProducts();
    });
  });

  document.getElementById('posCatSel').addEventListener('change', function(){
    selectedCat = this.value;
    document.querySelectorAll('#posChips .chip').forEach(x => x.classList.toggle('active', x.dataset.cat === selectedCat));
    loadProducts();
  });

  document.getElementById('posSearch').addEventListener('input', loadProducts);

  document.querySelectorAll('#billType .pill').forEach(p => {
    p.addEventListener('click', function(){
      document.querySelectorAll('#billType .pill').forEach(x => x.classList.remove('active'));
      this.classList.add('active');
      orderType = this.dataset.type;
    });
  });

  document.getElementById('clearBillBtn').addEventListener('click', () => { bill = {}; renderBill(); });

  document.getElementById('payBtn').addEventListener('click', function(){
    const keys = Object.keys(bill);
    if (!keys.length) { toast('Add at least one dish first', 'err'); return; }
    let total = 0;
    const cart = keys.map(k => {
      const it = bill[k];
      total += it.price * it.qty;
      return { product_id: it.product_id, name: it.name, price: it.price, qty: it.qty };
    });

    const btn = this;
    btn.disabled = true; btn.textContent = 'Saving...';
    $.post("{{ route('orders.pos.store') }}", {
      _token: csrf,
      total_amount: total,
      order_type: orderType,
      payment_method: document.getElementById('billPay').value,
      order_source: document.getElementById('billSrc').value,
      cart: cart
    }, function(res){
      if (res.success || res.status === 'success') {
        toast('POS order saved!');
        bill = {}; renderBill();
      } else {
        toast(res.error || res.message || 'Could not save order', 'err');
      }
      btn.disabled = false; btn.textContent = 'Pay & Save';
    }).fail(function(){
      toast('Error saving POS order', 'err');
      btn.disabled = false; btn.textContent = 'Pay & Save';
    });
  });

  loadProducts();
})();
</script>
</body>
</html>
