@extends('layouts.admin_new')

@section('title', 'Delivery Fees')
@section('page-title', 'Delivery Fees')
@section('page-subtitle', $restaurantAreas->count() . ' configured area fees')

@section('content')
<div class="page-head">
  <div><h2>Delivery Fees</h2><p>Set normal delivery fee per area and extra charges if the customer orders from a far-away branch.</p></div>
  <div class="sp"><button type="button" class="btn btn-gold" onclick="openFeeModal()">+ Add Delivery Fee</button></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>#</th><th>Area</th><th>Normal Fee</th><th>Extra Fee (If Far)</th><th>Estimated Time</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($restaurantAreas as $ra)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $ra->area->name ?? 'Area #'.$ra->area_id }}</strong></td>
            <td><strong>Rs. {{ number_format((float)$ra->delivery_fee) }}</strong></td>
            <td>
              @if(($ra->extra_delivery_fee ?? 0) > 0)
                <span class="badge b-pending">+Rs. {{ number_format((float)$ra->extra_delivery_fee) }}</span>
                <small class="muted">(Total Rs. {{ number_format((float)$ra->delivery_fee + (float)$ra->extra_delivery_fee) }})</small>
              @else
                <span class="muted">Rs. 0</span>
              @endif
            </td>
            <td class="muted">{{ $ra->duration ?? '—' }}</td>
            <td>
              <div class="act-row">
                <button type="button" class="act-btn" title="Edit Delivery Fee" aria-label="Edit Delivery Fee" onclick='openFeeModal(@json($ra))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button type="button" class="act-btn danger" title="Delete Delivery Fee" aria-label="Delete Delivery Fee" onclick="deleteFee({{ $ra->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="muted" style="text-align:center;padding:28px">No delivery fees configured.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="feeModal" hidden>
  <div class="modal-h"><h3 id="feeModalTitle">Add Delivery Fee</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="feeForm">
    @csrf
    <input type="hidden" name="edit_id" id="feeEditId">
    <div class="modal-b">
      <div class="field">
        <label for="feeAreaId">Area</label>
        <select class="inp" id="feeAreaId" name="area_id" required>
          <option value="">Select Area</option>
          @foreach($allAreas as $a)<option value="{{ $a->id }}">{{ $a->name }}@if($a->city) ({{ $a->city->name }})@endif</option>@endforeach
        </select>
      </div>
      <div class="grid g2">
        <div class="field">
          <label for="feeVal">Normal Delivery Fee (Rs.)</label>
          <input class="inp" id="feeVal" name="delivery_fee" type="number" min="0" required placeholder="300">
        </div>
        <div class="field">
          <label for="feeExtraVal">Extra Fee if Far From Branch (Rs.)</label>
          <input class="inp" id="feeExtraVal" name="extra_delivery_fee" type="number" min="0" value="0" placeholder="200">
        </div>
      </div>
      <div class="field">
        <label for="feeDur">Estimated Time (optional)</label>
        <input class="inp" id="feeDur" name="duration" placeholder="30-45 mins">
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save Fee</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  window.openFeeModal = function(ra){
    document.getElementById('feeForm').reset();
    document.getElementById('feeEditId').value = ra ? ra.id : '';
    document.getElementById('feeAreaId').value = ra ? ra.area_id : '';
    document.getElementById('feeVal').value = ra ? ra.delivery_fee : '';
    document.getElementById('feeExtraVal').value = ra ? (ra.extra_delivery_fee ?? 0) : 0;
    document.getElementById('feeDur').value = ra ? (ra.duration || '') : '';
    document.getElementById('feeModalTitle').textContent = ra ? 'Edit Delivery Fee' : 'Add Delivery Fee';
    openAdminModal('feeModal');
  };
  document.getElementById('feeForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.post("{{ route('store.RestaurantArea') }}", $(this).serialize(), function(res){
      if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
      location.reload();
    }).fail(function(){ toast('Failed to save delivery fee', 'err'); });
  });
  window.deleteFee = function(id){
    if (!confirm('Delete this delivery fee?')) return;
    $.get("{{ url('delivery-areas/delete') }}/" + id, function(){ location.reload(); });
  };
})();
</script>
@endpush
