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
    @hasanyrole('super-admin|Restaurant|branch')
      <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm" style="color:#DCE7DE">&larr; Back to Admin</a>
    @else
      <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button class="btn btn-ghost btn-sm" style="color:#DCE7DE">Log out</button></form>
    @endhasanyrole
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
        @if($branches->isNotEmpty())
          <label for="billBranch">Branch</label>
          <select id="billBranch">
            @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
          </select>
        @endif
        <label>Order Type</label>
        <div class="pills" id="billType">
          <button class="pill active" type="button" data-type="takeaway">Takeaway</button>
          <button class="pill" type="button" data-type="delivery">Delivery</button>
          <button class="pill" type="button" data-type="dine_in">Dine-in</button>
          <button class="pill" type="button" data-type="pickup">Pickup</button>
        </div>
        <div id="billCustomer">
          <label for="custName">Customer <span class="only-delivery" hidden>(needed for delivery)</span></label>
          <div class="bill-pair" style="margin-bottom:8px">
            <input class="inp" id="custName" maxlength="120" placeholder="Name">
            <input class="inp" id="custPhone" type="tel" maxlength="30" placeholder="Phone" aria-label="Phone">
          </div>
          <div class="only-delivery" hidden>
            <input class="inp" id="custAddress" maxlength="500" placeholder="Address" aria-label="Address" style="margin-bottom:8px">
            <select id="custArea" aria-label="Delivery area">
              <option value="" data-fee="0">Choose area</option>
              @foreach($areas as $a)
                <option value="{{ $a->area_id }}" data-fee="{{ $a->delivery_fee }}">{{ $a->area?->name }} (Rs. {{ number_format((float) $a->delivery_fee) }})</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="bill-pair"><div>
        <label for="billPay">Payment Method</label>
        <select id="billPay">
          <option value="Cash">Cash</option>
          <option value="card">Card</option>
          <option value="cod" class="only-delivery" hidden>Cash on delivery</option>
          <option value="online">Online</option>
        </select>
        </div><div>
        <label for="billSrc">Source</label>
        <select id="billSrc">
          <option value="offline">Offline</option>
          <option value="website">Website</option>
          <option value="whatsapp">WhatsApp</option>
          <option value="instagram">Instagram</option>
        </select>
        </div></div>
        <div class="bill-total"><span>TOTAL</span><span class="t" id="billTotal">Rs. 0</span></div>
        <div class="bill-btns">
          <button class="btn btn-line" type="button" id="clearBillBtn">Clear</button>
          <button class="btn btn-gold" type="button" id="payBtn" style="min-height:48px">Pay &amp; Save</button>
        </div>
        <label class="check" style="margin-top:10px;text-transform:none;letter-spacing:0;font-size:13px"><input type="checkbox" id="autoPrint" checked> Print the bill after saving</label>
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

{{-- Phones and tablets: the bill is under the dishes, so keep its total in sight. --}}
<button type="button" class="bill-bar" id="billBar" hidden onclick="document.querySelector('.pos-right').scrollIntoView({ behavior: 'smooth' })"><span id="barCount"></span><b>View bill</b><b id="barTotal"></b></button>
<div class="toasts" id="toasts"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  let allProducts = [];
  let bill = {};
  let selectedCat = '';
  let orderType = 'takeaway';

  window.esc = function(text){
    const box = document.createElement('div');
    box.textContent = text ?? '';
    return box.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  };
  const branchEl = document.getElementById('billBranch');
  const areaFee = () => orderType === 'delivery' ? Number(document.getElementById('custArea').selectedOptions[0].dataset.fee) : 0;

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
    $.get("{{ route('orders.pos.getProducts') }}", { category_id: selectedCat, search: q, branch_id: branchEl?.value }, function(data){
      allProducts = data || [];
      renderGrid();
    });
  }

  const hasSizes = p => Array.isArray(p.variants) && p.variants.length > 0;
  const lowestPrice = p => hasSizes(p) ? Math.min(...p.variants.map(v => parseFloat(v.price))) : parseFloat(p.price);

  function renderGrid(){
    const grid = document.getElementById('posGrid');
    const imgBase = "{{ asset('restaurant_images/product') }}";
    const fallbackImg = "{{ asset('website-assets/assets/home/images/karahi.webp') }}";
    if (!allProducts.length) {
      grid.innerHTML = '<p class="muted">No dishes match your filter.</p>';
      return;
    }
    grid.innerHTML = allProducts.map(p => {
      const from = hasSizes(p) ? 'From ' : '';
      const src = p.image ? `${imgBase}/${p.image}` : fallbackImg;
      const hasVariants = Array.isArray(p.variants) && p.variants.length > 0;
      const hasOptions = Array.isArray(p.options) && p.options.length > 0;
      const hasAddons = Array.isArray(p.addons) && p.addons.length > 0;
      const badge = (hasVariants || hasOptions || hasAddons)
        ? `<span class="badge b-plain" style="margin-top:4px;font-size:11px">${hasVariants ? p.variants.length + ' sizes' : 'Options'}</span>`
        : '';
      return `
      <button type="button" class="pos-item" onclick="addToBill(${p.id})">
        <img src="${src}" alt="" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}'">
        <div class="p-name">${esc(p.name)}</div>
        <div class="p-price">${from}Rs. ${lowestPrice(p).toLocaleString('en-US')}</div>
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

    if (!bill[billKey]) bill[billKey] = { key: billKey, product_id: p.id, name: label, price: unitPrice, qty: 0, variant: vName || null, option: oName || null, addons: addonIds };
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
          <span><b>${esc(v.name)}</b> — Rs. ${parseFloat(v.price).toLocaleString('en-US')}</span>
          <input type="radio" name="pos_variant" value="${v.price}" data-name="${esc(v.name)}" ${i === 0 ? 'checked' : ''} onchange="updatePosVarPrice()" style="min-height:auto">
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
          <span>${esc(opt)}</span>
          <input type="radio" name="pos_option" value="${esc(opt)}" ${i === 0 ? 'checked' : ''} style="min-height:auto">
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
          <span>${esc(ad.name)} (+ Rs. ${parseFloat(ad.price).toLocaleString('en-US')})</span>
          <input type="checkbox" class="pos-addon-cb" value="${ad.price}" data-id="${ad.id}" data-name="${esc(ad.name)}" onchange="updatePosVarPrice()" style="min-height:auto">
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

  document.getElementById('billItems').addEventListener('click', e => {
    const b = e.target.closest('[data-key]');
    if (b) changeBillQty(b.dataset.key, Number(b.dataset.step));
  });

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
        const key = esc(k);
        return `
          <div class="bill-row">
            <div style="flex:1"><b>${esc(it.name)}</b><br><small class="muted">Rs. ${it.price.toLocaleString('en-US')}</small></div>
            <div class="qty">
              <button type="button" data-key="${key}" data-step="-1" aria-label="One less">&minus;</button>
              <span>${it.qty}</span>
              <button type="button" data-key="${key}" data-step="1" aria-label="One more">+</button>
            </div>
            <b style="min-width:75px;text-align:right">Rs. ${(it.price * it.qty).toLocaleString('en-US')}</b>
          </div>`;
      }).join('');
    }
    if (keys.length) total += areaFee();
    document.getElementById('billCount').textContent = count + (count === 1 ? ' item' : ' items');
    document.getElementById('billTotal').textContent = 'Rs. ' + total.toLocaleString('en-US');
    document.getElementById('billBar').hidden = !count;
    document.getElementById('barCount').textContent = count + (count === 1 ? ' item' : ' items');
    document.getElementById('barTotal').textContent = 'Rs. ' + total.toLocaleString('en-US');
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
      document.querySelectorAll('.only-delivery').forEach(x => { x.hidden = orderType !== 'delivery'; });
      const pay = document.getElementById('billPay');
      if (orderType === 'delivery') pay.value = 'cod';
      else if (pay.value === 'cod') pay.value = 'Cash';
      renderBill();
    });
  });

  document.getElementById('custArea').addEventListener('change', renderBill);
  branchEl?.addEventListener('change', () => { bill = {}; renderBill(); loadProducts(); });

  document.getElementById('clearBillBtn').addEventListener('click', () => { bill = {}; renderBill(); });

  document.getElementById('payBtn').addEventListener('click', function(){
    const keys = Object.keys(bill);
    if (!keys.length) { toast('Add at least one dish first', 'err'); return; }
    const cart = keys.map(k => {
      const { product_id, qty, variant, option, addons } = bill[k];
      return { product_id, qty, variant, option, addons };
    });
    const value = id => document.getElementById(id).value.trim();

    const btn = this;
    btn.disabled = true; btn.textContent = 'Saving...';
    $.ajax({
      url: "{{ route('orders.pos.store') }}", method: 'POST', contentType: 'application/json',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      data: JSON.stringify({
        cart, order_type: orderType, branch_id: branchEl?.value,
        payment_method: value('billPay'), order_source: value('billSrc'),
        customer_name: value('custName'), customer_phone: value('custPhone'),
        ...(orderType === 'delivery' ? { customer_address: value('custAddress'), area_id: value('custArea') } : {})
      })
    }).done(function(res){
      toast('Saved. Order ' + res.order_data.order_id);
      if (document.getElementById('autoPrint').checked) printOrderReceipt(res.order_data);
      bill = {};
      ['custName', 'custPhone', 'custAddress', 'custArea'].forEach(id => { document.getElementById(id).value = ''; });
      renderBill();
    }).fail(function(xhr){
      toast(xhr.responseJSON?.message || 'Could not save the order. Please try again.', 'err');
    }).always(function(){
      btn.disabled = false; btn.textContent = 'Pay & Save';
    });
  });

  loadProducts();
})();
</script>
@include('layouts.partials.order_receipt')
</body>
</html>
