@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="modal fade" id="exampleModalpopover">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Banners</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form class="myform" action="{{ route('store.Banners') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="edit_id" id="id" />

                                    <div class="mb-3">
                                        <label class="form-label">Select Restaurant</label>
                                        <select name="restaurant_id" id="restaurant_id" class="form-control">
                                            <option value="">Select Restaurant</option>
                                            @foreach($restaurants as $restaurant)
                                                <option value="{{ $restaurant->id }}">
                                                    {{ $restaurant->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Banner Image</label>
                                        <input type="file" name="image" class="form-control" id="imageInput">

                                        <div class="mt-2 text-center">
                                            <img id="imagePreview" src="" style="display:none; width:150px; border: 1px solid #ddd; padding: 5px; border-radius:8px;">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success save-btn">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Restaurants Websites Banners</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalpopover">
                                Add Banner
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example3" class="display text-center" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Restaurant</th>
                                            <th>Banner</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($banners as $item)
                                            <tr>
                                                <td class="id">{{ $item->id }}</td>
                                                <td class="res-td" data-res-id="{{ $item->restaurant_id }}">
                                                    {{ $item->restaurant->name ?? '-' }}
                                                </td>
                                                <td>
                                                    <img src="{{ asset('restaurant/banners/'.$item->image)}}" width="80" height="80" class="rounded table-banner-img">
                                                </td>
                                                <td>
                                                    <a href="javascript:void(0)" class="btn btn-primary shadow btn-xs sharp me-1 edit-btn">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    <a href="#" class="btn btn-danger shadow btn-xs sharp"
                                                            data-url="{{ route('delete.Banners', $item->id) }}"
                                                            data-msg="Are you sure you want to delete this Banner?"
                                                            data-method="DELETE" onclick="logoutAndDeleteFunction(this)">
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
        $(document).ready(function() {
            // Form Submission
            $(document).on('submit', '.myform', function(e) {
                e.preventDefault();
                var formdata = new FormData(this);
                var url = $(this).attr('action');
                var method = $(this).attr('method');
                $(this).find(':submit').attr('disabled', true).text('Processing...');
                myAjax(url, formdata, method);
            });

            // EDIT BUTTON CLICK
            $(document).on('click', '.edit-btn', function () {
                let tr = $(this).closest('tr');
                let id = tr.find('.id').text().trim();
                let restaurantId = tr.find('.res-td').data('res-id');
                let imageUrl = tr.find('.table-banner-img').attr('src');

                // Modal Fields Fill Karein
                $('#id').val(id);
                $('#restaurant_id').val(restaurantId);

                // Image Preview Set Karein
                if(imageUrl) {
                    $('#imagePreview').attr('src', imageUrl).show();
                }

                // UI Changes
                $('#exampleModalpopover .modal-title').text('Edit Banner');
                $('.save-btn').text('Update Banner');
                $('#exampleModalpopover').modal('show');
            });

            // RESET MODAL FOR ADD NEW
            $(document).on('click','[data-bs-target="#exampleModalpopover"]',function () {
                $('.myform')[0].reset();
                $('#id').val('');
                $('#imagePreview').hide();
                $('#exampleModalpopover .modal-title').text('Add Banner');
                $('.save-btn').text('Save Banner');
            });

            // IMAGE PREVIEW ON CHANGE
            $(document).on('change', '#imageInput', function () {
                let file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        $('#imagePreview').attr('src', e.target.result).show();
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endsection
