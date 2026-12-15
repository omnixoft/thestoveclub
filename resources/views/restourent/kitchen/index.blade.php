@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">

            {{-- Kitchen Staff Modal --}}
            <div class="modal fade" id="kitchenModal">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Kitchen Staff</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form class="myform" action="{{ route('kitchen-staff.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="edit_id" id="edit_id">

                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Name *</label>
                                        <input type="text" name="name" id="name" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Email *</label>
                                        <input type="email" name="email" id="email" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Phone *</label>
                                        <input type="text" name="phone" id="phone" class="form-control" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Shift</label>
                                        <select name="shift" id="shift" class="form-control">
                                            <option value="Day">Day</option>
                                            <option value="Night">Night</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label>Specialization (e.g. Italian, BBQ)</label>
                                        <input type="text" name="specialization" id="specialization" class="form-control">
                                    </div>
                                    
                                    <div id="password_section" class="col-md-6 mb-3">
                                        <label>Password *</label>
                                        <input type="password" name="password" id="password" class="form-control">
                                        <small class="text-muted">Leave blank if editing</small>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Kitchen Table --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Kitchen Staff</h4>
                        <button class="btn btn-primary" onclick="resetKitchenForm()">Add Staff</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Specialization</th>
                                        <th>Shift</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($staffs as $staff)
                                    <tr>
                                        <td>{{ $staff->id }}</td>
                                        <td>{{ $staff->user->name }}</td>
                                        <td>{{ $staff->user->email }}</td>
                                        <td>{{ $staff->specialization }}</td>
                                        <td>{{ $staff->shift }}</td>
                                        <td>
                                            <span class="badge {{ $staff->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($staff->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)"
                                                class="btn btn-primary btn-xs edit-kitchen"
                                                data-id="{{ $staff->id }}"
                                                data-name="{{ $staff->user->name }}"
                                                data-email="{{ $staff->user->email }}"
                                                data-phone="{{ $staff->phone }}"
                                                data-special="{{ $staff->specialization }}"
                                                data-shift="{{ $staff->shift }}">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            {{-- <a href="javascript:void(0)"
                                               class="btn btn-danger btn-xs"
                                               data-url="{{ route('kitchen-staff.delete', $staff->id) }}"
                                               data-msg="Delete this kitchen staff?"
                                               onclick="logoutAndDeleteFunction(this)">
                                                <i class="fa fa-trash"></i>
                                            </a> --}}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
$(document).ready(function () {
    $(document).on('submit', '.myform', function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let url = $(this).attr('action');
        $(this).find(':submit').attr('disabled', true).text('Processing...');
        myAjax(url, formData, 'POST');
    });

    $(document).on('click', '.edit-kitchen', function () {
        $('#edit_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        $('#specialization').val($(this).data('special'));
        $('#shift').val($(this).data('shift'));

        $('.modal-title').text('Edit Kitchen Staff');
        $('#kitchenModal').modal('show');
    });
});

function resetKitchenForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $('.modal-title').text('Add Kitchen Staff');
    $('#kitchenModal').modal('show');
}
</script>
@endsection