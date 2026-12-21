@extends('layouts.admin_new')

@section('title', 'Areas')
@section('page-title', 'Areas')
@section('page-subtitle', $areas->count() . ' delivery areas')

@section('content')
<div class="page-head">
  <div><h2>Delivery Areas</h2><p>Manage neighbourhoods and optional coordinates for auto-detection.</p></div>
  <div class="sp"><button type="button" class="btn btn-gold" onclick="openAreaModal()">+ Add Area</button></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>Area Name</th><th>City</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($areas as $a)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $a->name }}</strong></td>
            <td>{{ $a->city->name ?? 'N/A' }}</td>
            <td>
              <div class="act-row">
                <button type="button" class="act-btn" title="Edit Area" aria-label="Edit Area" onclick='openAreaModal(@json($a))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button type="button" class="act-btn danger" title="Delete Area" aria-label="Delete Area" onclick="deleteArea({{ $a->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="muted" style="text-align:center;padding:28px">No areas found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="areaModal" hidden>
  <div class="modal-h"><h3 id="areaModalTitle">Add Area</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="areaForm">
    @csrf
    <input type="hidden" name="edit_id" id="areaEditId">
    <div class="modal-b">
      <div class="field">
        <label for="areaCityId">City</label>
        <select class="inp" id="areaCityId" name="city_id" required>
          <option value="">Select City</option>
          @foreach($cities as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
        </select>
      </div>
      <div class="field"><label for="areaName">Area Name</label><input class="inp" id="areaName" name="name" required placeholder="e.g. Gulshan-e-Iqbal Block 6"></div>
      <div class="grid g2">
        <div class="field"><label for="areaLat">Latitude (optional)</label><input class="inp" id="areaLat" name="latitude" placeholder="24.9200"></div>
        <div class="field"><label for="areaLng">Longitude (optional)</label><input class="inp" id="areaLng" name="longitude" placeholder="67.0900"></div>
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save Area</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  window.openAreaModal = function(a){
    document.getElementById('areaForm').reset();
    document.getElementById('areaEditId').value = a ? a.id : '';
    document.getElementById('areaCityId').value = a ? a.city_id : '';
    document.getElementById('areaName').value = a ? a.name : '';
    document.getElementById('areaLat').value = a ? (a.latitude || '') : '';
    document.getElementById('areaLng').value = a ? (a.longitude || '') : '';
    document.getElementById('areaModalTitle').textContent = a ? 'Edit Area' : 'Add Area';
    openAdminModal('areaModal');
  };
  document.getElementById('areaForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.post("{{ route('store.Area') }}", $(this).serialize(), function(res){
      if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
      location.reload();
    }).fail(function(){ toast('Failed to save area', 'err'); });
  });
  window.deleteArea = function(id){
    if (!confirm('Delete this area?')) return;
    $.get("{{ url('areas/delete') }}/" + id, function(){ location.reload(); });
  };
})();
</script>
@endpush
