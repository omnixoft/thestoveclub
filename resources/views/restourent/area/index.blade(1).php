@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            
            <div class="modal fade" id="areaModal">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Area</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('store.Area') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                
                                <div class="mb-3">
                                    <label class="form-label">Select City <span class="text-danger">*</span></label>
                                    <select name="city_id" id="city_id" class="form-control" required>
                                        <option value="">-- Select City --</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Area Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" id="area_name" placeholder="Enter area name" required />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Areas</h4>
                        <button type="button" class="btn btn-primary mb-2" onclick="resetAreaForm()">Create Area</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>City</th>
                                        <th>Area Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($areas as $area)
                                    <tr>
                                        <td>{{ $area->id }}</td>
                                        <td><span class="badge badge-info">{{ $area->city->name ?? 'N/A' }}</span></td>
                                        <td>{{ $area->name }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="javascript:void(0)" class="btn btn-primary shadow btn-xs sharp me-1 edit-area-btn"
                                                   data-id="{{ $area->id }}"
                                                   data-city="{{ $area->city_id }}"
                                                   data-name="{{ $area->name }}">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-danger shadow btn-xs sharp"
                                                   data-url="{{ route('delete.Area', $area->id) }}"
                                                   data-msg="Are you sure you want to delete this area?"
                                                          data-method="GET" 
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
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
    $(document).ready(function() {
        $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            var url = $(this).attr('action');
            $(this).find(':submit').attr('disabled', true).text('Processing...');
            myAjax(url, formdata, 'POST'); 
        });

        $(document).on('click', '.edit-area-btn', function() {
            var id = $(this).data('id');
            var city_id = $(this).data('city');
            var name = $(this).data('name');

            $('#edit_id').val(id);
            $('#city_id').val(city_id);
            $('#area_name').val(name);

            $(".modal-title").text("Edit Area");
            $("#areaModal").modal("show");
        });
    });

    function resetAreaForm() {
        $('.myform')[0].reset();
        $('#edit_id').val('');
        $(".modal-title").text("Create Area");
        $("#areaModal").modal("show");
    }
</script>
@endsection