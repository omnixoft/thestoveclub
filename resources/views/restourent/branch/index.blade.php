@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0" style="font-weight: 700; color: #333;">Branches & Managers</h4>
                            <p class="text-muted mb-0 small">Manage your restaurant branches and assign managers</p>
                        </div>
                        <button class="btn btn-primary btn-rounded shadow-sm" onclick="resetBranchForm()">
                            <i class="fa fa-plus-circle me-1"></i> Add New Branch
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover text-center" style="vertical-align: middle;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Branch Details</th>
                                        <th class="border-0">Location Info</th>
                                        <th class="border-0">Contact</th>
                                        <th class="border-0">Manager</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($branches as $b)
                                    <tr>
                                        <td class="text-start">
                                            <div class="d-flex align-items-center">
                                                <div class="branch-icon bg-primary-light text-primary me-3 text-center" style="width: 40px; height: 40px; border-radius: 10px; line-height: 40px;">
                                                    <i class="fa fa-building"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $b->name }}</h6>
                                                    <small class="text-muted">ID: #{{ substr($b->id, 0, 8) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-start">
                                            <span class="badge bg-outline-primary text-dark mb-1">{{ $b->city->name ?? 'N/A' }}</span> <br>
                                            <small class="text-muted d-block" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                @php
                                                    $areaIds = is_array($b->area_id) ? $b->area_id : json_decode($b->area_id, true);
                                                    $areaNames = \App\Models\Area::whereIn('id', $areaIds ?? [])->pluck('name')->toArray();
                                                @endphp
                                                <i class="fa fa-map-marker-alt text-danger me-1"></i> 
                                                {{ !empty($areaNames) ? implode(', ', $areaNames) : 'No Area Selected' }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="fw-normal">{{ $b->phone }}</div>
                                            <small class="text-muted">{{ $b->location }}</small>
                                        </td>
                                        <td>
                                            <div class="badge  text-dark fw-normal border">
                                                <i class="fa fa-user-tie me-1 text-primary"></i>
                                                {{ $b->users->first()->email ?? 'No Manager' }}
                                            </div>
                                        </td>
                                        <td>
                                            @php $userStatus = $b->users->first()->status ?? 'deactive'; @endphp
                                            <div class="form-check form-switch d-inline-block">
                                                <span class="badge {{ $userStatus == 'active' ? 'badge-success' : 'badge-danger' }} badge-pill">
                                                    {{ ucfirst($userStatus) }}
                                                </span>
                                            </div>
                                        </td>
                                   <td>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('branches.show', $b->id) }}" 
           class="btn btn-sm btn-light-primary shadow-none" 
           title="View Stats">
            <i class="fa fa-eye text-primary"></i>
        </a>

        <a href="javascript:void(0)" 
           class="btn btn-sm btn-light-info shadow-none edit-btn"
           data-id="{{ $b->id }}" 
           data-name="{{ $b->name }}"
           data-city="{{ $b->city_id }}"
           data-areas="{{ $b->area_id }}"
           data-userid="{{ $b->users->first()->id ?? '' }}"
           data-email="{{ $b->users->first()->email ?? '' }}"
           data-phone="{{ $b->phone }}"
           data-location="{{ $b->location }}"
           data-status="{{ $b->users->first()->status ?? 'active' }}"
           title="Edit Branch">
            <i class="fa fa-edit text-info"></i>
        </a>

        <!--<a href="javascript:void(0)" -->
        <!--   class="btn btn-sm btn-light-danger shadow-none"-->
        <!--   data-url="{{ route('delete.Branch',$b->id) }}"-->
        <!--   data-method="GET" -->
        <!--   data-msg="Are you sure you want to delete this branch?" -->
        <!--   onclick="logoutAndDeleteFunction(this)"-->
        <!--   title="Delete Branch">-->
        <!--    <i class="fa fa-trash text-danger"></i>-->
        <!--</a>-->
    </div>
</td>

<style>
    /* Buttons ko thora clean aur subtle look dene ke liye */
    .btn-light-primary { background: #eef2ff; border: none; }
    .btn-light-info { background: #e0f7fa; border: none; }
    .btn-light-danger { background: #fff5f5; border: none; }
    .gap-2 { gap: 0.5rem; }
</style>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">
                            <div class="text-muted small">
                                Showing <strong>{{ $branches->firstItem() }}</strong> to <strong>{{ $branches->lastItem() }}</strong> of {{ $branches->total() }} branches
                            </div>
                            <div>
                                {{ $branches->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="branchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="myform" action="{{ route('store.Branch') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header  text-white">
                    <h5 class="modal-title text-white"><i class="fa fa-store me-2"></i> Branch & Login Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <input type="hidden" name="user_id" id="user_id">

                    <div class="section-title mb-3">
                        <h6 class="text-primary fw-bold">1. Branch Information</h6>
                        <hr class="mt-1">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Branch Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Gulshan Branch" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Contact Number</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="03XXXXXXXXX" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Detailed Address</label>
                            <input type="text" name="location" id="location" class="form-control" placeholder="Shop #, Street, Main Road" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Select City</label>
                            <select name="city_id" id="city_id" class="form-select border" required onchange="getAreas(this.value)">
                                <option value="">Choose City...</option>
                                @foreach($cities as $c) 
                                    <option value="{{ $c->id }}">{{ $c->name }}</option> 
                                @endforeach
                            </select>
                        </div>
                     <div class="col-md-6 mb-3">
    <div class="d-flex justify-content-between">
        <label class="form-label fw-bold">Service Areas</label>
        <a href="javascript:void(0)" id="select-all-areas" class="small fw-bold" style="text-decoration: none;">Select All</a>
    </div>
    <select class="multi-select" name="area_id[]" id="area_id" multiple="multiple">
        {{-- Areas AJAX --}}
    </select>
</div>
                    </div>

                    <div class="section-title mt-4 mb-3">
                        <h6 class="text-primary fw-bold">2. Manager Credentials</h6>
                        <hr class="mt-1">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email / Username</label>
                            <div class="input-group">
                                <span class="input-group-text  text-dark"><i class="fa fa-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control" placeholder="manager@example.com" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Manager Status</label>
                            <select name="status" id="status" class="form-select border">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text  text-dark"><i class="fa fa-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••">
                            </div>
                            <small class="text-muted"><i class="fa fa-info-circle me-1"></i> Leave blank to keep existing password during edit.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer  p-3">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Save Branch Data</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* Premium UI Tweaks */
    .bg-primary-light { background-color: rgba(67, 97, 238, 0.1); }
    .badge-pill { border-radius: 50px; padding: 5px 12px; font-weight: 500; }
    .btn-rounded { border-radius: 50px; padding: 8px 20px; }
    .form-control:focus, .form-select:focus { border-color: #4361ee; box-shadow: none; }
    .dropdown-item { padding: 10px 20px; font-size: 14px; transition: all 0.2s; }
    .dropdown-item:hover { background-color: #f8f9fa; color: #4361ee; }
    .modal-header .btn-close { filter: brightness(0) invert(1); }
 /* Select2 selection area ko scrollable banane ke liye */
.select2-container--default .select2-selection--multiple {
    max-height: 100px; /* Aap apni marzi se height set kar sakte hain */
    overflow-y: auto;
    border: 1px solid #ced4da;
}

/* Dropdown list ki height control karne ke liye */
.select2-container--default .select2-results > .select2-results__options {
    max-height: 200px;
    overflow-y: auto;
}
</style>
@endsection

@section('scripts')
{{-- JavaScript Logic Remains Exactly the Same as requested --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Select2 Initialization (Already in your code)
    if($('.multi-select').length > 0){
        $('.multi-select').select2({
            placeholder: "Select Areas",
            allowClear: true,
            width: '100%',
            dropdownParent: $('#branchModal') 
        });
    }

    // --- Select All Logic ---
    $("#select-all-areas").click(function(){
        $("#area_id > option").prop("selected", true);
        $("#area_id").trigger("change");
    });
});

function getAreas(cityId, selectedAreas = []) {
    if (!cityId) {
        $('#area_id').empty().trigger('change');
        return;
    }
    $.get("{{ url('get-areas-by-city') }}/" + cityId, function(data) {
        let areaDropdown = $('#area_id');
        areaDropdown.empty(); 
        $.each(data, function(index, area) {
            let isSelected = false;
            if (Array.isArray(selectedAreas)) {
                isSelected = selectedAreas.includes(area.id) || selectedAreas.includes(area.id.toString());
            }
            let option = new Option(area.name, area.id, isSelected, isSelected);
            areaDropdown.append(option);
        });
        areaDropdown.trigger('change');
    });
}

$(document).on('click', '.edit-btn', function() {
    let btn = $(this);
    $('#edit_id').val(btn.data('id'));
    $('#user_id').val(btn.data('userid'));
    $('#name').val(btn.data('name'));
    $('#email').val(btn.data('email'));
    $('#phone').val(btn.data('phone'));
    $('#location').val(btn.data('location'));
    $('#status').val(btn.data('status')); 
    
    let cityId = btn.data('city');
    $('#city_id').val(cityId);

    let areas = btn.data('areas'); 
    if(typeof areas === 'string') {
        try { areas = JSON.parse(areas); } catch(e) { areas = []; }
    }
    getAreas(cityId, areas);
    $('#branchModal').modal('show');
});

$(document).on('submit', '.myform', function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    var url = $(this).attr('action');
    $(this).find(':submit').attr('disabled', true).text('Processing...');
    myAjax(url, formdata, 'POST'); 
});

function resetBranchForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $('#user_id').val('');
    $('#area_id').val(null).trigger('change'); 
    $('#branchModal').modal('show');
}
</script>
@endsection