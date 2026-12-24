@extends('layouts.admin_new')

@section('title', 'Branches')
@section('page-title', 'Branches')
@section('page-subtitle', $branches->count() . ' active branch(es)')

@section('content')
<div class="page-head">
  <div><h2>Branches</h2><p>Manage restaurant branches, edit details, or close a branch with a reason for customers.</p></div>
  <div class="sp">@if(! auth()->user()->branch_id)<button type="button" class="btn btn-gold" onclick="openBranchModal()">+ Add Branch</button>@endif</div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Branch</th><th>City</th><th>Hours</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($branches as $b)
          @php
            $mgr = $b->users->first();
            $areaArr = is_array($b->area_id) ? $b->area_id : (json_decode($b->area_id, true) ?? []);
            $payload = [
              'id' => $b->id,
              'name' => $b->name,
              'city_id' => $b->city_id,
              'areas' => array_map('intval', (array) $areaArr),
              'location' => $b->location ?? $b->Location ?? '',
              'phone' => $b->phone ?? '',
              'opening_time' => substr((string)($b->opening_time ?: '19:00:00'), 0, 5),
              'closing_time' => substr((string)($b->closing_time ?: '02:00:00'), 0, 5),
              'extra_delivery_fee' => (int) ($b->extra_delivery_fee ?? 0),
              'user_id' => $mgr?->id ?? '',
              'email' => $mgr?->email ?? '',
              'is_closed' => (bool) $b->is_closed,
              'close_reason' => $b->close_reason ?? '',
            ];
            $withinHours = $b->isWithinOperatingHours();
          @endphp
          <tr>
            <td>
              <strong>{{ $b->name }}</strong><br>
              <small class="muted">{{ $b->location ?? $b->Location ?? '—' }} · {{ $b->phone ?? '' }}</small>
            </td>
            <td>{{ $b->city->name ?? 'N/A' }}</td>
            <td>
              <small>{{ $b->formattedHours() }}</small>
              @if(($b->extra_delivery_fee ?? 0) > 0)
                <br><small class="muted">Far Fee: +Rs. {{ number_format($b->extra_delivery_fee) }}</small>
              @endif
            </td>
            <td>
              @if($b->is_closed)
                <span class="badge b-cancelled">Closed</span>
                @if($b->close_reason)
                  <br><small class="muted">{{ \Illuminate\Support\Str::limit($b->close_reason, 40) }}</small>
                @endif
              @elseif(!$withinHours)
                <span class="badge b-pending">Outside Hours</span>
              @else
                <span class="badge b-delivered">Open</span>
              @endif
            </td>
            <td>
              <div class="act-row">
                @if(! auth()->user()->branch_id)
                <button type="button" class="act-btn" title="Edit Branch" aria-label="Edit Branch" onclick='openBranchModal(@json($payload))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                @endif
                <button type="button" class="act-btn" title="{{ $b->is_closed ? 'Reopen / Edit Reason' : 'Close Branch' }}" aria-label="{{ $b->is_closed ? 'Reopen Branch' : 'Close Branch' }}" onclick='openCloseBranchModal(@json($payload))'>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </button>
                <a href="{{ route('branches.show', $b->id) }}" class="act-btn" title="Branch Analytics" aria-label="Branch Analytics">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19V5M4 19h16M8 15v-4M13 15V8M18 15v-6"/></svg>
                </a>
                @if(! auth()->user()->branch_id)
                <button type="button" class="act-btn danger" title="Delete Branch" aria-label="Delete Branch" onclick="deleteBranch({{ $b->id }})">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                </button>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted" style="text-align:center;padding:28px">No branches found.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="branchModal" hidden>
  <div class="modal-h"><h3 id="branchModalTitle">Add Branch</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="branchForm">
    @csrf
    <input type="hidden" name="edit_id" id="branchEditId">
    <input type="hidden" name="user_id" id="branchUserId">
    <div class="modal-b">
      <div class="field"><label>Branch Name</label><input class="inp" id="bName" name="name" required placeholder="e.g. DHA Phase 6"></div>
      <div class="field">
        <label>City</label>
        <select class="inp" id="bCity" name="city_id" required>
          <option value="">Select City</option>
          @foreach($cities as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
        </select>
      </div>
      <div class="field">
        <label>Areas (Ctrl/Cmd + click for multiple)</label>
        <select class="inp" id="bAreas" name="area_id[]" multiple required style="min-height:110px">
          @foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
        </select>
      </div>
      <div class="field"><label>Address</label><input class="inp" id="bLocation" name="location" placeholder="Street / Block"></div>
      <div class="field"><label>Phone</label><input class="inp" id="bPhone" name="phone" placeholder="03XX XXXXXXX"></div>
      <div class="grid g2">
        <div class="field"><label for="bOpenTime">Opening Time (Default 7:00 PM)</label><input class="inp" id="bOpenTime" name="opening_time" type="time" value="19:00" required></div>
        <div class="field"><label for="bCloseTime">Closing Time (Default 2:00 AM)</label><input class="inp" id="bCloseTime" name="closing_time" type="time" value="02:00" required></div>
      </div>
      <div class="field">
        <label for="bExtraFee">Far-Away Extra Delivery Fee (Rs.)</label>
        <input class="inp" id="bExtraFee" name="extra_delivery_fee" type="number" min="0" value="0" placeholder="e.g. 150 (added if customer area is outside this branch)">
      </div>
      <div class="field"><label>Manager Email</label><input class="inp" id="bEmail" name="email" type="email" required placeholder="manager@thestoveclub.com.pk"></div>
      <div class="field"><label id="bPassLbl">Manager Password</label><input class="inp" id="bPassword" name="password" type="password" minlength="6" placeholder="Min 6 characters"></div>
      <div class="field">
        <label class="check"><input type="checkbox" id="bIsClosed" name="is_closed" value="1"> Temporarily Close Branch</label>
      </div>
      <div class="field" id="bReasonWrap" style="display:none">
        <label>Close Reason (shown to customers)</label>
        <textarea class="inp" id="bCloseReason" name="close_reason" rows="2" placeholder="e.g. Closed for maintenance until tomorrow"></textarea>
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Save Branch</button>
    </div>
  </form>
</div>

<div class="modal" data-modal="closeBranchModal" hidden>
  <div class="modal-h"><h3 id="cbTitle">Branch Status</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="closeBranchForm">
    @csrf
    <input type="hidden" id="cbBranchId">
    <div class="modal-b">
      <div class="field">
        <label class="check"><input type="checkbox" id="cbIsClosed"> Close this branch for customers</label>
      </div>
      <div class="field">
        <label for="cbReason">Reason for Users</label>
        <textarea class="inp" id="cbReason" rows="3" placeholder="e.g. Kitchen maintenance / Holiday — reopening at 7:00 PM"></textarea>
      </div>
    </div>
    <div class="modal-f">
      <button type="button" class="btn btn-line" data-close>Cancel</button>
      <button type="submit" class="btn btn-gold">Update Status</button>
    </div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  const bIsClosed = document.getElementById('bIsClosed');
  const bReasonWrap = document.getElementById('bReasonWrap');
  bIsClosed.addEventListener('change', () => { bReasonWrap.style.display = bIsClosed.checked ? '' : 'none'; });

  window.openBranchModal = function(b){
    document.getElementById('branchForm').reset();
    document.getElementById('branchEditId').value = b ? b.id : '';
    document.getElementById('branchUserId').value = b ? b.user_id : '';
    document.getElementById('bName').value = b ? b.name : '';
    document.getElementById('bCity').value = b ? b.city_id : '';
    document.getElementById('bLocation').value = b ? b.location : '';
    document.getElementById('bPhone').value = b ? b.phone : '';
    document.getElementById('bOpenTime').value = b ? (b.opening_time || '19:00') : '19:00';
    document.getElementById('bCloseTime').value = b ? (b.closing_time || '02:00') : '02:00';
    document.getElementById('bExtraFee').value = b ? (b.extra_delivery_fee ?? 0) : 0;
    document.getElementById('bEmail').value = b ? b.email : '';
    document.getElementById('bPassword').required = !b;
    document.getElementById('bPassLbl').textContent = b ? 'Manager Password (leave blank to keep current)' : 'Manager Password';
    document.getElementById('branchModalTitle').textContent = b ? 'Edit Branch' : 'Add Branch';

    const sel = document.getElementById('bAreas');
    const selectedAreas = b ? (b.areas || []) : [];
    Array.from(sel.options).forEach(opt => {
      opt.selected = selectedAreas.includes(parseInt(opt.value, 10));
    });

    bIsClosed.checked = b ? !!b.is_closed : false;
    document.getElementById('bCloseReason').value = b ? (b.close_reason || '') : '';
    bReasonWrap.style.display = bIsClosed.checked ? '' : 'none';

    openAdminModal('branchModal');
  };

  window.openCloseBranchModal = function(b){
    document.getElementById('cbBranchId').value = b.id;
    document.getElementById('cbTitle').textContent = 'Branch Status: ' + b.name;
    document.getElementById('cbIsClosed').checked = !!b.is_closed;
    document.getElementById('cbReason').value = b.close_reason || '';
    openAdminModal('closeBranchModal');
  };

  document.getElementById('branchForm').addEventListener('submit', function(e){
    e.preventDefault();
    $.post("{{ route('store.Branch') }}", $(this).serialize(), function(res){
      if (res.errors) { toast(Object.values(res.errors)[0][0], 'err'); return; }
      location.reload();
    }).fail(showFailure);
  });

  document.getElementById('closeBranchForm').addEventListener('submit', function(e){
    e.preventDefault();
    const id = document.getElementById('cbBranchId').value;
    const isClosed = document.getElementById('cbIsClosed').checked ? 1 : 0;
    const reason = document.getElementById('cbReason').value.trim();
    if (isClosed && !reason) {
      toast('Please enter a reason for closing this branch.', 'err');
      return;
    }
    $.post("{{ url('branches') }}/" + id + "/toggle-close", {
      _token: document.querySelector('meta[name="csrf-token"]').content,
      is_closed: isClosed,
      close_reason: reason
    }, function(res){
      toast(res.message || 'Updated');
      location.reload();
    }).fail(showFailure);
  });

  window.deleteBranch = id => adminDelete("{{ url('branches/delete') }}/" + id, 'Remove this branch? Its staff can no longer sign in. Orders and reports are kept.');
})();
</script>
@endpush
