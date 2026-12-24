@extends('layouts.admin_new')

@section('title', 'Sub Categories')
@section('page-title', 'Sub Categories')
@section('page-subtitle', 'Group dishes inside a category')

@section('content')
<div class="page-head">
  <div>
    <h2>Sub Categories</h2>
    <p>Organize sub-groups under your main menu categories.</p>
  </div>
  <div class="sp">
    <button type="button" class="btn btn-gold" onclick="openSubModal()">+ Add Sub Category</button>
  </div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>#</th><th>Sub Category</th><th>Parent Category</th><th>Actions</th></tr>
      </thead>
      <tbody>
        @forelse($Subcategory as $sub)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $sub->name }}</strong></td>
            <td><span class="badge b-plain">{{ $sub->category->name ?? 'N/A' }}</span></td>
            <td>
              <div class="act-row">
                <button type="button" class="act-btn" title="Edit Sub Category" aria-label="Edit Sub Category" onclick='openSubModal(@json($sub))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button type="button" class="act-btn danger" title="Delete Sub Category" aria-label="Delete Sub Category" onclick="deleteSub({{ $sub->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="muted" style="text-align:center;padding:28px">No sub categories yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="subModal" hidden>
  <div class="modal-h"><h3 id="subModalTitle">Add Sub Category</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="subForm">
    @csrf
    <input type="hidden" name="edit_id" id="subEditId">
    <div class="modal-b">
      <div class="field">
        <label for="subCatId">Category</label>
        <select class="inp" id="subCatId" name="category_id" required>
          <option value="">Select Category</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="subName">Sub Category Name</label>
        <input class="inp" id="subName" name="name" required placeholder="e.g. Boneless Karahi">
      </div>
      <div class="field">
        <label for="subSort">Place in the category (smaller comes first)</label>
        <input class="inp" id="subSort" name="sort_order" type="number" min="0" max="9999" value="0">
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  window.openSubModal = function(sub){
    document.getElementById('subForm').reset();
    document.getElementById('subEditId').value = sub ? sub.id : '';
    document.getElementById('subCatId').value = sub ? sub.category_id : '';
    document.getElementById('subName').value = sub ? sub.name : '';
    document.getElementById('subSort').value = sub ? sub.sort_order : 0;
    document.getElementById('subModalTitle').textContent = sub ? 'Edit Sub Category' : 'Add Sub Category';
    openAdminModal('subModal');
  };

  document.getElementById('subForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.post("{{ route('store.Subcategory') }}", $(this).serialize(), function(res){
      if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
      location.reload();
    }).fail(showFailure);
  });

  window.deleteSub = id => adminDelete("{{ url('Subcategory/delete') }}/" + id, 'Delete this sub category? Its dishes stay in the category.');
})();
</script>
@endpush
