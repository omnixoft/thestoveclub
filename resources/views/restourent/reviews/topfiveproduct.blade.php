@extends('layouts.admin_new')

@section('title', 'Top Selling Products')
@section('page-title', 'Top Selling Products')
@section('page-subtitle', 'Best performers on the menu')

@section('content')
<div class="page-head">
  <div><h2>Top Selling Products</h2><p>Ranked by quantity sold across all orders.</p></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Rank</th><th>Dish</th><th>Units Sold</th><th>Revenue</th></tr></thead>
      <tbody>
        @forelse($topProducts as $tp)
          <tr>
            <td><strong>#{{ $loop->iteration }}</strong></td>
            <td><strong>{{ $tp->item_name_snapshot ?? $tp->name ?? 'Dish' }}</strong></td>
            <td>{{ $tp->total_sold ?? $tp->total_qty ?? $tp->qty ?? 0 }}</td>
            <td><strong>Rs. {{ number_format((float)($tp->total_revenue ?? $tp->revenue ?? 0)) }}</strong></td>
          </tr>
        @empty
          <tr><td colspan="4" class="muted" style="text-align:center;padding:28px">No sales data yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
