@extends('layouts.app')

@section('content')
        <!--**********************************
    Sidebar end
***********************************-->
        <!--**********************************
	Content body start
***********************************-->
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
                                {{-- <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal"
                                    data-bs-target="#exampleModalpopover">Create</button> --}}
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example3" class="display text-center     " >
                                        <thead>
                                            <tr>
                                                <th>id</th>
                                                <th>Name</th>
                                                {{-- <th>permission</th> --}}
                                                <th>Assign Permission</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            {{-- <td><img class="rounded-circle" width="35"
                                                    src="public/assets/images/profile/small/pic1.jpg" alt=""></td> --}}
                                            @foreach($Role as $item)
                                            <tr>
                                                <td class="id">{{ $item->id }}</td>
                                                <td class="name">{{ $item->name }}</td>
                                                {{-- <td class="name">{{ $item->permissions->name }}</td> --}}
                                                <td>
                                                    <div class=" text-center">
                                                        {{-- <a href="#"
                                                            class="btn btn-primary m-auto shadow btn-xs sharp me-1 edit-btn"
                                                            data-url="{{ route('store.Role') }}"><i
                                                                class="fa fa-pencil"></i></a>
                                                        <a href="#" class="btn btn-danger shadow btn-xs sharp"
                                                            data-url="{{ route('delete.Role', $item->id) }}"
                                                            data-msg="Are you sure you want to delete this District"
                                                            data-method="get" onclick="logoutAndDeleteFunction(this)"><i
                                                                class="fa fa-trash"></i></a> --}}
                                                                 {{-- <a href="{{ route('role.permission.page',$item->id) }}" class=" text-center btn btn-sm bg-danger ">
                                                                    <i
                                                                class="fa fa-pencil"></i>
                                                                </a> --}}
      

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
        <!--**********************************
	Content body end
***********************************-->
        <!--**********************************
    Footer start
***********************************-->
@endsection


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
    
