@extends('layouts.admin_new')

@section('title', 'Cities')
@section('page-title', 'Cities')
@section('page-subtitle', 'Delivery cities')

@section('content')
<div class="page-head">
  <div><h2>Cities</h2><p>Manage cities where your restaurant delivers.</p></div>
  <div class="sp"><button type="button" class="btn btn-gold" onclick="openCityModal()">+ Add City</button></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>City Name</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($cities as $c)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $c->name }}</strong></td>
            <td>
              <div class="act-row">
                <button type="button" class="act-btn" title="Edit City" aria-label="Edit City" onclick='openCityModal(@json($c))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button type="button" class="act-btn danger" title="Delete City" aria-label="Delete City" onclick="deleteCity({{ $c->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="muted" style="text-align:center;padding:28px">No cities yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="cityModal" hidden>
  <div class="modal-h"><h3 id="cityModalTitle">Add City</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="cityForm">
    @csrf
    <input type="hidden" name="edit_id" id="cityEditId">
    <div class="modal-b">
      <div class="field"><label for="cityName">City Name</label><input class="inp" id="cityName" name="name" required placeholder="Karachi"></div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save City</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  window.openCityModal = function(c){
    document.getElementById('cityForm').reset();
    document.getElementById('cityEditId').value = c ? c.id : '';
    document.getElementById('cityName').value = c ? c.name : '';
    document.getElementById('cityModalTitle').textContent = c ? 'Edit City' : 'Add City';
    openAdminModal('cityModal');
  };
  document.getElementById('cityForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.post("{{ route('store.City') }}", $(this).serialize(), function(res){
      if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
      location.reload();
    }).fail(function(){ toast('Failed to save city', 'err'); });
  });
  window.deleteCity = function(id){
    if (!confirm('Delete this city?')) return;
    $.get("{{ url('cities/delete') }}/" + id, function(){ location.reload(); });
  };
})();
</script>
@endpush
