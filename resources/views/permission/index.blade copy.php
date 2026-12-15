@extends('layouts.app')

@section('content')
<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">
        <div class="row">

            <!-- Permission Modal -->
            <div class="modal fade" id="permissionModal">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Permission</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form class="permissionForm" action="{{ route('store.permission') }}" method="POST">
                                @csrf
                                <input type="hidden" name="edit_id" id="edit_id" />
                                <div class="mb-3">
                                    <label for="name" class="form-label">Permission Name</label>
                                    <input type="text" name="name" class="form-control" id="name" />
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" class="btn btn-success save-btn">
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Permissions Table -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Permissions</h4>
                        <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal"
                            data-bs-target="#permissionModal">Create</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="permissionTable" class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $item)
                                    <tr>
                                        <td class="id">{{ $item->id }}</td>
                                        <td class="name">{{ $item->name }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#"
                                                   class="btn btn-primary shadow btn-xs sharp me-1 edit-btn"
                                                   data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                                   data-bs-toggle="modal" data-bs-target="#permissionModal">
                                                   <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="#"
                                                   class="btn btn-danger shadow btn-xs sharp"
                                                   data-url="{{ route('delete.permission', $item->id) }}"
                                                   onclick="logoutAndDeleteFunction(this)">
                                                   <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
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
<!--**********************************
    Content body end
***********************************-->
@endsection


<script>
    // Edit button fill modal
    $('.edit-btn').on('click', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        $('#edit_id').val(id);
        $('#name').val(name);
    });

    // Reset modal on close
    $('#permissionModal').on('hidden.bs.modal', function () {
        $('#edit_id').val('');
        $('#name').val('');
    });
</script>

