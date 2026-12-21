@extends('layouts.admin_new')

@section('title', 'Revenue & Reports')
@section('page-title', 'Revenue & Reports')
@section('page-subtitle', 'Sales, payment breakdown, branch & area filtering')

@section('content')
<div class="page-head">
  <div>
    <h2>Revenue &amp; Sales Report</h2>
    <p>Filter orders by branch, area, and date range, or export a PDF summary.</p>
  </div>
  <div class="sp">
    <a href="{{ route('revenue.pdf') }}" class="btn btn-line">Export PDF</a>
  </div>
</div>

{{-- Unified Filters --}}
<div class="card pad" style="margin-bottom:18px">
  <form method="GET" action="{{ route('revenue.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div class="field" style="margin:0;min-width:170px">
      <label>Branch</label>
      <select class="inp" name="branch_id">
        <option value="">All Branches</option>
        @foreach(($branches ?? collect()) as $b)
          <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="field" style="margin:0;min-width:170px">
      <label>Area</label>
      <select class="inp" name="area_id">
        <option value="">All Areas</option>
        @foreach(($allAreas ?? collect()) as $a)
          <option value="{{ $a->id }}" @selected(request('area_id') == $a->id)>{{ $a->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="field" style="margin:0">
      <label>From Date</label>
      <input class="inp" type="date" name="from_date" value="{{ request('from_date') }}">
    </div>
    <div class="field" style="margin:0">
      <label>To Date</label>
      <input class="inp" type="date" name="to_date" value="{{ request('to_date') }}">
    </div>
    <button type="submit" class="btn btn-gold">Apply Filter</button>
    @if(request()->hasAny(['branch_id','area_id','from_date','to_date']))
      <a href="{{ route('revenue.index') }}" class="btn btn-line">Reset</a>
    @endif
  </form>
</div>

{{-- KPIs --}}
<div class="grid g4" style="margin-bottom:20px">
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Today's Sale</span><span class="badge b-delivered">Today</span></div>
    <div class="k-val">Rs. {{ number_format((float)$stats['today_sale']) }}</div>
    <div class="k-sub">{{ $stats['order_count'] ?? 0 }} matching orders</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Delivered Revenue</span><span class="badge b-plain">Avg Rs. {{ number_format((float)($stats['aov'] ?? 0)) }}</span></div>
    <div class="k-val">Rs. {{ number_format((float)$stats['total_revenue']) }}</div>
    <div class="k-sub">Pending: {{ $stats['pending_count'] ?? 0 }}</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">COD / Cash</span></div>
    <div class="k-val">Rs. {{ number_format((float)$stats['cod_revenue']) }}</div>
    <div class="k-sub">Online: Rs. {{ number_format((float)$stats['online_revenue']) }}</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Cancelled Loss</span><span class="badge b-cancelled">{{ $stats['cancelled_count'] }}</span></div>
    <div class="k-val">Rs. {{ number_format((float)$stats['loss_amount']) }}</div>
    <div class="k-sub">Est. Net: Rs. {{ number_format((float)($stats['net_profit'] ?? 0)) }}</div>
  </div>
</div>

{{-- Orders Table --}}
<div class="card pad">
  <h3 style="margin-top:0">Orders Breakdown</h3>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Order</th><th>Customer</th><th>Branch / Area</th><th>Type</th><th>Payment</th><th>Status</th><th>Total</th><th>Date</th></tr>
      </thead>
      <tbody>
        @forelse(($orders ?? collect()) as $o)
          <tr>
            <td><strong>{{ $o->unique_order_id ?? '#'.$o->id }}</strong></td>
            <td>{{ $o->delivery_name ?? 'Walk-in' }}<br><small class="muted">{{ $o->delivery_phone ?? '' }}</small></td>
            <td>{{ $o->branch->name ?? 'Main' }}<br><small class="muted">{{ $o->area->name ?? '—' }}</small></td>
            <td>{{ ucfirst(str_replace('_', ' ', $o->order_type)) }}</td>
            <td>{{ strtoupper($o->payment_method) }}</td>
            <td><span class="badge b-{{ strtolower($o->order_status) }}">{{ ucfirst($o->order_status) }}</span></td>
            <td><strong>Rs. {{ number_format((float)$o->total_amount) }}</strong></td>
            <td class="muted">{{ $o->created_at?->timezone('Asia/Karachi')->format('d M Y, h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted" style="text-align:center;padding:28px">No matching orders found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
