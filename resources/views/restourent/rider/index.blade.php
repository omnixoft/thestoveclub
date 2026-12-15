@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">

            {{-- Rider Modal --}}
            <div class="modal fade" id="riderModal">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Rider</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form class="myform" action="{{ route('rider.store') }}" method="POST">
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
                                        <label>CNIC</label>
                                        <input type="text" name="cnic" id="cnic" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Bike Number</label>
                                        <input type="text" name="bike_number" id="bike_number" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>License Number</label>
                                        <input type="text" name="license_number" id="license_number" class="form-control">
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

            {{-- Rider Table --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Riders</h4>
                        <button class="btn btn-primary" onclick="resetRiderForm()">Create Rider</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($riders as $rider)
                                    <tr>
                                        <td>{{ $rider->id }}</td>
                                        <td>{{ $rider->user->name }}</td>
                                        <td>{{ $rider->user->email }}</td>
                                        <td>{{ $rider->phone }}</td>
                                        <td>
                                            <span class="badge {{ $rider->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($rider->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)"
                                                class="btn btn-primary btn-xs edit-rider"
                                                data-id="{{ $rider->id }}"
                                                data-name="{{ $rider->user->name }}"
                                                data-email="{{ $rider->user->email }}"
                                                data-phone="{{ $rider->phone }}"
                                                data-cnic="{{ $rider->cnic }}"
                                                data-bike="{{ $rider->bike_number }}"
                                                data-license="{{ $rider->license_number }}"
                                                data-address="{{ $rider->address }}">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                               class="btn btn-danger btn-xs"
                                               data-url="{{ route('rider.delete', $rider->id) }}"
                                               data-msg="Are you sure you want to delete this rider?"
                                                      data-method="GET" 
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

    // Rider form submit (create/edit)
    $(document).on('submit', '.myform', function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let url = $(this).attr('action');

        $(this).find(':submit').attr('disabled', true).text('Processing...');
        myAjax(url, formData, 'POST');
    });

    // Edit button click
    $(document).on('click', '.edit-rider', function () {
        $('#edit_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        $('#cnic').val($(this).data('cnic'));
        $('#bike_number').val($(this).data('bike'));
        $('#license_number').val($(this).data('license'));
        $('#address').val($(this).data('address'));

        $('.modal-title').text('Edit Rider');
        $('#riderModal').modal('show');
    });
});

// Reset form to create new rider
function resetRiderForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $('.modal-title').text('Create Rider');
    $('#riderModal').modal('show');
}
</script>
@endsection
