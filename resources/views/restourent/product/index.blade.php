@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Products </h4>
                        <a type="button" class="btn btn-primary mb-2" href="/Product/create">Create</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center     " style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product</th>
                                        <th>Restaurant</th>
                                        <th>Category</th>
                                        <!--<th>Sub Category</th>-->
                                        <th>Type</th>
                                        <th>Extras</th>
                                        <th>Price</th>
                                        <th>Stock/Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($Product as $item)
                                    <tr>
                                        <td><strong>#{{ $item->id }}</strong></td>

                                        <td class="text-start">
                                            <div class="d-flex align-items-center">
                                                @if($item->image)
                                                <img src="{{ asset('public/restaurant_images/product/' . $item->image) }}"
                                                    width="45" height="45" class="rounded me-2"
                                                    style="object-fit:cover;">
                                                @else
                                                <div class="rounded bg-light me-2"
                                                    style="width:45px; height:45px; display:flex; align-items:center; justify-content:center;">
                                                    <i class="fa fa-image text-muted"></i>
                                                </div>
                                                @endif
                                                <span class="fw-bold">{{ $item->name }}</span>
                                            </div>
                                        </td>

                                        <td><span class="badge badge-outline-primary">{{ $item->restaurant->name ??
                                                'N/A' }}</span></td>

                                        <td>{{ $item->category->name ?? 'No Category' }}</td>
                                        <!--<td>{{ $item->subcategory->name ?? 'No Category' }}</td>-->
                                        <td>
                                            @if($item->veg_nonveg == 'veg')
                                            <span class="text-success"><i class="fa fa-circle me-1"
                                                    style="font-size: 10px;"></i>Veg</span>
                                            @else
                                            <span class="text-danger"><i class="fa fa-circle me-1"
                                                    style="font-size: 10px;"></i>Non-Veg</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge badge-xs badge-warning light">
                                              {{ $item->addons?->count() ?? 0 }} Addons
                                            </span>
                                        </td>
                                        <td class="fw-bold text-dark">Rs. {{ number_format($item->price, 2) }}</td>
                                        <td>
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input toggle-status" type="checkbox"
                                                    data-id="{{ $item->id }}" {{ $item->is_available ? 'checked' : '' }}
                                                style="cursor: pointer; transform: scale(1.2);">
                                                <span class="ms-2 status-label">
                                                    {{ $item->is_available ? 'Available' : 'Out of Stock' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                {{-- <a href="{{ route('edit.Product', $item->id) }}"
                                                    class="btn btn-primary shadow btn-xs sharp me-1">
                                                    <i class="fa fa-pencil"></i>
                                                </a> --}}
                                                <a href="javascript:void(0);" class="btn btn-danger shadow btn-xs sharp m-1"
                                                    data-url="{{ route('delete.Product', $item->id) }}"
                                                    data-msg="Delete this product along with its addons?"
                                                     data-method="GET" 
                                                    data-method="get" onclick="logoutAndDeleteFunction(this)">
                                                    <i class="fa fa-trash"></i>
                                                </a>

                                                <a href="{{ route('edit.Product', $item->id) }}"
   class="btn btn-danger shadow btn-xs sharp m-1">
    <i class="fa fa-edit"></i>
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
        // --- Image Preview Logic ---
        $('#imageInput').change(function() {
            const file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    $('#imagePreview').attr('src', event.target.result).show();
                }
                reader.readAsDataURL(file);
            }
        });

        // --- Ajax Form Submission ---
        $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            var url = $(this).attr('action');
            var method = $(this).attr('method');
            
            $(this).find(':submit').attr('disabled', true).html('Processing...');
            
            // Note: Make sure your myAjax function handles FormData properly
            myAjax(url, formdata, method); 
        });
    });



    $('.toggle-status').change(function() {
    let status = $(this).prop('checked') ? 1 : 0;
    let productId = $(this).data('id');
    let label = $(this).siblings('.status-label');

    $.ajax({
        type: "POST",
        dataType: "json",
        url: "{{ route('product.updateStatus') }}",
        data: {
            '_token': '{{ csrf_token() }}',
            'status': status,
            'product_id': productId
        },
        success: function(data) {
            // Label update karein
            if(status == 1) {
                label.text('Available').addClass('text-success').removeClass('text-danger');
            } else {
                label.text('Out of Stock').addClass('text-danger').removeClass('text-success');
            }

            // SweetAlert notification (Optional)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            Toast.fire({
                icon: 'success',
                title: data.message
            });
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('Something went wrong!');
        }
    });
});
</script>
@endsection