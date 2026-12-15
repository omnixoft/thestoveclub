@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="card-title text-primary fw-bold">
                            <i class="fa fa-plus-circle me-2"></i>Edit Menu Item
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('store.Product') }}" method="POST" class="myform"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <input type="hidden" name="edit_id" value="{{ $product->id ?? '' }}">
                                <div class="col-xl-4 col-lg-5 border-end">
                                    <div class="p-2">
                                        <label class="form-label fw-bold text-uppercase small text-muted mb-3">Product
                                            Media</label>
                                     <div class="image-upload-container position-relative mb-4">
    <div id="previewContainer"
        class="rounded-4 border-2 d-flex align-items-center justify-content-center bg-light shadow-inner"
        style="height: 280px; border-style: dashed; border-color: #dee2e6;">

        <img id="imagePreview"
            src="{{ $product->image ? asset('public/restaurant_images/product/'.$product->image) : '' }}"
            style="{{ $product->image ? '' : 'display:none' }}"
            class="w-100 h-100 rounded-4 object-fit-cover">

        @if(!$product->image)
        <div id="placeholderText" class="text-center">
            <i class="fa-solid fa-image text-muted mb-3"
                style="font-size: 50px; opacity: 0.3;"></i>
            <p class="mb-0 text-muted small">Drop your image here or browse</p>
        </div>
        @endif
    </div>

    <input type="file" name="image" id="imageInput"
        class="form-control mt-3" accept="image/*">
</div>

                                        <div class="bg-light p-3 rounded-3">
                                            <h6 class="fw-bold small mb-3">Product Availability</h6>
                                            <div class="form-check form-switch custom-switch-md">
                                                <input class="form-check-input" type="checkbox" name="is_available"
                                                    value="1" {{ $product->is_available ? 'checked' : '' }}>

                                                <label class="form-check-label ms-2" for="availSwitch">Currently in
                                                    Stock</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-8 col-lg-7">
                                    <div class="p-2">
                                        <h5 class="mb-4 text-dark fw-bold border-bottom pb-2">General Information</h5>

                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label class="form-label fw-semibold">Item Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="name"
                                                    class="form-control form-control-lg bg-light border-0"
                                                    placeholder="e.g. Zinger Burger" value="{{ $product->name }}">
                                            </div>



                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Category <span
                                                        class="text-danger">*</span></label>
                                                <select name="category_id" id="category_id"
                                                    class="form-select border-0  py-2">
                                                    <option value="">Choose Category...</option>
                                                    @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id
                                                        ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                    @endforeach
                                                </select>

                                                <small class="text-muted">Restaurant: {{ Auth::user()->restaurant->name
                                                    }}</small>
                                            </div>

                                            {{-- <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">Subcategories <span
                                                        class="text-danger">*</span></label>
                                                <select name="subcategory_id" id="subcategory_id"
                                                    class="form-select border-0  py-2">
                                                    <option value="">Select Subcategory</option>
                                                    @foreach($subcategories as $sub)
                                                    <option value="{{ $sub->id }}" {{ $product->subcategory_id ==
                                                        $sub->id ? 'selected' : '' }}>
                                                        {{ $sub->name }}
                                                    </option>
                                                    @endforeach
                                                </select>

                                            </div> --}}

                                          <div class="col-md-6">
    <label class="form-label fw-semibold">Item Type (Dietary/Category)</label>
    <select name="veg_nonveg" class="form-select bg-light border-0">
        <option value="veg" {{ $product->veg_nonveg == 'veg' ? 'selected' : '' }}>🟢 Veg</option>
        <option value="nonveg" {{ $product->veg_nonveg == 'nonveg' ? 'selected' : '' }}>🔴 Non-Veg</option>
        <option value="drinks" {{ $product->veg_nonveg == 'drinks' ? 'selected' : '' }}>🥤 Drinks</option>
        <option value="sweets" {{ $product->veg_nonveg == 'sweets' ? 'selected' : '' }}>🍰 Sweets</option>
    </select>
</div>

                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Price (PKR)</label>
                                                <div class="input-group">
                                                    <span
                                                        class="input-group-text bg-primary-light border-0 text-primary fw-bold">Rs.</span>
                                                    <input type="number" name="price" step="0.01"
                                                        class="form-control  border-0 py-2" placeholder="0.00"
                                                        value="{{ $product->price }}">
                                                </div>
                                            </div>

                                            <div class="col-md-12 mt-4">
                                                <label class="form-label fw-semibold">Short Description</label>
                                                <textarea name="description" rows="3"
                                                    class="form-control bg-light border-0"
                                                    placeholder="Describe the ingredients or taste...">{{ $product->description }}</textarea>
                                            </div>
                                        </div>

                                        <div class="mt-5">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="mb-0 text-dark fw-bold"><i
                                                        class="fa fa-layer-group me-2 text-warning"></i>Product Addons
                                                </h5>
                                                <button type="button"
                                                    class="btn btn-outline-primary btn-sm rounded-pill"
                                                    id="add-addon-row">
                                                    <i class="fa fa-plus me-1"></i> Add Extra
                                                </button>
                                            </div>
                                            <div id="addons-container" class="bg-light p-3 rounded-4">
                                                @php $addons = json_decode($product->addons, true); @endphp

                                                @if($addons)
                                                @foreach($addons as $addon)
                                                <div class="row g-2 addon-row mb-2">
                                                    <div class="col-md-7">
                                                        <input type="text" name="addon_name[]"
                                                            value="{{ $addon['name'] }}"
                                                            class="form-control form-control-sm border-0">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="number" name="addon_price[]"
                                                            value="{{ $addon['price'] }}"
                                                            class="form-control form-control-sm border-0">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button"
                                                            class="btn btn-sm text-danger remove-addon">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                @endforeach
                                                @endif

                                                <div class="row g-2 addon-row mb-2 d-none" id="addon-template">

                                                    <div class="col-md-7">
                                                        <input type="text" name="addon_name[]"
                                                            class="form-control form-control-sm border-0"
                                                            placeholder="Extra Cheese, Patty, etc.">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="number" name="addon_price[]"
                                                            class="form-control form-control-sm border-0"
                                                            placeholder="Price">
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button type="button"
                                                            class="btn btn-sm text-danger remove-addon"><i
                                                                class="fa fa-trash"></i></button>
                                                    </div>
                                                </div>
                                                <p class="text-muted small mb-0 empty-msg text-center">No extras added
                                                    yet.</p>
                                            </div>
                                            
                                        </div>
<div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 text-dark fw-bold">
            <i class="fa fa-tags me-2 text-success"></i>Product Variants
        </h5>
        <button type="button" class="btn btn-outline-success btn-sm rounded-pill" id="add-variant-row">
            <i class="fa fa-plus me-1"></i> Add Variant
        </button>
    </div>
    <div id="variants-container" class="bg-light p-3 rounded-4">
        {{-- FIX: Yahan json_decode hata diya hai kyunki model cast array hai --}}
        @php $variants = $product->variants; @endphp 

        @if($variants && is_array($variants))
            @foreach($variants as $variant)
            <div class="row g-2 variant-row mb-2">
                <div class="col-md-7">
                    <input type="text" name="variant_name[]" value="{{ $variant['name'] }}" class="form-control form-control-sm border-0" placeholder="e.g. Small, 1kg, etc.">
                </div>
                <div class="col-md-4">
                    <input type="number" name="variant_price[]" value="{{ $variant['price'] }}" class="form-control form-control-sm border-0" placeholder="Price">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm text-danger remove-variant"><i class="fa fa-trash"></i></button>
                </div>
            </div>
            @endforeach
        @endif

        <div class="row g-2 variant-row mb-2 d-none" id="variant-template">
            <div class="col-md-7">
                <input type="text" name="variant_name[]" class="form-control form-control-sm border-0" placeholder="Variant Name">
            </div>
            <div class="col-md-4">
                <input type="number" name="variant_price[]" class="form-control form-control-sm border-0" placeholder="Price">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm text-danger remove-variant"><i class="fa fa-trash"></i></button>
            </div>
        </div>
        
        <p class="text-muted small mb-0 variant-empty-msg text-center" style="{{ ($variants && count($variants) > 0) ? 'display:none' : '' }}">
            No variants added (Standard price will apply).
        </p>
    </div>
</div>

<div class="mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 text-dark fw-bold">
            <i class="fa fa-list me-2 text-info"></i>Product Options
        </h5>
        <button type="button" class="btn btn-outline-info btn-sm rounded-pill" id="add-option-row">
            <i class="fa fa-plus me-1"></i> Add Option
        </button>
    </div>
    <div id="options-container" class="bg-light p-3 rounded-4">
        @php $options = $product->options; @endphp

        @if($options && is_array($options))
            @foreach($options as $opt)
            <div class="row g-2 option-row mb-2">
                <div class="col-md-11">
                    <input type="text" name="option_name[]" value="{{ $opt }}" class="form-control form-control-sm border-0" placeholder="e.g. Coke, Sprite, No Onion">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-sm text-danger remove-option"><i class="fa fa-trash"></i></button>
                </div>
            </div>
            @endforeach
        @endif

        <div class="row g-2 option-row mb-2 d-none" id="option-template">
            <div class="col-md-11">
                <input type="text" name="option_name[]" class="form-control form-control-sm border-0" placeholder="Option name">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm text-danger remove-option"><i class="fa fa-trash"></i></button>
            </div>
        </div>
        <p class="text-muted small mb-0 option-empty-msg text-center" style="{{ ($options && count($options) > 0) ? 'display:none' : '' }}">
            No options added.
        </p>
    </div>
</div>
                                        <div class="mt-5 pt-3 border-top d-flex gap-3">
                                            <button type="submit"
                                                class="btn btn-primary btn-lg px-5 rounded-pill shadow">
                                                Save Product
                                            </button>
                                            <button type="reset" class="btn btn-light btn-lg px-4 rounded-pill">
                                                Reset
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light {
        background-color: #f8f9fa !important;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(58, 122, 254, 0.15);
        border: 1px solid #3a7afe !important;
    }

    .custom-switch-md .form-check-input {
        width: 3rem;
        height: 1.5rem;
        cursor: pointer;
    }

    .bg-primary-light {
        background-color: #eef4ff;
    }

    #previewContainer {
        transition: all 0.3s ease;
    }

    #previewContainer:hover {
        border-color: #3a7afe !important;
        background-color: #f0f5ff !important;
    }
</style>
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
    });
    $(document).ready(function() {
        // Image Preview
        $('#imageInput').on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result).fadeIn();
                $('#placeholderText').hide();
            };
            reader.readAsDataURL(file);
        }
    });

        // Addons Dynamic Rows
        $('#add-addon-row').click(function() {
            $('.empty-msg').hide();
            let newRow = $('#addon-template').clone().removeClass('d-none').removeAttr('id');
            $('#addons-container').append(newRow);
        });

        $(document).on('click', '.remove-addon', function() {
            $(this).closest('.addon-row').remove();
            if ($('.addon-row').length === 1) $('.empty-msg').show();
        });

        // Ajax Submit
       
    });

   $(document).ready(function() {
    $('#category_id').on('change', function() {
        var categoryId = $(this).val();
        var subcategorySelect = $('#subcategory_id');

        // Reset Subcategory Dropdown
        subcategorySelect.html('<option value="">Loading...</option>').prop('disabled', true);

        if (categoryId) {
            $.ajax({
                // Hum category_id bhej rahe hain subcategories lene ke liye
                url: "{{ url('/get-subcategories') }}/" + categoryId,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    subcategorySelect.html('<option value="">Select Subcategory</option>');
                    
                    if(data.length > 0) {
                        $.each(data, function(key, value) {
                            subcategorySelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                        subcategorySelect.prop('disabled', false);
                    } else {
                        subcategorySelect.html('<option value="">No subcategories found</option>');
                        // Agar subcategory nahi hai toh dropdown khali rahega par disabled nahi
                        subcategorySelect.prop('disabled', false); 
                    }
                },
                error: function() {
                    alert('Error fetching subcategories.');
                    subcategorySelect.html('<option value="">Select Subcategory</option>');
                }
            });
        } else {
            subcategorySelect.html('<option value="">First select a category</option>').prop('disabled', true);
        }
    });
});
</script>
<script>
$(document).ready(function () {

    $('#imageInput').on('change', function () {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                $('#imagePreview')
                    .attr('src', e.target.result)
                    .fadeIn();

                $('#placeholderText').hide();
            };

            reader.readAsDataURL(file);
        }
    });

});
$(document).ready(function() {
    // Add Variant Row
    $('#add-variant-row').click(function() {
        $('.variant-empty-msg').hide();
        let newRow = $('#variant-template').clone().removeClass('d-none').removeAttr('id');
        $('#variants-container').append(newRow);
    });

    // Add Option Row
    $('#add-option-row').click(function() {
        $('.option-empty-msg').hide();
        let newRow = $('#option-template').clone().removeClass('d-none').removeAttr('id');
        $('#options-container').append(newRow);
    });

    // Remove Row (Common for both)
    $(document).on('click', '.remove-row', function() {
        $(this).closest('.row').remove();
    });
});
</script>

@endsection