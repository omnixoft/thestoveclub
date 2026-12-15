@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">

            {{-- Waiter Modal --}}
            <div class="modal fade" id="waiterModal">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Waiter</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form class="myform" action="{{ route('waiter.store') }}" method="POST">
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

            {{-- Waiter Table --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Waiters</h4>
                        <button class="btn btn-primary" onclick="resetWaiterForm()">Create Waiter</button>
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
                                    @foreach($waiters as $waiter)
                                    <tr>
                                        <td>{{ $waiter->id }}</td>
                                        <td>{{ $waiter->user->name }}</td>
                                        <td>{{ $waiter->user->email }}</td>
                                        <td>{{ $waiter->phone }}</td>
                                        <td>
                                            <span class="badge {{ $waiter->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($waiter->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)"
                                                class="btn btn-primary btn-xs edit-waiter"
                                                data-id="{{ $waiter->id }}"
                                                data-name="{{ $waiter->user->name }}"
                                                data-email="{{ $waiter->user->email }}"
                                                data-phone="{{ $waiter->phone }}"
                                                data-cnic="{{ $waiter->cnic }}"
                                                data-address="{{ $waiter->address }}">
                                                <i class="fa fa-pencil"></i>
                                            </a>

                                            <a href="javascript:void(0)"
                                               class="btn btn-danger btn-xs"
                                               data-url="{{ route('waiter.delete', $waiter->id) }}"
                                               data-msg="Are you sure you want to delete this waiter?"
                                               onclick="logoutAndDeleteFunction(this)"
                                                      data-method="GET" >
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

    // Waiter form submit (create/edit)
    $(document).on('submit', '.myform', function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let url = $(this).attr('action');

        $(this).find(':submit').attr('disabled', true).text('Processing...');
        myAjax(url, formData, 'POST');
    });

    // Edit button click
    $(document).on('click', '.edit-waiter', function () {
        $('#edit_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        $('#cnic').val($(this).data('cnic'));
        $('#address').val($(this).data('address'));

        $('.modal-title').text('Edit Waiter');
        $('#waiterModal').modal('show');
    });
});

// Reset form to create new waiter
function resetWaiterForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $('.modal-title').text('Create Waiter');
    $('#waiterModal').modal('show');
}
</script>
@endsection
