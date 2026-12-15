@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            
            <div class="modal fade" id="exampleModalpopover">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('store.Category') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                
                                <div class="mb-3">
                                    <label class="form-label text-muted">Adding to Restaurant: <strong>{{ Auth::user()->restaurant->name ?? 'N/A' }}</strong></label>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" id="name" required />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" name="sort_order" class="form-control" id="sort_order" value="0" required />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category Image</label>
                                    <input type="file" name="image" class="form-control" />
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
                        <h4 class="card-title">Categories</h4>
                        <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#exampleModalpopover" onclick="resetForm()">Create</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Restaurant</th>
                                        <th>Name</th>
                                        <th>Image</th>
                                        <th>Display Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($Category as $item)
                                    <tr>
                                        <td class="id">{{ $item->id }}</td>
                                        <td>{{ $item->restaurant->name ?? 'N/A' }}</td>
                                        <td class="name_text">{{ $item->name }}</td>
                                        <td> 
                                            <img src="{{ asset('public/restaurant/categories/'.$item->image) }}" width="50" height="50" class="rounded">
                                        </td>
                                        <td class="order_text">{{ $item->sort_order }}</td>
                                        <td>
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input toggle-category-status" type="checkbox"
                                                    data-id="{{ $item->id }}" {{ $item->status ? 'checked' : '' }}
                                                    style="cursor: pointer; transform: scale(1.2);">
                                                <span class="ms-2 status-label {{ $item->status ? 'text-success' : 'text-danger' }}">
                                                    {{ $item->status ? 'Available' : 'Unavailable' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="javascript:void(0)" class="btn btn-primary shadow btn-xs sharp me-1 edit-btn"
                                                   data-id="{{ $item->id }}"
                                                   data-name="{{ $item->name }}"
                                                   data-order="{{ $item->sort_order }}">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-danger shadow btn-xs sharp"
                                                   data-url="{{ route('delete.Category', $item->id) }}"
                                                      data-method="GET" 
                                                   data-msg="Are you sure you want to delete this category?"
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

        // Edit Button Click - Proper Data Picking
        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var order = $(this).data('order');

            $('#edit_id').val(id);
            $('#name').val(name);
            $('#sort_order').val(order);

            $(".modal-title").text("Edit Category");
            $("#exampleModalpopover").modal("show");
        });
    });

    // Reset form for new creation
    function resetForm() {
        $('.myform')[0].reset();
        $('#edit_id').val('');
        $(".modal-title").text("Create Category");
    }

    $(document).on('change', '.toggle-category-status', function() {
        let status = $(this).prop('checked') ? 1 : 0;
        let categoryId = $(this).data('id');
        let label = $(this).siblings('.status-label');
        let $toggle = $(this);

        $.ajax({
            type: "POST",
            dataType: "json",
            url: "{{ route('category.updateStatus') }}",
            data: {
                '_token': '{{ csrf_token() }}',
                'status': status,
                'category_id': categoryId
            },
            success: function(data) {
                if (status == 1) {
                    label.text('Available').addClass('text-success').removeClass('text-danger');
                } else {
                    label.text('Unavailable').addClass('text-danger').removeClass('text-success');
                }
                if (typeof toastr !== 'undefined') {
                    toastr.success(data.message);
                }
            },
            error: function() {
                $toggle.prop('checked', !status);
                alert('Status update failed. Please try again.');
            }
        });
    });
</script>
@endsection