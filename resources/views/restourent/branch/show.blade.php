@extends('layouts.admin_new')

@section('title', $branch->name)
@section('page-title', $branch->name)
@section('page-subtitle', 'Branch performance & recent orders')

@section('content')
<div class="page-head">
  <div><h2>{{ $branch->name }}</h2><p>{{ $branch->location ?? $branch->Location ?? 'Karachi' }}</p></div>
  <div class="sp"><a href="{{ route('index.Branch') }}" class="btn btn-line">&larr; All Branches</a></div>
</div>

<div class="grid g4" style="margin-bottom:20px">
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Total Revenue</span></div><div class="k-val">Rs. {{ number_format((float)$stats['total_revenue']) }}</div></div>
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Delivery Sales</span></div><div class="k-val">Rs. {{ number_format((float)$stats['delivery_sales']) }}</div></div>
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Takeaway and pickup</span></div><div class="k-val">Rs. {{ number_format((float)$stats['takeaway_sales']) }}</div><div class="k-sub">Dine-in: Rs. {{ number_format((float)$stats['dine_in_sales']) }}</div></div>
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Total Orders</span></div><div class="k-val">{{ $stats['total_orders'] }}</div><div class="k-sub">{{ $stats['cancelled_orders'] }} cancelled</div></div>
</div>

<div class="card pad">
  <h3 style="margin-top:0">Recent Branch Orders</h3>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        @forelse($recent_orders as $o)
          <tr>
            <td><strong>{{ $o->unique_order_id ?? '#'.$o->id }}</strong></td>
            <td>{{ $o->delivery_name ?? 'Walk-in' }}</td>
            <td>{{ ucfirst(str_replace('_',' ', $o->order_type)) }}</td>
            <td>Rs. {{ number_format((float)$o->total_amount) }}</td>
            <td><span class="badge b-{{ strtolower($o->order_status) }}">{{ ucfirst($o->order_status) }}</span></td>
            <td class="muted">{{ $o->formattedOrderDate() }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="muted" style="text-align:center;padding:28px">No orders yet for this branch.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
<div style="margin-top:16px">{{ $recent_orders->links() }}</div>
@endsection
