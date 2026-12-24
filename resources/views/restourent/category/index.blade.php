@extends('layouts.admin_new')

@section('title', 'Categories')
@section('page-title', 'Categories')
@section('page-subtitle', $Category->count() . ' menu categories')

@section('content')
<div class="page-head">
  <div>
    <h2>Menu Categories</h2>
    <p>Manage category order, visibility and names on the storefront.</p>
  </div>
  <div class="sp">
    <button type="button" class="btn btn-gold" onclick="openCatModal()">+ Add Category</button>
  </div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>#</th><th>Name</th><th>Sort Order</th><th>Availability</th><th>Actions</th></tr>
      </thead>
      <tbody>
        @forelse($Category as $cat)
          @php
            $catImg = $cat->image
                ? asset('restaurant/categories/'.$cat->image)
                : asset('website-assets/assets/home/images/karahi.webp');
          @endphp
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:12px">
                <img src="{{ $catImg }}" alt="{{ $cat->name }}" onerror="this.src='{{ asset('website-assets/assets/home/images/karahi.webp') }}'" style="width:42px;height:42px;object-fit:cover;border-radius:10px;border:1px solid var(--line);flex-shrink:0">
                <div><strong>{{ $cat->name }}</strong><br><small class="muted">{{ $cat->products_count }} dishes{{ $cat->products_count ? '' : ', hidden until you add one' }}</small></div>
              </div>
            </td>
            <td>{{ $cat->sort_order ?? 0 }}</td>
            <td>
              <label class="switch">
                <input type="checkbox" @checked($cat->status == 1) onchange="toggleCatStatus({{ $cat->id }}, this.checked)">
                <span class="tr"></span>
              </label>
            </td>
            <td>
              <div class="act-row">
                <button type="button" class="act-btn" title="Edit Category" aria-label="Edit Category" onclick='openCatModal(@json($cat))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button type="button" class="act-btn danger" title="Delete Category" aria-label="Delete Category" onclick="deleteCat({{ $cat->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">No categories yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="catModal" hidden>
  <div class="modal-h"><h3 id="catModalTitle">Add Category</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="catForm" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="edit_id" id="catEditId">
    <div class="modal-b">
      <div class="field">
        <label for="catName">Category Name</label>
        <input class="inp" id="catName" name="name" required placeholder="e.g. Chicken Karahi">
      </div>
      <div class="field">
        <label for="catSort">Place in the menu (smaller comes first)</label>
        <input class="inp" id="catSort" name="sort_order" type="number" value="0">
      </div>
      <div class="field">
        <label for="catImage">Banner Image (optional)</label>
        <input class="inp" id="catImage" name="image" type="file" accept="image/*">
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save Category</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  const csrf = document.querySelector('meta[name="csrf-token"]').content;

  window.openCatModal = function(cat){
    document.getElementById('catForm').reset();
    document.getElementById('catEditId').value = cat ? cat.id : '';
    document.getElementById('catName').value = cat ? cat.name : '';
    document.getElementById('catSort').value = cat ? (cat.sort_order || 0) : 0;
    document.getElementById('catModalTitle').textContent = cat ? 'Edit Category' : 'Add Category';
    openAdminModal('catModal');
  };

  document.getElementById('catForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.ajax({
      url: "{{ route('store.Category') }}",
      method: "POST",
      data: new FormData(this),
      processData: false,
      contentType: false,
      success: function(res){
        if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
        toast('Category saved');
        location.reload();
      },
      error: showFailure
    });
  });

  window.toggleCatStatus = function(id, checked){
    $.post("{{ route('category.updateStatus') }}", { _token: csrf, category_id: id, status: checked ? 1 : 0 }, function(){
      toast(checked ? 'Category enabled' : 'Category disabled');
    }).fail(showFailure);
  };

  window.deleteCat = id => adminDelete("{{ url('Category/delete') }}/" + id, 'Delete this category? This only works when it has no dishes.');
})();
</script>
@endpush
