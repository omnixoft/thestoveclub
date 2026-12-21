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
              <small class="muted">{{ $ord->created_at?->format('d M, h:i A') }}</small>
            </td>
            <td>
              {{ $ord->delivery_name ?? 'Walk-in' }}<br>
              <small class="muted">{{ $ord->delivery_phone ?? '' }} · {{ \Illuminate\Support\Str::limit($ord->delivery_address ?? '', 40) }}</small>
            </td>
            <td><span class="badge b-plain">{{ ucfirst($ord->order_source) }}</span></td>
            <td><strong>Rs. {{ number_format((float)$ord->total_amount) }}</strong><br><small class="muted">{{ strtoupper($ord->payment_method) }}</small></td>
            <td>
              <select class="inp" style="min-width:130px;padding:6px 10px" onchange="updateOrderStatus({{ $ord->id }}, this.value)">
                @foreach(['pending','accepted','preparing','ready','dispatched','delivered','served','cancelled'] as $st)
                  <option value="{{ $st }}" @selected($ord->order_status === $st)>{{ ucfirst($st) }}</option>
                @endforeach
              </select>
            </td>
            @if($key === 'delivery')
              <td>
                <select class="inp" style="min-width:130px;padding:6px 10px" onchange="assignOrderRider({{ $ord->id }}, this.value)">
                  <option value="">Assign Rider</option>
                  @foreach($riders as $r)
                    <option value="{{ $r->id }}" @selected($ord->rider_id == $r->id)>{{ $r->name }}</option>
                  @endforeach
                </select>
              </td>
            @endif
            <td>
              <button type="button" class="act-btn" title="Order Details" aria-label="Order Details" onclick="viewOrderDetails({{ $ord->id }})">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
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
<div class="modal wide" data-modal="orderDetailModal" hidden>
  <div class="modal-h"><h3 id="odTitle">Order Details</h3><button type="button" class="x" data-close>&times;</button></div>
  <div class="modal-b" id="odBody">Loading...</div>
  <div class="modal-f">
    <button type="button" class="btn btn-line" data-close>Close</button>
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

  window.updateOrderStatus = function(id, status){
    $.post("{{ url('orders/update-status') }}/" + id, { _token: csrf, status: status }, function(res){
      toast('Order status updated to ' + status);
    }).fail(function(){ toast('Failed to update status', 'err'); });
  };

  window.assignOrderRider = function(orderId, riderId){
    if (!riderId) return;
    $.post("{{ url('assign-rider') }}", { _token: csrf, order_id: orderId, rider_id: riderId }, function(){
      toast('Rider assigned');
    }).fail(function(){ toast('Failed to assign rider', 'err'); });
  };

  window.viewOrderDetails = function(id){
    document.getElementById('odTitle').textContent = 'Order #' + id;
    document.getElementById('odBody').innerHTML = '<p class="muted">Loading...</p>';
    openAdminModal('orderDetailModal');
    $.get("{{ url('orders') }}/" + id + "/details", function(res){
      if (!res.success || !res.order_data) {
        document.getElementById('odBody').innerHTML = '<p class="muted">Could not load order details.</p>';
        return;
      }
      const d = res.order_data;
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
            if (v && v.name) extras.push('Size: ' + v.name);
          } catch(e) { if (String(it.variant).trim()) extras.push('Size: ' + it.variant); }
        }
        if (it.option) extras.push('Option: ' + it.option);
        if (it.addons) {
          try {
            const ads = typeof it.addons === 'string' ? JSON.parse(it.addons) : it.addons;
            if (Array.isArray(ads) && ads.length) {
              extras.push('Add-ons: ' + ads.map(a => a.name).join(', '));
            }
          } catch(e) {}
        }
        if (it.instructions) {
          extras.push('<span style="color:#9A7B14;font-weight:700">Instructions: ' + $('<div>').text(it.instructions).html() + '</span>');
        }

        const metaHtml = extras.length ? `<div style="font-size:12px;color:var(--ink2);margin-top:3px">${extras.join(' · ')}</div>` : '';
        return `
          <tr>
            <td><strong>${$('<div>').text(itemName).html()}</strong>${metaHtml}</td>
            <td>${qty}</td>
            <td>Rs. ${unitPrice.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})}</td>
            <td><strong>Rs. ${lineTotal.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})}</strong></td>
          </tr>`;
      }).join('');

      document.getElementById('odBody').innerHTML = `
        <div class="kv" style="margin-bottom:14px">
          <div><span>Customer</span><b>${d.delivery_name || 'Walk-in'}</b></div>
          <div><span>Phone</span><b>${d.delivery_phone || '—'}</b></div>
          <div><span>Address</span><b>${d.delivery_address || '—'}</b></div>
          <div><span>Branch</span><b>${d.branch_name || 'Main'}</b></div>
          <div><span>Area</span><b>${d.area_name || 'N/A'}</b></div>
          <div><span>Order Type / Payment</span><b>${(d.order_type || '').toUpperCase()} · ${d.payment_method || ''}</b></div>
          <div><span>Subtotal</span><b>Rs. ${d.subtotal}</b></div>
          <div><span>Delivery Fee</span><b>Rs. ${d.delivery_fee}</b></div>
          <div><span>Total</span><b>Rs. ${d.total_amount}</b></div>
        </div>
        ${d.order_note ? `<div class="card pad" style="margin-bottom:12px;background:var(--cream);font-size:13px"><strong>Order Note:</strong> ${$('<div>').text(d.order_note).html()}</div>` : ''}
        <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Item &amp; Customizations</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody>${itemsHtml || '<tr><td colspan="4" class="muted" style="text-align:center">No items recorded</td></tr>'}</tbody></table></div>
      `;
    });
  };
})();
</script>
@endpush
