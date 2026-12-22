@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">

                {{-- Table Modal --}}
                <div class="modal fade" id="tableModal">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Create Table</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <form class="myform" action="{{ route('table.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="edit_id" id="edit_id">

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Table Name *</label>
                                        <input type="text" name="table_name" id="table_name" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>No of Seats</label>
                                        <input type="number" name="seats" id="seats" class="form-control">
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

                {{-- Table Listing --}}
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title">Branch Tables</h4>
                            <button class="btn btn-primary" onclick="resetTableForm()">Create Table</button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped display text-center" id="example" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Table</th>
                                            <th>Seats</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tables as $table)
                                            <tr>
                                                <td>{{ $table->id }}</td>
                                                <td>{{ $table->table_name }}</td>
                                                <td>{{ $table->seats }}</td>
                                                <td>
                                                    <span class="badge bg-success">{{ ucfirst($table->status) }}</span>
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0)"
                                                            class="btn btn-primary btn-xs edit-table"
                                                            data-id="{{ $table->id }}"
                                                            data-name="{{ $table->table_name }}"
                                                            data-seats="{{ $table->seats }}">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>

                                                    <a href="javascript:void(0)"
                                                            class="btn btn-danger btn-xs"
                                                            data-url="{{ route('table.delete',$table->id) }}"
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
        $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            var url = $(this).attr('action');
            $(this).find(':submit').attr('disabled', true).text('Processing...');
            myAjax(url, formdata, 'POST');
        });

        function resetTableForm(){
            $('.myform')[0].reset();
            $('#edit_id').val('');
            $('.modal-title').text('Create Table');
            $('#tableModal').modal('show');
        }

        $(document).on('click','.edit-table',function(){
            $('#edit_id').val($(this).data('id'));
            $('#table_name').val($(this).data('name'));
            $('#seats').val($(this).data('seats'));
            $('.modal-title').text('Edit Table');
            $('#tableModal').modal('show');
        });
    </script>
@endsection
