@extends('layouts.app')

@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">edit Restaurant</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">
                                <form action="{{ route('store.User')}}" method="POST" class="myform" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="edit_id" value="{{ $User->id }}">

                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $User->name }}" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" value="{{ $User->email }}" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Phone No</label>
                                            <input type="text" name="contact" class="form-control" value="{{ $User->contact }}" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>National Id Card</label>
                                            <input type="text" name="cnic" class="form-control" value="{{ $User->cnic }}" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Password (Naya dalna hai to likhen warna khali choren)</label>
                                            <input type="password" name="password" class="form-control" placeholder="New Password">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>City</label>
                                            <input type="text" name="city" class="form-control" value="{{ $User->city }}" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Restaurant Name</label>
                                            <input type="text" name="restaurant_name" class="form-control" value="{{ $User->restaurant->name ?? '' }}" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Address</label>
                                            <input type="text" name="address" class="form-control" value="{{ $User->restaurant->address ?? '' }}" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>domain</label>
                                            <input type="text" name="domain" class="form-control" value="{{ $User->restaurant->domain ?? '' }}" required>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Business Hours</label>
                                            <input type="text
                                                " name="business_hours" class="form-control" value="{{ $User->restaurant->business_hours ?? '' }}">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Facebook Links </label>
                                            <input type="text" name="facebook_social_link" class="form-control" value="{{ $User->restaurant->facebook_social_link ?? '' }}">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Instagram Links </label>
                                            <input type="text" name="instagram_social_link" class="form-control" value="{{ $User->restaurant->instagram_social_link ?? '' }}">
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label>Youtube Links </label>
                                            <input type="text" name="youtube_social_link" class="form-control" value="{{ $User->restaurant->youtube_social_link ?? '' }}">
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="default-select form-control wide" required>
                                                @foreach($Role as $item)
                                                    <option value="{{ $item->id }}" {{ $User->hasRole($item->name) ? 'selected' : '' }}>
                                                        {{ $item->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label>Update Logo</label>
                                            <input type="file" name="logo" class="form-control mb-2">

                                            @if($User->restaurant && $User->restaurant->logo)
                                                <div class="mt-2">
                                                    <p class="mb-1 small text-muted">Current Logo:</p>
                                                    <img src="{{ asset('restaurant/logos/' . $User->restaurant->logo) }}"
                                                        alt="Logo"
                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary">Update Restaurant Data</button>
                                        <a href="{{ route('User.home') }}" class="btn btn-light">Cancel</a>
                                    </div>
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
