@extends('layouts.app')

@section('content')

    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">
            <div class="row">
                <!-- Button trigger modal -->

                <!-- Modal -->
                <div class="modal fade" id="exampleModalpopover">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Roles</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="myform" action="{{ route('store.Role') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="edit_id" id="id" />
                                    <div class="mb-3">
                                        <label for="title" class="form-label"> Name</label>
                                        <input type="text" name="name" class="form-control" id="name" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="title" class="form-label"> Roles</label>
                                        <select name="condition_dashboards">
                                            <option value="1">Super admin</option>
                                            <option value="2">Restaurant</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                    <input type="submit" class="btn btn-success save-btn">
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Roles </h4>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example3" class="display text-center     " >
                                    <thead>
                                        <tr>
                                            <th>id</th>
                                            <th>Name</th>

                                            <th>Assign Permission</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($Role as $item)
                                            <tr>
                                                <td class="id">{{ $item->id }}</td>
                                                <td class="name">{{ $item->name }}</td>

                                                <td>
                                                    <div class=" text-center">

                                                        <a href="{{ route('role.permission.page',$item->id) }}"
                                                                class="btn btn-primary m-auto shadow btn-xs sharp me-1 edit-btn"
                                                                ><i
                                                                    class="fa fa-pencil"></i></a>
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

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
        // Form Submit with AJAX
    $(document).on('submit', '.myform', function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        var url = $(this).attr('action');
        var method = $(this).attr('method');
        $(this).find(':submit').attr('disabled', true);
        myAjax(url, formdata, method); // your existing ajax helper
    });

    // Edit Button Click
    $(document).on('click', '.edit-btn', function() {
        var tr = $(this).closest("tr");
        var id = tr.find(".id").text();
        var name = tr.find(".name").text();

        // Open Modal
        $("#exampleModalpopover").modal("show");

        // Set input values
        $('#id').val(id);
        $('#name').val(name);

        // Change modal title
        $("#exampleModalpopover .modal-title").text("Edit Role");
    });

    // Create Button Click
    $(document).on('click', '[data-bs-target="#exampleModalpopover"]', function() {
        // Clear form
        $('#id').val('');
        $('#name').val('');
        $("#exampleModalpopover .modal-title").text("Create Role");
    });
</script>
@endsection
