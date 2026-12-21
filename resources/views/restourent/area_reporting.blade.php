@extends('layouts.admin_new')

@section('title', 'Area Wise Sales')
@section('page-title', 'Area Wise Sales')
@section('page-subtitle', 'Sales breakdown by branch & delivery area')

@section('content')
<div class="page-head">
  <div><h2>Area Wise Sales</h2><p>Select a branch, area, and date range to view delivered sales.</p></div>
</div>

<div class="card pad" style="margin-bottom:18px">
  <form method="GET" action="{{ route('restaurant.area.report') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div class="field" style="margin:0;min-width:180px">
      <label>Branch</label>
      <select class="inp" name="branch_id" required>
        <option value="">Select Branch</option>
        @foreach($branches as $b)<option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->name }}</option>@endforeach
      </select>
    </div>
    <div class="field" style="margin:0;min-width:180px">
      <label>Area</label>
      <select class="inp" name="area_id" required>
        <option value="">Select Area</option>
        @foreach($allAreas as $a)<option value="{{ $a->id }}" @selected(request('area_id') == $a->id)>{{ $a->name }}</option>@endforeach
      </select>
    </div>
    <div class="field" style="margin:0"><label>From</label><input class="inp" type="date" name="from_date" value="{{ request('from_date', date('Y-m-d')) }}"></div>
    <div class="field" style="margin:0"><label>To</label><input class="inp" type="date" name="to_date" value="{{ request('to_date', date('Y-m-d')) }}"></div>
    <button type="submit" class="btn btn-gold">Run Report</button>
  </form>
</div>

<div class="grid g2" style="margin-bottom:20px">
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Area Sales</span></div><div class="k-val">Rs. {{ number_format((float)$stats['total_sale']) }}</div></div>
  <div class="card kpi"><div class="k-top"><span class="k-lbl">Delivered Orders</span></div><div class="k-val">{{ $stats['order_count'] }}</div></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Date</th></tr></thead>
      <tbody>
        @forelse($orders as $o)
          <tr>
            <td><strong>{{ $o->unique_order_id ?? '#'.$o->id }}</strong></td>
            <td>{{ $o->delivery_name ?? 'Guest' }}</td>
            <td>{{ $o->delivery_phone ?? '—' }}</td>
            <td><strong>Rs. {{ number_format((float)$o->total_amount) }}</strong></td>
            <td class="muted">{{ $o->created_at?->format('d M Y, h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">Select a branch and area above to view orders.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
