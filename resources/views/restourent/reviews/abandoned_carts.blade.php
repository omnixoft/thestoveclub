@extends('layouts.admin_new')

@section('title', 'Abandoned Carts')
@section('page-title', 'Abandoned Carts')
@section('page-subtitle', 'Recover incomplete checkouts')

@section('content')
<div class="page-head">
  <div><h2>Abandoned Carts</h2><p>Carts saved from storefront sessions that have not checked out yet.</p></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>User / Session</th><th>Items</th><th>Cart Value</th><th>Last Updated</th></tr></thead>
      <tbody>
        @forelse($abandonedCarts as $ac)
          @php
            $items = is_array($ac->cart_data) ? $ac->cart_data : (json_decode($ac->cart_data, true) ?? []);
            $val = collect($items)->sum(fn($i) => ($i['price'] ?? 0) * ($i['quantity'] ?? 1));
          @endphp
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $ac->user->name ?? 'Guest Session' }}<br><small class="muted">{{ \Illuminate\Support\Str::limit($ac->session_id ?? '', 14) }}</small></td>
            <td>{{ count($items) }} item(s)</td>
            <td><strong>Rs. {{ number_format((float)$val) }}</strong></td>
            <td class="muted">{{ $ac->updated_at?->diffForHumans() }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">No abandoned carts recorded.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
