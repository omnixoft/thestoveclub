@extends('layouts.admin_new')

@section('title', 'Revenue & Reports')
@section('page-title', 'Revenue & Reports')
@section('page-subtitle', 'Sales, payment breakdown, branch & area filtering')

@section('content')
<div class="page-head">
  <div>
    <h2>Revenue &amp; Sales Report</h2>
    <p>Filter orders by branch, area, and date range, or export a PDF summary. A day runs from 6 AM to 6 AM, so orders after midnight belong to the evening before.</p>
  </div>
  <div class="sp">
    <a href="{{ route('revenue.pdf', request()->only(['branch_id', 'area_id', 'from_date', 'to_date'])) }}" class="btn btn-line">Export PDF</a>
  </div>
</div>

{{-- Unified Filters --}}
<div class="card pad" style="margin-bottom:18px">
  <form method="GET" action="{{ route('revenue.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    @if($branches->isNotEmpty())
    <div class="field" style="margin:0;min-width:170px">
      <label>Branch</label>
      <select class="inp" name="branch_id">
        <option value="">All Branches</option>
        @foreach(($branches ?? collect()) as $b)
          <option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>
        @endforeach
      </select>
    </div>
    @endif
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
      <input class="inp" type="date" name="from_date" value="{{ $dates[0] }}">
    </div>
    <div class="field" style="margin:0">
      <label>To Date</label>
      <input class="inp" type="date" name="to_date" value="{{ $dates[1] }}">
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
    <div class="k-top"><span class="k-lbl">Today's sales</span></div>
    <div class="k-val">Rs. {{ number_format((float) $stats['today_sale']) }}</div>
    <div class="k-sub">Since 6 AM</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Sales in these dates</span></div>
    <div class="k-val">Rs. {{ number_format((float) $stats['total_revenue']) }}</div>
    <div class="k-sub">{{ $stats['sales_count'] }} delivered or served, average Rs. {{ number_format((float) $stats['aov']) }}</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Not collected yet</span></div>
    <div class="k-val">Rs. {{ number_format((float) $stats['unpaid_amount']) }}</div>
    <div class="k-sub">Food given, bill still unpaid</div>
  </div>
  <div class="card kpi">
    <div class="k-top"><span class="k-lbl">Cancelled</span><span class="badge b-cancelled">{{ $stats['cancelled_count'] }}</span></div>
    <div class="k-val">Rs. {{ number_format((float) $stats['cancelled_amount']) }}</div>
    <div class="k-sub">Refunded: Rs. {{ number_format((float) $stats['refunded_amount']) }}</div>
  </div>
</div>

<div class="card pad" style="margin-bottom:20px">
  <h3>How customers paid</h3>
  <div class="kv">
    @foreach($stats['by_method'] as $method => $amount)
      <div><span>{{ $method }}</span><b>Rs. {{ number_format((float) $amount) }}</b></div>
    @endforeach
    <div><span>Not paid yet</span><b>Rs. {{ number_format((float) $stats['unpaid_amount']) }}</b></div>
    <div><span>Total sales</span><b>Rs. {{ number_format((float) $stats['total_revenue']) }}</b></div>
  </div>
  <p class="muted" style="margin:0">{{ $stats['order_count'] }} orders in these dates, {{ $stats['open_count'] }} still open.</p>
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
            <td>{{ \App\Models\Order::METHOD_LABELS[$o->payment_method] }}, {{ $o->payment_status }}</td>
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
