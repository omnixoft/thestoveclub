@extends('layouts.admin_new')

@section('title', 'Add Product')
@section('page-title', 'Add Product')
@section('page-subtitle', 'Create a new dish with optional sizes, options & add-ons')

@section('content')
<div class="page-head">
  <div><h2>New Dish</h2><p>Fill in dish details below.</p></div>
  <div class="sp"><a href="{{ route('Product.home') }}" class="btn btn-line">&larr; Back to Products</a></div>
</div>

<form id="productForm" enctype="multipart/form-data">
  @csrf
  <div class="grid g2">
    <div class="card pad">
      <h3 style="margin-top:0">Basic Details</h3>
      <div class="field">
        <label for="pCat">Category</label>
        <select class="inp" id="pCat" name="category_id" required>
          <option value="">Select Category</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="pName">Dish Name</label>
        <input class="inp" id="pName" name="name" required placeholder="e.g. Chicken White Karahi">
      </div>
      <div class="field">
        <label for="pPrice">Base Price (Rs.)</label>
        <input class="inp" id="pPrice" name="price" type="number" step="0.01" required placeholder="1900">
      </div>
      <div class="field">
        <label for="pVeg">Type (Veg / Non-Veg)</label>
        <select class="inp" id="pVeg" name="veg_nonveg" required>
          <option value="nonveg" selected>Non-Veg</option>
          <option value="veg">Veg</option>
        </select>
      </div>
      <div class="field">
        <label for="pDesc">Description</label>
        <textarea class="inp" id="pDesc" name="description" rows="3" placeholder="Short appetizing description..."></textarea>
      </div>
      <div class="field">
        <label for="pImage">Image</label>
        <input class="inp" id="pImage" name="image" type="file" accept="image/*" required>
      </div>
      <div class="field">
        <label class="check"><input type="checkbox" name="is_available" value="1" checked> Available for sale</label>
      </div>
    </div>

    <div class="card pad">
      <h3 style="margin-top:0">Variants, Options &amp; Add-ons</h3>

      <div style="margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Size Variants (e.g. Half / Full)</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addVariantRow()">+ Add Size</button>
        </div>
        <div id="variantsHost"></div>
      </div>

      <div style="margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Options (e.g. Pepsi / 7Up)</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addOptionRow()">+ Add Option</button>
        </div>
        <div id="optionsHost"></div>
      </div>

      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <b>Add-ons (e.g. Extra Cheese / Raita)</b>
          <button type="button" class="btn btn-line btn-sm" onclick="addAddonRow()">+ Add Add-on</button>
        </div>
        <div id="addonsHost"></div>
      </div>
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px">
    <a href="{{ route('Product.home') }}" class="btn btn-line">Cancel</a>
    <button type="submit" class="btn btn-gold" id="saveProdBtn">Save Product</button>
  </div>
</form>
@endsection

@push('scripts')
<script>
(function(){
  window.addVariantRow = function(name='', price=''){
    document.getElementById('variantsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="variant_name[]" value="${name}" placeholder="Size (e.g. Half)" style="flex:1">
        <input class="inp" name="variant_price[]" type="number" step="0.01" value="${price}" placeholder="Price" style="width:120px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };
  window.addOptionRow = function(name=''){
    document.getElementById('optionsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="option_name[]" value="${name}" placeholder="Option (e.g. Pepsi)" style="flex:1">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };
  window.addAddonRow = function(name='', price=''){
    document.getElementById('addonsHost').insertAdjacentHTML('beforeend', `
      <div style="display:flex;gap:8px;margin-bottom:8px">
        <input class="inp" name="addon_name[]" value="${name}" placeholder="Add-on name" style="flex:1">
        <input class="inp" name="addon_price[]" type="number" step="0.01" value="${price}" placeholder="Price" style="width:120px">
        <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">&times;</button>
      </div>`);
  };

  document.getElementById('productForm').addEventListener('submit', function(e){
    e.preventDefault();
    const btn = document.getElementById('saveProdBtn');
    btn.disabled = true; btn.textContent = 'Saving...';
    $.ajax({
      url: "{{ route('store.Product') }}",
      method: "POST",
      data: new FormData(this),
      processData: false,
      contentType: false,
      success: function(res){
        if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); btn.disabled = false; btn.textContent = 'Save Product'; return; }
        window.location.href = "{{ route('Product.home') }}";
      },
      error: function(){ toast('Failed to save product', 'err'); btn.disabled = false; btn.textContent = 'Save Product'; }
    });
  });
})();
</script>
@endpush
