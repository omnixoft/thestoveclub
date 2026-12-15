@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">

            {{-- Cashier Modal --}}
            <div class="modal fade" id="cashierModal">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Cashier</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form class="myform" action="{{ route('cashier.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="edit_id" id="edit_id">
                            <input type="hidden" name="user_id_hidden" id="user_id_hidden">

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
                                        <label>Mobile *</label>
                                        <input type="text" name="mobile" id="mobile" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Employee ID</label>
                                        <input type="text" name="employee_id" id="employee_id" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Shift</label>
                                        <select name="shift" id="shift" class="form-control">
                                            <option value="Day">Day</option>
                                            <option value="Night">Night</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>CNIC</label>
                                        <input type="text" name="cnic" id="cnic" class="form-control">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label>Address</label>
                                        <textarea name="address" id="address" class="form-control"></textarea>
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

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Cashiers</h4>
                        <button class="btn btn-primary" onclick="resetCashierForm()">+ New Cashier</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>Emp ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Shift</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cashiers as $c)
                                    <tr>
                                        <td>{{ $c->employee_id }}</td>
                                        <td>{{ $c->user->name }}</td>
                                        <td>{{ $c->user->email }}</td>
                                        <td>{{ $c->shift }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-cashier" 
                                                data-id="{{ $c->id }}"
                                                data-userid="{{ $c->user_id }}"
                                                data-name="{{ $c->user->name }}"
                                                data-email="{{ $c->user->email }}"
                                                data-mobile="{{ $c->mobile }}"
                                                data-empid="{{ $c->employee_id }}"
                                                data-shift="{{ $c->shift }}"
                                                data-cnic="{{ $c->cnic }}"
                                                data-address="{{ $c->address }}">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <a href="javascript:void(0)" class="btn btn-danger btn-xs" 
                                               data-url="{{ route('cashier.delete', $c->id) }}" 
                                               onclick="logoutAndDeleteFunction(this)">
                                                <i class="fa fa-trash"></i>
                                            </a>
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

    $(document).on('click', '.edit-cashier', function () {
        $('#edit_id').val($(this).data('id'));
        $('#user_id_hidden').val($(this).data('userid'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#mobile').val($(this).data('mobile'));
        $('#employee_id').val($(this).data('empid'));
        $('#shift').val($(this).data('shift'));
        $('#cnic').val($(this).data('cnic'));
        $('#address').val($(this).data('address'));

        $('.modal-title').text('Edit Cashier');
        $('#cashierModal').modal('show');
    });
});

function resetCashierForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $('#user_id_hidden').val('');
    $('.modal-title').text('Create Cashier');
    $('#cashierModal').modal('show');
}
</script>
@endsection