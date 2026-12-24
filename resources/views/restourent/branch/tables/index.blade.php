@extends('layouts.admin_new')

@section('title', 'Tables')
@section('page-title', 'Tables')
@section('page-subtitle', $tables->count() . ' tables')

@section('content')
<div class="page-head">
  <div><h2>Dine-in tables</h2><p>Waiters choose from these tables in the staff app.</p></div>
  <div class="sp"><button type="button" class="btn btn-gold" onclick="openTableModal()">+ Add table</button></div>
</div>

<div class="card pad">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Table</th>@if($branches->isNotEmpty())<th>Branch</th>@endif<th>Seats</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($tables as $table)
          @php $details = $table->only(['id', 'table_name', 'seats', 'branch_id']); @endphp
          <tr>
            <td><strong>{{ $table->table_name }}</strong></td>
            @if($branches->isNotEmpty())<td>{{ $branches->firstWhere('id', $table->branch_id)?->name }}</td>@endif
            <td>{{ $table->seats ?? '-' }}</td>
            <td><span class="badge {{ $table->status === 'available' ? 'b-delivered' : 'b-pending' }}">{{ ucfirst($table->status) }}</span></td>
            <td>
              <div class="row-actions">
                <button type="button" class="btn btn-line btn-sm" onclick='openTableModal(@json($details))'>Edit</button>
                <button type="button" class="btn btn-ghost btn-sm" style="color:var(--red)" onclick="adminDelete('{{ route('table.delete', $table->id) }}', 'Delete this table?')">Delete</button>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="muted">No tables yet. Add the first one.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('modals')
<div class="modal" data-modal="tableModal" hidden>
  <div class="modal-h"><h3 id="tableModalTitle">Add table</h3><button type="button" class="x" data-close>&times;</button></div>
  <form id="tableForm" action="{{ route('table.store') }}">
    @csrf
    <input type="hidden" name="edit_id" id="tableEditId">
    <div class="modal-b">
      @if($branches->isNotEmpty())
        <div class="field">
          <label for="tableBranch">Branch</label>
          <select class="inp" id="tableBranch" name="branch_id" required>
            @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
          </select>
        </div>
      @endif
      <div class="field"><label for="tableName">Table name</label><input class="inp" id="tableName" name="table_name" maxlength="50" required placeholder="e.g. Table 5"></div>
      <div class="field"><label for="tableSeats">Seats</label><input class="inp" id="tableSeats" name="seats" type="number" min="1" max="100"></div>
    </div>
    <div class="modal-f"><button type="button" class="btn btn-line" data-close>Cancel</button><button type="submit" class="btn btn-gold">Save table</button></div>
  </form>
</div>
@endpush

@push('scripts')
<script>
(function(){
  window.openTableModal = function(t){
    document.getElementById('tableForm').reset();
    document.getElementById('tableEditId').value = t?.id ?? '';
    document.getElementById('tableName').value = t?.table_name ?? '';
    document.getElementById('tableSeats').value = t?.seats ?? '';
    const branch = document.getElementById('tableBranch');
    if (branch) { branch.disabled = !!t; if (t) branch.value = t.branch_id; }
    document.getElementById('tableModalTitle').textContent = t ? 'Edit table' : 'Add table';
    openAdminModal('tableModal');
  };
  document.getElementById('tableForm').addEventListener('submit', function(e){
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
