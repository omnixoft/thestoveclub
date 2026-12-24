@extends('layouts.admin_new')

@section('title', 'Staff')
@section('page-title', 'Staff')
@section('page-subtitle', $Staff->where('status', 'active')->count() . ' active')

@section('content')
<div class="page-head">
  <div><h2>Staff</h2><p>Kitchen, waiters and riders sign in to the staff app. Cashiers can also use the web counter.</p></div>
  <div class="sp"><button type="button" class="btn btn-gold" onclick="openStaffModal()">+ Add staff</button></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Name</th><th>Role</th>@if($branches->isNotEmpty())<th>Branch</th>@endif<th>Phone</th><th>Shift</th><th>Salary</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($Staff as $item)
          @php
            $role = $item->user->getRoleNames()->first();
            $details = $item->only(['id', 'branch_id', 'phone', 'cnic', 'address', 'shift', 'status', 'bike_number', 'license_number', 'specialization'])
              + $item->user->only(['name', 'email', 'salary_type', 'salary_amount'])
              + ['role' => $role, 'shift_start_time' => substr((string) $item->user->shift_start_time, 0, 5), 'shift_end_time' => substr((string) $item->user->shift_end_time, 0, 5)];
          @endphp
          <tr>
            <td><div><strong>{{ $item->user->name }}</strong><br><small class="muted">{{ $item->user->email }}</small></div></td>
            <td>{{ ucfirst(str_replace(['branch-', '-'], ['', ' '], $role ?? 'none')) }}</td>
            @if($branches->isNotEmpty())<td>{{ $item->branch?->name ?? 'Removed branch' }}</td>@endif
            <td>{{ $item->phone ?: '-' }}</td>
            <td class="nowrap">{{ $details['shift_start_time'] ? $details['shift_start_time'].' to '.$details['shift_end_time'] : ucfirst($item->shift ?? '-') }}</td>
            <td>{{ (float) $item->user->salary_amount ? 'Rs. '.number_format((float) $item->user->salary_amount).' '.$item->user->salary_type : 'Not set' }}</td>
            <td><span class="badge {{ $item->status === 'active' ? 'b-delivered' : 'b-cancelled' }}">{{ ucfirst($item->status) }}</span></td>
            <td>
              <div class="row-actions">
                <button type="button" class="btn btn-line btn-sm" onclick='openStaffModal(@json($details))'>Edit</button>
                @if($item->status === 'active')
                  <button type="button" class="btn btn-ghost btn-sm" style="color:var(--red)" onclick="adminDelete('{{ route('delete.Staff', $item->id) }}', 'Switch off this login? Attendance and order history are kept.')">Deactivate</button>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="muted">No staff yet. Add the first person.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal wide" data-modal="staffModal" hidden>
  <div class="modal-h"><h3 id="staffModalTitle">Add staff</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="staffForm" action="{{ route('store.Staff') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="edit_id">
    <div class="modal-b">
      @if($branches->isNotEmpty())
        <div class="field">
          <label for="staffBranch">Branch</label>
          <select class="inp" id="staffBranch" name="branch_id" required>
            @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
          </select>
        </div>
      @endif
      <div class="grid g2" style="gap:0 16px">
        <div class="field"><label for="sName">Full name</label><input class="inp" id="sName" name="name" required maxlength="255"></div>
        <div class="field"><label for="sEmail">Email</label><input class="inp" id="sEmail" name="email" type="email" required></div>
        <div class="field"><label for="sPassword">Password</label><input class="inp" id="sPassword" name="password" type="password" minlength="8" autocomplete="new-password"><small class="muted" id="sPasswordHint"></small></div>
        <div class="field">
          <label for="sRole">Role</label>
          <select class="inp" id="sRole" name="role" required>
            <option value="">Choose a role</option>
            @foreach($roles as $role)<option value="{{ $role->name }}">{{ ucfirst(str_replace(['branch-', '-'], ['', ' '], $role->name)) }}</option>@endforeach
          </select>
        </div>
        <div class="field"><label for="sPhone">Phone</label><input class="inp" id="sPhone" name="phone" type="tel" maxlength="30"></div>
        <div class="field"><label for="sStatus">Status</label><select class="inp" id="sStatus" name="status"><option value="active">Active</option><option value="inactive">Inactive (cannot sign in)</option></select></div>
        <div class="field"><label for="sSalary">Salary (Rs.)</label><input class="inp" id="sSalary" name="salary_amount" type="number" min="0" step="0.01"></div>
        <div class="field"><label for="sSalaryType">Salary is per</label><select class="inp" id="sSalaryType" name="salary_type"><option value="monthly">Month</option><option value="daily">Day worked</option><option value="hourly">Hour worked</option></select></div>
        <div class="field"><label for="sStart">Shift starts</label><input class="inp" id="sStart" name="shift_start_time" type="time"></div>
        <div class="field"><label for="sEnd">Shift ends</label><input class="inp" id="sEnd" name="shift_end_time" type="time"></div>
        <div class="field"><label for="sCnic">CNIC number</label><input class="inp" id="sCnic" name="cnic" placeholder="42101-XXXXXXX-X"></div>
        <div class="field"><label for="sAddress">Address</label><input class="inp" id="sAddress" name="address"></div>
        <div class="field"><label for="sFront">CNIC front photo</label><input class="inp" id="sFront" name="cnic_front" type="file" accept="image/*"></div>
        <div class="field"><label for="sBack">CNIC back photo</label><input class="inp" id="sBack" name="cnic_back" type="file" accept="image/*"></div>
        <div class="field" data-for="rider"><label for="sBike">Bike number</label><input class="inp" id="sBike" name="bike_number"></div>
        <div class="field" data-for="rider"><label for="sLicense">License number</label><input class="inp" id="sLicense" name="license_number"></div>
        <div class="field" data-for="branch-kitchen"><label for="sSkill">Specialization</label><input class="inp" id="sSkill" name="specialization" placeholder="e.g. BBQ, karahi"></div>
      </div>
      <input type="hidden" name="shift">
    </div>
    <div class="modal-f"><button type="button" class="btn btn-line" data-close>Cancel</button><button type="submit" class="btn btn-gold">Save staff</button></div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  const form = document.getElementById('staffForm');
  const showRoleFields = () => form.querySelectorAll('[data-for]').forEach(f => { f.hidden = f.dataset.for !== form.role.value; });
  form.role.addEventListener('change', showRoleFields);

  window.openStaffModal = function(s){
    form.reset();
    for (const [key, value] of Object.entries(s ?? {})) {
      const input = form.elements[key];
      if (input && key !== 'id') input.value = value ?? '';
    }
    form.edit_id.value = s?.id ?? '';
    if (!s) form.shift.value = '';
    form.password.required = !s;
    document.getElementById('sPasswordHint').textContent = s ? 'Leave empty to keep the current one.' : 'At least 8 characters.';
    document.getElementById('staffModalTitle').textContent = s ? 'Edit ' + s.name : 'Add staff';
    showRoleFields();
    openAdminModal('staffModal');
  };
  document.getElementById('staffForm').addEventListener('submit', function(e){
    e.preventDefault();
    const btn = this.querySelector('[type=submit]');
    btn.disabled = true;
    $.ajax({ url: this.action, method: 'POST', data: new FormData(this), processData: false, contentType: false })
      .done(res => res.errors ? toast(Object.values(res.errors)[0][0], 'err') : location.reload())
      .fail(showFailure)
      .always(() => { btn.disabled = false; });
  });
})();
</script>
@endpush
