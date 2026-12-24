{{-- Shared by "Add dish" and "Edit dish". $product is null for a new dish. --}}
<form id="productForm" enctype="multipart/form-data">
  @csrf
  @if($product)<input type="hidden" name="edit_id" value="{{ $product->id }}">@endif
  <div class="grid g2">
    <div class="card pad">
      <h3>Basic details</h3>
      <div class="field">
        <label for="pCat">Category</label>
        <select class="inp" id="pCat" name="category_id" required>
          <option value="">Choose a category</option>
          @foreach($categories as $c)<option value="{{ $c->id }}" @selected($product?->category_id == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
      </div>
      <div class="field" id="pSubWrap">
        <label for="pSub">Sub category (optional)</label>
        <select class="inp" id="pSub" name="subcategory_id">
          <option value="">None</option>
          @foreach($subcategories as $sub)<option value="{{ $sub->id }}" data-cat="{{ $sub->category_id }}" @selected($product?->subcategory_id == $sub->id)>{{ $sub->name }}</option>@endforeach
        </select>
      </div>
      <div class="field">
        <label for="pName">Dish name</label>
        <input class="inp" id="pName" name="name" required maxlength="255" value="{{ $product?->name }}" placeholder="e.g. Chicken White Karahi">
      </div>
      <div class="field">
        <label for="pPrice">Base price (Rs.)</label>
        <input class="inp" id="pPrice" name="price" type="number" min="1" max="999999" step="0.01" required value="{{ $product?->price }}" placeholder="1900">
        <small class="muted">With sizes below, customers pay the price of the size they choose.</small>
      </div>
      <div class="field">
        <label for="pSort">Place in the menu</label>
        <input class="inp" id="pSort" name="sort_order" type="number" min="0" max="9999" value="{{ $product?->sort_order ?? 0 }}">
        <small class="muted">Smaller numbers come first. Dishes with the same number are sorted A to Z.</small>
      </div>
      <div class="field">
        <label for="pVeg">Type</label>
        <select class="inp" id="pVeg" name="veg_nonveg" required>
          <option value="nonveg">Non-veg</option>
          <option value="veg" @selected($product?->veg_nonveg === 'veg')>Veg</option>
        </select>
      </div>
      <div class="field">
        <label for="pDesc">Description</label>
        <textarea class="inp" id="pDesc" name="description" rows="3">{{ $product?->description }}</textarea>
      </div>
      <div class="field">
        <label for="pImage">Photo {{ $product ? '(leave empty to keep the current one)' : '' }}</label>
        @if($product?->image)<img src="{{ asset('restaurant_images/product/'.$product->image) }}" alt="" style="width:96px;height:72px;object-fit:cover;border-radius:10px;margin-bottom:8px">@endif
        <input class="inp" id="pImage" name="image" type="file" accept="image/*" @required(! $product)>
      </div>
      <label class="check"><input type="checkbox" name="is_available" value="1" @checked($product?->is_available ?? true)> Available for sale</label>
    </div>

    <div class="card pad">
      @foreach([
        'variant' => ['Sizes', 'e.g. Half, Full', '+ Add size', collect($product?->variants)->map(fn ($v) => ['name' => $v['name'] ?? '', 'price' => $v['price'] ?? ''])],
        'option' => ['Options', 'e.g. Pepsi, 7Up', '+ Add option', collect($product?->options)->map(fn ($o) => ['name' => $o])],
        'addon' => ['Add-ons', 'e.g. Extra cheese', '+ Add add-on', collect($product?->addons)->map->only(['id', 'name', 'price'])],
      ] as $kind => [$title, $hint, $button, $rows])
        <section style="margin-bottom:22px">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px">
            <h3 style="margin:0">{{ $title }}</h3>
            <button type="button" class="btn btn-line btn-sm" data-add="{{ $kind }}">{{ $button }}</button>
          </div>
          <div data-rows="{{ $kind }}" data-hint="{{ $hint }}" data-values='@json($rows->values())'></div>
        </section>
      @endforeach
    </div>
  </div>

  <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px">
    <a href="{{ route('Product.home') }}" class="btn btn-line">Cancel</a>
    <button type="submit" class="btn btn-gold">Save dish</button>
  </div>
</form>

@push('scripts')
<script>
(function(){
  const form = document.getElementById('productForm');
  let rowNumber = 0; // keeps a row's name, price and id together when the server reads them

  function addRow(kind, value = {}){
    const host = form.querySelector(`[data-rows="${kind}"]`);
    const n = rowNumber++;
    const row = document.createElement('div');
    row.className = 'pair';
    row.innerHTML = `
      ${value.id ? `<input type="hidden" name="${kind}_id[${n}]" value="${esc(value.id)}">` : ''}
      <input class="inp" name="${kind}_name[${n}]" value="${esc(value.name)}" maxlength="100" placeholder="${esc(host.dataset.hint)}" aria-label="Name" required>
      ${kind === 'option' ? '' : `<input class="inp price" name="${kind}_price[${n}]" type="number" min="${kind === 'addon' ? 0 : 1}" max="999999" step="0.01" value="${esc(value.price)}" placeholder="Price" aria-label="Price" required>`}
      <button type="button" class="btn btn-ghost btn-sm" aria-label="Remove">&times;</button>`;
    row.querySelector('button').addEventListener('click', () => row.remove());
    host.appendChild(row);
  }
  form.querySelectorAll('[data-rows]').forEach(host => JSON.parse(host.dataset.values).forEach(v => addRow(host.dataset.rows, v)));
  form.querySelectorAll('[data-add]').forEach(b => b.addEventListener('click', () => addRow(b.dataset.add)));

  // Only offer sub categories of the chosen category.
  const cat = document.getElementById('pCat'), sub = document.getElementById('pSub');
  const all = [...sub.options];
  function filterSubs(){
    const chosen = sub.value;
    sub.replaceChildren(...all.filter(o => !o.value || o.dataset.cat === cat.value));
    sub.value = [...sub.options].some(o => o.value === chosen) ? chosen : '';
    document.getElementById('pSubWrap').hidden = sub.options.length < 2;
  }
  cat.addEventListener('change', filterSubs);
  filterSubs();

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const btn = form.querySelector('[type=submit]');
    btn.disabled = true;
    $.ajax({ url: "{{ route('store.Product') }}", method: 'POST', data: new FormData(form), processData: false, contentType: false })
      .done(res => {
        if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); btn.disabled = false; return; }
        window.location.href = "{{ route('Product.home') }}";
      })
      .fail(xhr => { showFailure(xhr); btn.disabled = false; });
  });
})();
</script>
@endpush
