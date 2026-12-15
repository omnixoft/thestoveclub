@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="modal fade" id="subcategoryModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Subcategory</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('store.Subcategory') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                
                                <div class="mb-3">
                                    <label class="form-label text-muted">Restaurant: <strong>{{ Auth::user()->restaurant->name ?? 'Default' }}</strong></label>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Parent Category</label>
                                    <select name="category_id" id="category_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Subcategory Name</label>
                                    <input type="text" name="name" class="form-control" id="name" required />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" name="sort_order" class="form-control" id="sort_order" value="0" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Subcategory Image</label>
                                    <input type="file" name="image" class="form-control" />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Subcategories</h4>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subcategoryModal" onclick="resetForm()">Create New</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="table table-bordered text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Parent Category</th>
                                        <th>Name</th>
                                        <th>Image</th>
                                        <th>Order</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($Subcategory as $item)
                                    <tr>
                                        <td class="id">{{ $item->id }}</td>
                                        <td>{{ $item->category->name }}</td>
                                        <td class="name">{{ $item->name }}</td>
                                        <td>
                                            <img src="{{ asset('public/restaurant/subcategories/'.$item->image) }}" width="50" class="rounded">
                                        </td>
                                        <td class="sort_order">{{ $item->sort_order }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button class="btn btn-primary btn-xs sharp me-1 edit-btn" 
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-cat="{{ $item->category_id }}"
                                                    data-order="{{ $item->sort_order }}">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <a href="javascript:void(0)" class="btn btn-danger btn-xs sharp"
                                                   data-url="{{ route('delete.Subcategory', $item->id) }}"
                                                    data-method="GET" 
                                                   data-msg="Delete this subcategory?" onclick="logoutAndDeleteFunction(this)">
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
    // Ajax Form Submit
    $(document).on('submit', '.myform', function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        myAjax($(this).attr('action'), formdata, 'POST');
    });

    // Edit Logic
    $(document).on('click', '.edit-btn', function() {
        $('#edit_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#category_id').val($(this).data('cat'));
        $('#sort_order').val($(this).data('order'));
        
        $(".modal-title").text("Edit Subcategory");
        $("#subcategoryModal").modal("show");
    });
});

function resetForm() {
    $('.myform')[0].reset();
    $('#edit_id').val('');
    $(".modal-title").text("Add Subcategory");
}
</script>
@endsection