@extends('layouts.admin_new')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', ($restaurant->name ?? 'The Stove Club') . ' · Karachi')

@section('content')
<div class="page-head">
  <div>
    <h2>Evening Service Overview</h2>
    <p>Live orders, revenue, branches and menu summary for {{ $restaurant->name ?? 'The Stove Club' }}.</p>
  </div>
  <div class="sp">
    <a href="{{ route('orders.pos.index') }}" class="btn btn-green">Open Counter POS</a>
    <a href="{{ route('order.home') }}" class="btn btn-gold">View Orders</a>
  </div>
</div>

{{-- KPIs --}}
<div class="grid g4" style="margin-bottom:20px">
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Today's sales</span></div>
    <div class="k-val">Rs. {{ number_format((float) $today_sale) }}</div>
    <div class="k-sub">Not collected yet: Rs. {{ number_format((float) $unpaid) }}</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">All sales so far</span></div>
    <div class="k-val">Rs. {{ number_format((float) $total_revenue) }}</div>
    <div class="k-sub">Average order Rs. {{ number_format((float) $avg_order_value) }}, cancelled Rs. {{ number_format((float) $cancelled_amount) }}</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Menu Catalog</span><span class="badge b-plain">{{ $total_categories }} Categories</span></div>
    <div class="k-val">{{ $total_products }}</div>
    <div class="k-sub"><a href="{{ route('Product.home') }}">Manage dishes &rarr;</a></div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Branches &amp; Areas</span><span class="badge b-plain">{{ $total_cities }} Cities</span></div>
    <div class="k-val">{{ $total_branches }} / {{ $total_areas }}</div>
    <div class="k-sub"><a href="{{ route('index.RestaurantArea') }}">Delivery fees &rarr;</a></div>
  </div>
</div>

{{-- 7-Day Sales & Breakdown --}}
<div class="grid g2" style="margin-bottom:20px">
  <div class="card pad">
    <h3 style="margin:0 0 6px">Last 7 Days Revenue</h3>
    <p class="muted" style="margin:0 0 16px">Delivered and served orders, each day from 6 AM to 6 AM</p>
    @php $maxSale = max(1, collect($salesData)->max() ?? 1); @endphp
    <div style="display:flex;align-items:flex-end;gap:12px;height:170px;padding-top:16px">
      @foreach($salesData as $idx => $val)
        @php $h = max(8, round(($val / $maxSale) * 130)); @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px">
          <small style="font-size:11px;color:var(--ink2)">{{ $val > 0 ? 'Rs.'.number_format($val) : '0' }}</small>
          <div style="width:100%;max-width:42px;height:{{ $h }}px;background:var(--gold);border-radius:8px 8px 4px 4px"></div>
          <span style="font-size:12px;font-weight:700;color:var(--ink2)">{{ $days[$idx] ?? '' }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <div class="card pad">
    <h3 style="margin:0 0 6px">Branch &amp; Area Performance</h3>
    <p class="muted" style="margin:0 0 14px">Orders by type: {{ $type_counts->map(fn ($n, $type) => ucfirst(str_replace('_', ' ', $type)).' '.$n)->implode(', ') ?: 'none yet' }}</p>
    <div class="kv">
      @forelse($branchSales as $bs)
        <div><span>{{ $bs->branch->name ?? 'Branch #'.$bs->branch_id }}</span><b>Rs. {{ number_format((float)$bs->total_revenue) }}</b></div>
      @empty
        <div><span>No sales yet</span><b>Rs. 0</b></div>
      @endforelse
      @foreach($areaSales->take(4) as $as)
        @if($as->area)
          <div><span>Area: {{ $as->area->name }}</span><b>Rs. {{ number_format((float)$as->total_revenue) }}</b></div>
        @endif
      @endforeach
    </div>
  </div>
</div>

{{-- Recent Orders --}}
<div class="card pad">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
    <h3 style="margin:0">Recent Orders</h3>
    <a href="{{ route('order.home') }}" class="btn btn-line btn-sm">All Orders</a>
  </div>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Order</th><th>Customer</th><th>Type</th><th>Payment</th><th>Total</th><th>Status</th><th>Time</th></tr>
      </thead>
      <tbody>
        @forelse($recent_orders as $ord)
          <tr>
            <td><strong>{{ $ord->unique_order_id ?? '#'.$ord->id }}</strong></td>
            <td>{{ $ord->delivery_name ?? 'Walk-in' }}<br><small class="muted">{{ $ord->delivery_phone ?? '' }}</small></td>
            <td><span class="badge b-plain">{{ ucfirst(str_replace('_',' ', $ord->order_type)) }}</span></td>
            <td>{{ strtoupper($ord->payment_method) }} ({{ ucfirst($ord->payment_status) }})</td>
            <td><strong>Rs. {{ number_format((float)$ord->total_amount) }}</strong></td>
            <td><span class="badge b-{{ strtolower($ord->order_status) }}">{{ ucfirst($ord->order_status) }}</span></td>
            <td class="muted">{{ $ord->created_at?->diffForHumans() }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="muted" style="text-align:center;padding:28px">No orders yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
