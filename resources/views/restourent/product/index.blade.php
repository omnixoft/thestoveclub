@extends('layouts.admin_new')

@section('title', 'Products')
@section('page-title', 'Products')
@section('page-subtitle', $Product->count() . ' dishes on the menu')

@section('content')
<div class="page-head">
  <div>
    <h2>Menu Products</h2>
    <p>Add dishes, configure sizes/variants, optional drinks, and add-ons.</p>
  </div>
  <div class="sp">
    <a href="{{ route('Product.create') }}" class="btn btn-gold">+ Add Product</a>
  </div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Dish</th><th>Category</th><th>Base Price</th><th>Available</th><th>Actions</th></tr>
      </thead>
      <tbody>
        @forelse($Product as $prod)
          @php
            $prodImg = $prod->image
                ? asset('restaurant_images/product/'.$prod->image)
                : asset('website-assets/assets/home/images/karahi.webp');
          @endphp
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:12px">
                <img src="{{ $prodImg }}" alt="{{ $prod->name }}" onerror="this.src='{{ asset('website-assets/assets/home/images/karahi.webp') }}'" style="width:44px;height:44px;object-fit:cover;border-radius:10px;border:1px solid var(--line);flex-shrink:0">
                <div>
                  <strong>{{ $prod->name }}</strong>
                  @if(!empty($prod->variants) && count($prod->variants) > 0)
                    <span class="badge b-plain" style="margin-left:6px">{{ count($prod->variants) }} sizes</span>
                  @endif
                  <br><small class="muted">{{ \Illuminate\Support\Str::limit($prod->description ?? '', 55) }}</small>
                </div>
              </div>
            </td>
            <td><div>{{ $prod->category->name ?? 'N/A' }}@if($prod->subcategory)<br><small class="muted">{{ $prod->subcategory->name }}</small>@endif</div></td>
            <td><strong>@if($prod->variants)From @endif Rs. {{ number_format($prod->startingPrice()) }}</strong></td>
            <td>
              <label class="switch">
                <input type="checkbox" aria-label="Available" @checked($prod->is_available && ! $prod->isSoldOutAt(auth()->user()->branch_id)) @disabled(auth()->user()->branch_id && ! $prod->is_available) onchange="toggleProdStatus({{ $prod->id }}, this)">
                <span class="tr"></span>
              </label>
              @if(! auth()->user()->branch_id && $prod->is_available && $prod->soldOutBranches->isNotEmpty())
                <small class="muted">Sold out: {{ $prod->soldOutBranches->pluck('name')->implode(', ') }}</small>
              @endif
            </td>
            <td>
              <div class="act-row">
                <a href="{{ route('edit.Product', $prod->id) }}" class="act-btn" title="Edit Product" aria-label="Edit Product">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </a>
                <button type="button" class="act-btn danger" title="Delete Product" aria-label="Delete Product" onclick="deleteProd({{ $prod->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">No products found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  window.toggleProdStatus = function(id, box){
    $.post("{{ route('product.updateStatus') }}", { _token: csrf, product_id: id, status: box.checked ? 1 : 0 })
      .done(() => toast(box.checked ? 'Dish is available' : 'Dish is sold out{{ auth()->user()->branch_id ? ' in your branch' : '' }}'))
      .fail(xhr => { box.checked = !box.checked; showFailure(xhr); });
  };
  window.deleteProd = id => adminDelete("{{ url('Product/delete') }}/" + id, 'Delete this dish from the menu? Old orders and reports keep it.');
})();
</script>
@endpush
