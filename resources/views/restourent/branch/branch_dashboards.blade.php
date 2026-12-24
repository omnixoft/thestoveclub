@extends('layouts.admin_new')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', $branch->name)

@section('content')
<div class="page-head">
  <div><h2>{{ $branch->name }}</h2><p>Sales and orders of your branch. A day runs from 6 AM to 6 AM.</p></div>
  <div class="sp">
    <a href="{{ route('orders.pos.index') }}" class="btn btn-green">Open counter</a>
    <a href="{{ route('order.home') }}" class="btn btn-gold">View orders</a>
  </div>
</div>

<div class="grid g4" style="margin-bottom:20px">
  <div class="card kpi">
    <span class="k-lbl">Today's sales</span>
    <div class="k-val">Rs. {{ number_format((float) $today_sale) }}</div>
    <div class="k-sub">Not collected yet: Rs. {{ number_format((float) $unpaid) }}</div>
  </div>
  <div class="card kpi">
    <span class="k-lbl">Open orders</span>
    <div class="k-val">{{ $open_orders }}</div>
    <div class="k-sub">{{ $pending_orders }} waiting to be accepted</div>
  </div>
  <div class="card kpi">
    <span class="k-lbl">Staff at work</span>
    <div class="k-val">{{ $on_duty }}</div>
    <div class="k-sub"><a href="{{ route('index.Staff') }}">{{ $total_staff }} staff accounts</a></div>
  </div>
  <div class="card kpi">
    <span class="k-lbl">Dishes</span>
    <div class="k-val">{{ $total_products }}</div>
    <div class="k-sub"><a href="{{ route('Product.home') }}">Manage dishes</a></div>
  </div>
</div>

<div class="grid g2" style="margin-bottom:20px">
  <div class="card pad">
    <h3>Last 7 days</h3>
    @php $highest = max(1, max($sales)); @endphp
    <div style="display:flex;align-items:flex-end;gap:10px;height:180px">
      @foreach($sales as $day => $amount)
        <div style="flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;gap:6px">
          <small style="font-size:11px">{{ number_format((float) $amount) }}</small>
          <div style="width:100%;max-width:42px;height:{{ max(6, round($amount / $highest * 125)) }}px;background:var(--gold);border-radius:8px 8px 4px 4px"></div>
          <b style="font-size:12px;color:var(--ink2)">{{ $day }}</b>
        </div>
      @endforeach
    </div>
  </div>
  <div class="card pad">
    <h3>Delivery areas</h3>
    <div class="kv">
      @forelse($delivery_areas as $area)
        <div><span>{{ $area->area?->name }}</span><b>Rs. {{ number_format((float) $area->delivery_fee) }}</b></div>
      @empty
        <p class="muted">No delivery areas yet.</p>
      @endforelse
    </div>
  </div>
</div>

<div class="card pad">
  <h3>Recent orders</h3>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th><th>Time</th></tr></thead>
      <tbody>
        @forelse($recent_orders as $order)
          <tr>
            <td><strong>{{ $order->unique_order_id ?? '#'.$order->id }}</strong></td>
            <td>{{ $order->delivery_name ?? 'Walk-in' }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</td>
            <td>Rs. {{ number_format((float) $order->total_amount) }}</td>
            <td><span class="badge b-{{ $order->order_status }}">{{ ucfirst($order->order_status) }}</span></td>
            <td class="muted">{{ $order->formattedOrderDate() }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="muted">No orders yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
