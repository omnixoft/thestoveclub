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
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Persnal Details
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form action="{{ route('store.User')}}" method="POST" class="myform">
                                @csrf
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" placeholder="Full Name">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="Email">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label>slug</label>
                                        <input type="text" name="contact" class="form-control" placeholder="slug">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label>City</label>
                                        <input type="text" name="city" class="form-control" placeholder="City">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label>Address</label>
                                        <input type="text" name="Address" class="form-control" placeholder="Address">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label>Bussiness Hours</label>
                                        <input type="text" name="Address" class="form-control" placeholder="Address">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label>Website Cover Image </label>
                                        <input type="text" name="Address" class="form-control" placeholder="Address">
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="terms">
                                        <label class="form-check-label">I agree to the terms and conditions</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Sign Up</button>
                            </form>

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
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
    $(document).ready(function() {
         $(document).on('submit', '.myform', function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        var url = $(this).attr('action');
        var method = $(this).attr('method');
        $(this).find(':submit').attr('disabled', true);
        myAjax(url, formdata, method); // your existing ajax helper
    });

    // Edit Button Click
    // Edit Button Click
$(document).on('click', '.edit-btn', function() {
    var tr = $(this).closest("tr");
    var id = tr.find(".id").text().trim(); // trim() to remove extra spaces
    var name = tr.find(".name").text().trim();

    // Open Modal
    $("#exampleModalpopover").modal("show");

    // Set input values
    $('#id').val(id);
    $('#name').val(name);

    // Change modal title
    $("#exampleModalpopover .modal-title").text("Edit Permission");
});

// Create Button Click
$(document).on('click', '[data-bs-target="#exampleModalpopover"]', function() {
    $('#edit_id').val('');
    $('#name').val('');
    $("#exampleModalpopover .modal-title").text("Create Permission");
});
    });
</script>
@endsection