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
                            <h5 class="modal-title">Add Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>
                        <div class="modal-body">
                            <form class="myform" action="{{ route('store.Category') }}" method="POST" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="edit_id" id="id" />
                                <div class="mb-3">
                                    <label for="title" class="form-label">Select Restaurant</label>
                                    <select name="restaurant_id" class="form-control">
                                        <option value="">Select ...</option>

                                        @foreach($restaurant as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="title" class="form-label"> Name</label>
                                    <input type="text" name="name" class="form-control" id="name" />
                                </div>
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Display Order (e.g. 1, 2, 3)</label>
                                    <input type="number" name="sort_order" class="form-control" id="sort_order"
                                        value="0" />
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Category Image</label>
                                    <input type="file" name="image" class="form-control" id="image" />
                                </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" class="btn btn-success save-btn">
                        </div>
                        </form>


                        {{--
                        <form class="myform" action="{{ route('store.Category') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="edit_id" id="id" />

                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name</label>
                                <input type="text" name="name" class="form-control" id="name" required />
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Display Order (e.g. 1, 2, 3)</label>
                                <input type="number" name="sort_order" class="form-control" id="sort_order" value="0" />
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Category Image</label>
                                <input type="file" name="image" class="form-control" id="image" />
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Save Category</button>
                            </div>
                        </form> --}}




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
    $("#exampleModalpopover .modal-title").text("Edit category");
});

// Create Button Click
$(document).on('click', '[data-bs-target="#exampleModalpopover"]', function() {
    $('#edit_id').val('');
    $('#name').val('');
    $("#exampleModalpopover .modal-title").text("Create category");
});
    });
</script>
@endsection