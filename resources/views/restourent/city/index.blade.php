@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            
            <div class="modal fade" id="cityModal">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create City</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('store.City') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                
                                <div class="mb-3">
                                    <label class="form-label">City Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" id="city_name" placeholder="Enter city name" required />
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
                        <h4 class="card-title">Cities</h4>
                        <button type="button" class="btn btn-primary mb-2" onclick="resetCityForm()">Create City</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>City Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cities as $city)
                                    <tr>
                                        <td>{{ $city->id }}</td>
                                        <td>{{ $city->name }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="javascript:void(0)" class="btn btn-primary shadow btn-xs sharp me-1 edit-city-btn"
                                                   data-id="{{ $city->id }}"
                                                   data-name="{{ $city->name }}">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-danger shadow btn-xs sharp"
                                                   data-url="{{ route('delete.City', $city->id) }}"
                                                               data-method="GET" 
                                                   data-msg="Are you sure you want to delete this city?"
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
        // Form Submit
        $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            var url = $(this).attr('action');
            $(this).find(':submit').attr('disabled', true).text('Processing...');
            myAjax(url, formdata, 'POST'); 
        });

        // Edit Button Click
        $(document).on('click', '.edit-city-btn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');

            $('#edit_id').val(id);
            $('#city_name').val(name);

            $(".modal-title").text("Edit City");
            $("#cityModal").modal("show");
        });
    });

    function resetCityForm() {
        $('.myform')[0].reset();
        $('#edit_id').val('');
        $(".modal-title").text("Create City");
        $("#cityModal").modal("show");
    }
</script>
@endsection