@extends('layouts.app')

@section('content')

    <style>
        #search-results {
            position: absolute;
            z-index: 9999; /* Taake map ke upar nazar aaye */
            width: 100%;
            max-height: 250px;
            overflow-y: auto;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            background: white; /* Background solid white */
            border-radius: 4px;
        }

        .search-item {
            background-color: #ffffff !important; /* Force white background */
            color: #333333 !important;           /* Force dark grey text */
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            display: block;
            text-decoration: none;
        }

        .search-item:hover {
            background-color: #f8f9fa !important; /* Hover par thoda sa grey */
            color: #007bff !important;           /* Hover par blue text */
            text-decoration: none;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Create Restaurant</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">
                                <form action="{{ route('store.User')}}" method="POST" class="myform" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Phone No</label>
                                            <input type="text" name="contact" class="form-control" placeholder="03xxxxxxxxx" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>National Id Card</label>
                                            <input type="text" name="cnic" class="form-control" placeholder="42xxx-xxxxxxx-x" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>City</label>
                                            <input type="text" name="city" class="form-control" placeholder="City" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Address</label>
                                            <input type="text" name="address" class="form-control" placeholder="Complete Address" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Restaurant Name</label>
                                            <input type="text" name="restaurant_name" class="form-control" placeholder="Restaurant Name" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Domain Name</label>
                                            <input type="text" name="domain" class="form-control" placeholder="e.g. myrestaurant.com" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Business Hours</label>
                                            <input type="text" name="business_hours" class="form-control" placeholder="e.g. 9AM - 11PM">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Status</label>
                                            <select name="status" class="default-select form-control wide">
                                                <option value="pending">Pending</option>

                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Logo</label>
                                            <input type="file" name="logo" class="form-control">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Facebook Links </label>
                                            <input type="text" name="facebook_social_link" class="form-control">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Instagram Links </label>
                                            <input type="text" name="instagram_social_link" class="form-control">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Youtube Links </label>
                                            <input type="text" name="youtube_social_link" class="form-control">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="default-select form-control wide" required>
                                                <option value="">Choose...</option>
                                                @foreach($Role as $item)
                                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                            <label class="form-check-label" for="terms">I agree to the terms and conditions</label>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Create Account</button>
                                </form>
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
