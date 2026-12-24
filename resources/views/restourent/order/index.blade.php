@extends('layouts.admin_new')

@section('title', 'Orders')
@section('page-title', 'Orders')
@section('page-subtitle', 'Manage delivery, takeaway, dine-in & completed orders')

@section('content')
<div class="page-head">
  <div>
    <h2>Order Board</h2>
    <p>Update order statuses, assign riders, or inspect order details.</p>
  </div>
  <div class="sp">
    @if(($branches ?? collect())->isNotEmpty())
      <form method="GET" action="{{ route('order.home') }}" style="display:flex;gap:8px;align-items:center">
        <select name="branch_id" class="inp" style="min-width:200px" onchange="this.form.submit()">
          <option value="">All Branches</option>
          @foreach($branches as $b)
            <option value="{{ $b->id }}" @selected($selectedBranch == $b->id)>{{ $b->name }}</option>
          @endforeach
        </select>
      </form>
    @endif
    <a href="{{ route('orders.pos.index') }}" class="btn btn-gold">+ New POS Order</a>
  </div>
</div>

@php
  $tabs = [
    'delivery'  => ['label' => 'Delivery', 'list' => $deliveryOrders],
    'takeaway'  => ['label' => 'Takeaway / Pickup', 'list' => $takeawayOrders],
    'dine_in'   => ['label' => 'Dine-In', 'list' => $dineInOrders],
    'completed' => ['label' => 'Completed', 'list' => $completedOrders],
    'cancelled' => ['label' => 'Cancelled', 'list' => $cancelledOrders],
  ];
@endphp

<div class="tabs" id="orderTabs">
  @foreach($tabs as $key => $tab)
    <button type="button" class="tab {{ $loop->first ? 'active' : '' }}" data-tab="{{ $key }}">
      {{ $tab['label'] }} <span class="badge b-plain" style="margin-left:6px">{{ $tab['list']->count() }}</span>
    </button>
  @endforeach
</div>

@foreach($tabs as $key => $tab)
<div class="card pad tab-pane" id="tab-{{ $key }}" style="{{ $loop->first ? '' : 'display:none' }}">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Source</th>
          <th>Total</th>
          <th>Status</th>
          @if($key === 'delivery')<th>Rider</th>@endif
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tab['list'] as $ord)
          <tr>
            <td>
              <strong>{{ $ord->unique_order_id ?? '#'.$ord->id }}</strong><br>
              <small class="muted">{{ $ord->created_at?->timezone('Asia/Karachi')->format('d M, h:i A') }}</small>
            </td>
            <td>
              {{ $ord->delivery_name ?? 'Walk-in' }}<br>
              <small class="muted">{{ $ord->delivery_phone ?? '' }} · {{ \Illuminate\Support\Str::limit($ord->delivery_address ?? '', 40) }}</small>
            </td>
            <td><span class="badge b-plain">{{ ucfirst($ord->order_source) }}</span></td>
            <td class="nowrap"><strong>Rs. {{ number_format((float)$ord->total_amount) }}</strong><br><small class="muted">{{ \App\Models\Order::METHOD_LABELS[$ord->payment_method] }}, {{ $ord->payment_status }}</small></td>
            <td>
              @php $next = $nextStatuses($ord); @endphp
              @if($next)
                <select class="inp" style="min-width:130px;padding:6px 10px" aria-label="Order status" onchange="updateOrderStatus({{ $ord->id }}, this)">
                  <option value="">{{ ucfirst($ord->order_status) }}</option>
                  @foreach($next as $st)
                    <option value="{{ $st }}">Change to {{ $st }}</option>
                  @endforeach
                </select>
              @else
                <span class="badge b-{{ $ord->order_status }}">{{ ucfirst($ord->order_status) }}</span>
              @endif
            </td>
            @if($key === 'delivery')
              <td>
                <select class="inp" style="min-width:130px;padding:6px 10px" aria-label="Rider" onchange="assignOrderRider({{ $ord->id }}, this)">
                  <option value="">Assign Rider</option>
                  @foreach($riders->filter(fn ($r) => ! $r->branch_id || $r->branch_id === $ord->branch_id) as $r)
                    <option value="{{ $r->id }}" @selected($ord->rider_id == $r->id)>{{ $r->name }}</option>
                  @endforeach
                </select>
              </td>
            @endif
            <td>
              <button type="button" class="act-btn" title="Order Details" aria-label="Order Details" onclick="viewOrderDetails({{ $ord->id }})">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
              @if($ord->payment_status === 'unpaid' && ! in_array($ord->order_status, ['pending', 'cancelled'], true))
                <button type="button" class="btn btn-line btn-sm" onclick="collectOrderPayment({{ $ord->id }})">Collect</button>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="{{ $key === 'delivery' ? 7 : 6 }}" class="muted" style="text-align:center;padding:28px">No {{ strtolower($tab['label']) }} orders.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endforeach
@endsection

@push('modals')
<div class="modal" data-modal="collectModal" hidden>
  <div class="modal-h"><h3>Collect payment</h3><button type="button" class="x" data-close>&times;</button></div>
  <div class="modal-b row-actions">
    @foreach(['cash' => 'Cash', 'card' => 'Card', 'online' => 'Online transfer'] as $method => $label)
      <button type="button" class="btn btn-gold" data-method="{{ $method }}">{{ $label }}</button>
    @endforeach
  </div>
</div>
<div class="modal wide" data-modal="orderDetailModal" hidden>
  <div class="modal-h"><h3 id="odTitle">Order Details</h3><button type="button" class="x" data-close>&times;</button></div>
  <div class="modal-b" id="odBody">Loading...</div>
  <div class="modal-f">
    @if($canManage)<button type="button" class="btn btn-line" id="odRefund" style="color:var(--red)">Refund</button>@endif
    <button type="button" class="btn btn-line" data-close>Close</button>
    <button type="button" class="btn btn-gold" id="odPrint">Print bill</button>
  </div>
</div>
@endpush

@push('scripts')
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  document.querySelectorAll('#orderTabs .tab').forEach(btn => {
    btn.addEventListener('click', function(){
      document.querySelectorAll('#orderTabs .tab').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      document.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
      document.getElementById('tab-' + this.dataset.tab).style.display = '';
    });
  });

  // Reopen the tab that was in use before the page reloaded.
  const openTab = document.querySelector(`#orderTabs .tab[data-tab="${sessionStorage.getItem('orderTab')}"]`);
  if (openTab) openTab.click();
  document.getElementById('orderTabs').addEventListener('click', e => {
    const tab = e.target.closest('.tab');
    if (tab) sessionStorage.setItem('orderTab', tab.dataset.tab);
  });
  const modalOpen = () => document.getElementById('modalScrim').classList.contains('open');
  document.addEventListener('new-order', () => { if (!modalOpen()) setTimeout(() => location.reload(), 2500); });

  const send = (url, data) => $.post(url, { _token: csrf, ...data }).done(() => location.reload()).fail(showFailure);

  window.updateOrderStatus = function(id, select){
    const status = select.value;
    if (!status) return;
    if (status === 'cancelled' && !confirm('Cancel this order? A paid order is refunded in full.')) { select.value = ''; return; }
    send("{{ url('orders/update-status') }}/" + id, { status }).fail(() => { select.value = ''; });
  };

  window.assignOrderRider = function(orderId, select){
    if (!select.value) return;
    send("{{ url('assign-rider') }}", { order_id: orderId, rider_id: select.value }).fail(() => { select.value = ''; });
  };

  let collecting = null;
  window.collectOrderPayment = function(id){ collecting = id; openAdminModal('collectModal'); };
  document.querySelectorAll('[data-modal="collectModal"] [data-method]').forEach(b => b.addEventListener('click', () => {
    send("{{ url('orders') }}/" + collecting + "/collect-payment", { method: b.dataset.method });
  }));

  let shown = null;
  document.getElementById('odPrint').addEventListener('click', () => shown && printOrderReceipt(shown));
  document.getElementById('odRefund')?.addEventListener('click', () => {
    const reason = shown && prompt('Refund Rs. ' + shown.total_amount + '. Why?');
    if (reason) send("{{ url('orders') }}/" + shown.id + "/refund", { reason });
  });

  window.viewOrderDetails = function(id){
    document.getElementById('odTitle').textContent = 'Order #' + id;
    document.getElementById('odBody').innerHTML = '<p class="muted">Loading...</p>';
    shown = null;
    openAdminModal('orderDetailModal');
    $.get("{{ url('orders') }}/" + id + "/details", function(res){
      if (!res.success || !res.order_data) {
        document.getElementById('odBody').innerHTML = '<p class="muted">Could not load order details.</p>';
        return;
      }
      const d = shown = res.order_data;
      const refund = document.getElementById('odRefund');
      if (refund) refund.hidden = d.payment_status !== 'paid';
      document.getElementById('odTitle').textContent = 'Order ' + (d.order_id || '#' + id);

      let itemsHtml = (d.items || []).map(it => {
        const itemName = it.item_name_snapshot || it.name || 'Item';
        const qty = parseInt(it.quantity ?? it.qty ?? 1, 10);
        const unitPrice = parseFloat(it.price_snapshot ?? it.price ?? 0);
        const lineTotal = parseFloat(it.total_price ?? it.total ?? (unitPrice * qty));

        let extras = [];
        if (it.variant) {
          try {
            const v = typeof it.variant === 'string' ? JSON.parse(it.variant) : it.variant;
            if (v && v.name) extras.push('Size: ' + esc(v.name));
          } catch(e) { if (String(it.variant).trim()) extras.push('Size: ' + esc(it.variant)); }
        }
        if (it.option) extras.push('Option: ' + esc(it.option));
        if (it.addons) {
          try {
            const ads = typeof it.addons === 'string' ? JSON.parse(it.addons) : it.addons;
            if (Array.isArray(ads) && ads.length) {
              extras.push('Add-ons: ' + esc(ads.map(a => a.name).join(', ')));
            }
          } catch(e) {}
        }
        if (it.instructions) {
          extras.push('<span style="color:#9A7B14;font-weight:700">Instructions: ' + esc(it.instructions) + '</span>');
        }

        const metaHtml = extras.length ? `<div style="font-size:12px;color:var(--ink2);margin-top:3px">${extras.join(' · ')}</div>` : '';
        return `
          <tr>
            <td><strong>${esc(itemName)}</strong>${metaHtml}</td>
            <td>${qty}</td>
            <td>Rs. ${unitPrice.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})}</td>
            <td><strong>Rs. ${lineTotal.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})}</strong></td>
          </tr>`;
      }).join('');

      document.getElementById('odBody').innerHTML = `
        <div class="kv" style="margin-bottom:14px">
          <div><span>Customer</span><b>${esc(d.delivery_name || 'Walk-in')}</b></div>
          <div><span>Phone</span><b>${esc(d.delivery_phone || '—')}</b></div>
          <div><span>Address</span><b>${esc(d.delivery_address || '—')}</b></div>
          <div><span>Branch</span><b>${esc(d.branch_name || 'Main')}</b></div>
          <div><span>Area</span><b>${esc(d.area_name || 'N/A')}</b></div>
          <div><span>Order Type / Payment</span><b>${esc(d.order_type.replace('_', ' ').toUpperCase())}, ${esc(d.payment_method)} (${esc(d.payment_status)})</b></div>
          <div><span>Subtotal</span><b>Rs. ${d.subtotal}</b></div>
          <div><span>Delivery Fee</span><b>Rs. ${d.delivery_fee}</b></div>
          <div><span>Total</span><b>Rs. ${d.total_amount}</b></div>
        </div>
        ${d.order_note ? `<div class="card pad" style="margin-bottom:12px;background:var(--cream);font-size:13px"><strong>Order Note:</strong> ${esc(d.order_note)}</div>` : ''}
        <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Item &amp; Customizations</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>${itemsHtml || '<tr><td colspan="4" class="muted" style="text-align:center">No items recorded</td></tr>'}</tbody></table></div>
      `;
    });
  };
})();
</script>
@endpush
