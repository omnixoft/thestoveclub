@extends('layouts.admin_new')

@section('title', 'Dish & Category Sales')
@section('page-title', 'Dish & Category Sales')
@section('page-subtitle', 'What sells best')

@section('content')
<div class="page-head">
  <div><h2>Dish and category sales</h2><p>Completed orders only. A day runs from 6 AM to 6 AM.</p></div>
</div>

<form class="card pad row-actions" id="reportForm" style="margin-bottom:18px;align-items:flex-end">
  <div class="field" style="margin:0"><label for="rCat">Category</label><select class="inp" id="rCat" name="category_id"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
  <div class="field" style="margin:0"><label for="rArea">Area</label><select class="inp" id="rArea" name="area_id"><option value="">All areas</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
  <div class="field" style="margin:0"><label for="rFrom">From</label><input class="inp" id="rFrom" type="date" name="from_date" value="{{ \App\Support\BusinessDay::today() }}"></div>
  <div class="field" style="margin:0"><label for="rTo">To</label><input class="inp" id="rTo" type="date" name="to_date" value="{{ \App\Support\BusinessDay::today() }}"></div>
  <button class="btn btn-gold">Show</button>
</form>

<div class="grid g2" style="margin-bottom:18px">
  <div class="card kpi"><span class="k-lbl">Sales</span><div class="k-val" id="rSales">Rs. 0</div></div>
  <div class="card kpi"><span class="k-lbl">All orders</span><div class="k-val" id="rOrders">0</div><div class="k-sub" id="rPending"></div></div>
</div>
<div class="grid g2">
  <div class="card pad"><h3>Top 5 dishes</h3><div class="kv" id="rTop"></div></div>
  <div class="card pad"><h3>Sales by category</h3><div class="kv" id="rCats"></div></div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const form = document.getElementById('reportForm');
  const rupees = n => 'Rs. ' + Number(n).toLocaleString('en-US');
  const list = (id, rows, text) => {
    document.getElementById(id).innerHTML = rows.map(r => `<div><span>${esc(r.label)}</span><b>${esc(text(r))}</b></div>`).join('') || '<p class="muted">No sales in these dates.</p>';
  };
  function load(e){
    e?.preventDefault();
    $.get("{{ route('advanced.report') }}?length=1&start=0&draw=1&" + $(form).serialize(), function(res){
      document.getElementById('rSales').textContent = 'Rs. ' + res.sumTotal;
      document.getElementById('rOrders').textContent = res.totalOrders;
      document.getElementById('rPending').textContent = res.pendingOrders + ' waiting to be accepted';
      list('rTop', res.topProducts, r => r.qty + ' sold, ' + rupees(r.total));
      list('rCats', res.catRevenue, r => rupees(r.total));
    }).fail(showFailure);
  }
  form.addEventListener('submit', load);
  load();
})();
</script>
@endpush
