@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            
            <div class="modal fade" id="resAreaModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Delivery Area</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('store.RestaurantArea') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                
                                <div class="mb-3">
                                    <label class="form-label">Select Area (City) <span class="text-danger">*</span></label>
                                    <select name="area_id" id="area_id" class="form-control select2" required>
                                        <option value="">-- Select Area --</option>
                                        @foreach($allAreas as $a)
                                            <option value="{{ $a->id }}">{{ $a->name }} ({{ $a->city->name ?? '' }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Delivery Fee <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="delivery_fee" class="form-control" id="delivery_fee" placeholder="0.00" required />
                                </div>
                                <div class="mb-3">
                                <label class="form-label">Delivery Time <span class="text-danger">*</span></label>
                                <input type="" step="" name="delivery_time" class="form-control" id="delivery_time" placeholder="" required />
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
                        <h4 class="card-title">My Delivery Areas & Fees</h4>
                        <button type="button" class="btn btn-primary" onclick="resetResAreaForm()">Add New Area</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>City</th>
                                        <th>Area</th>
                                        <th>Delivery Fee</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($restaurantAreas as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->area->city->name ?? 'N/A' }}</td>
                                        <td>{{ $item->area->name ?? 'N/A' }}</td>
                                        <td><strong>{{ number_format($item->delivery_fee, 2) }}</strong></td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="javascript:void(0)" class="btn btn-primary btn-xs sharp me-1 edit-resarea-btn"
                                                   data-id="{{ $item->id }}"
                                                   data-area="{{ $item->area_id }}"
                                                   data-fee="{{ $item->delivery_fee }}"
                                                   data-delivery_time="{{ $item->delivery_time }}">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-danger btn-xs sharp"
                                                   data-url="{{ route('delete.RestaurantArea', $item->id) }}"
                                                   data-msg="Remove this delivery area?"
                                                          data-method="GET" 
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
        $(document).on('submit', '.myform', function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            myAjax($(this).attr('action'), formdata, 'POST'); 
        });

        $(document).on('click', '.edit-resarea-btn', function() {
            $('#edit_id').val($(this).data('id'));
            $('#area_id').val($(this).data('area'));
            $('#delivery_time').val($(this).data('delivery_time'));
            $('#delivery_fee').val($(this).data('fee'));
            $(".modal-title").text("Edit Delivery Fee");
            $("#resAreaModal").modal("show");
        });
    });

    function resetResAreaForm() {
        $('.myform')[0].reset();
        $('#edit_id').val('');
        $(".modal-title").text("Add Delivery Area");
        $("#resAreaModal").modal("show");
    }
</script>
@endsection