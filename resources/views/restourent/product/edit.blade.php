@extends('layouts.admin_new')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')
@section('page-subtitle', $product->name)

@section('content')
<div class="page-head">
  <div><h2>Edit: {{ $product->name }}</h2><p>Update dish pricing, variants, options, or add-ons.</p></div>
  <div class="sp"><a href="{{ route('Product.home') }}" class="btn btn-line">&larr; Back to Products</a></div>
</div>

<form id="productForm" enctype="multipart/form-data">
  @csrf
  <input type="hidden" name="edit_id" value="{{ $product->id }}">
  <div class="grid g2">
    <div class="card pad">
      <h3 style="margin-top:0">Basic Details</h3>
      <div class="field">
        <label for="pCat">Category</label>
        <select class="inp" id="pCat" name="category_id" required>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected($product->category_id == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="pName">Dish Name</label>
        <input class="inp" id="pName" name="name" value="{{ $product->name }}" required>
      </div>
      <div class="field">
        <label for="pPrice">Base Price (Rs.)</label>
        <input class="inp" id="pPrice" name="price" type="number" step="0.01" value="{{ $product->price }}" required>
      </div>
      <div class="field">
        <label for="pVeg">Type (Veg / Non-Veg)</label>
        <select class="inp" id="pVeg" name="veg_nonveg" required>
          <option value="nonveg" @selected(($product->veg_nonveg ?? 'nonveg') === 'nonveg')>Non-Veg</option>
          <option value="veg" @selected($product->veg_nonveg === 'veg')>Veg</option>
        </select>
      </div>
      <div class="field">
        <label for="pDesc">Description</label>
        <textarea class="inp" id="pDesc" name="description" rows="3">{{ $product->description }}</textarea>
      </div>
      <div class="field">
        <label for="pImage">Replace Image (optional)</label>
        @if($product->image)
          <div style="margin-bottom:8px">
            <img src="{{ asset('restaurant_images/product/'.$product->image) }}" alt="{{ $product->name }}" style="width:72px;height:72px;object-fit:cover;border-radius:10px;border:1px solid var(--line)">
          </div>
        @endif
        <input class="inp" id="pImage" name="image" type="file" accept="image/*">
      </div>
      <div class="field">
        <label class="check"><input type="checkbox" name="is_available" value="1" @checked($product->is_available == 1)> Available for sale</label>
      </div>
    </div>

    <div class="card pad">
      <h3 style="margin-top:0">Variants, Options &amp; Add-ons</h3>

      <div style="margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Size Variants</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addVariantRow()">+ Add Size</button>
        </div>
        <div id="variantsHost">
          @foreach(($product->variants ?? []) as $v)
            <div style="display:flex;gap:8px;margin-bottom:8px">
              <input class="inp" name="variant_name[]" value="{{ $v['name'] ?? '' }}" style="flex:1">
              <input class="inp" name="variant_price[]" type="number" step="0.01" value="{{ $v['price'] ?? 0 }}" style="width:120px">
              <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
            </div>
          @endforeach
        </div>
      </div>

      <div style="margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Options</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addOptionRow()">+ Add Option</button>
        </div>
        <div id="optionsHost">
          @foreach(($product->options ?? []) as $opt)
            <div style="display:flex;gap:8px;margin-bottom:8px">
              <input class="inp" name="option_name[]" value="{{ $opt }}" style="flex:1">
              <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
            </div>
          @endforeach
        </div>
      </div>

      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Add-ons</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addAddonRow()">+ Add Add-on</button>
        </div>
        <div id="addonsHost">
          @foreach(($product->addons ?? []) as $ad)
            <div style="display:flex;gap:8px;margin-bottom:8px">
              <input class="inp" name="addon_name[]" value="{{ $ad->name }}" style="flex:1">
              <input class="inp" name="addon_price[]" type="number" step="0.01" value="{{ $ad->price }}" style="width:120px">
              <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px">
    <a href="{{ route('Product.home') }}" class="btn btn-line">Cancel</a>
    <button type="submit" class="btn btn-gold" id="saveProdBtn">Update Product</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function(){
  window.addVariantRow = function(){
    document.getElementById('variantsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="variant_name[]" placeholder="Size" style="flex:1">
        <input class="inp" name="variant_price[]" type="number" step="0.01" placeholder="Price" style="width:120px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };
  window.addOptionRow = function(){
    document.getElementById('optionsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="option_name[]" placeholder="Option" style="flex:1">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };
  window.addAddonRow = function(){
    document.getElementById('addonsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="addon_name[]" placeholder="Add-on name" style="flex:1">
        <input class="inp" name="addon_price[]" type="number" step="0.01" placeholder="Price" style="width:120px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };

  document.getElementById('productForm').addEventListener('submit', function(e){
    e.preventDefault();
    const btn = document.getElementById('saveProdBtn');
    btn.disabled = true; btn.textContent = 'Updating...';
    $.ajax({
      url: "{{ route('store.Product') }}",
      method: "POST",
      data: new FormData(this),
      processData: false,
      contentType: false,
      success: function(res){
        if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); btn.disabled = false; btn.textContent = 'Update Product'; return; }
        window.location.href = "{{ route('Product.home') }}";
      },
      error: function(){ toast('Failed to update product', 'err'); btn.disabled = false; btn.textContent = 'Update Product'; }
    });
  });
})();
</script>
@endpush
