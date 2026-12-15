@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="modal fade" id="planModal">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Plan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form class="myform" action="{{ route('Plans.store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="edit_id" id="edit_id" />
                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Plan Name</label>
                                        <input type="text" name="name" class="form-control" id="plan_name" required />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Monthly Price</label>
                                        <input type="number" name="price_monthly" class="form-control" id="price_monthly" step="0.01" required />
                                    </div>
                               
                                    {{-- <div class="mb-3 col-md-6">
                                        <label class="form-label">Order Limit</label>
                                        <input type="number" name="order_limit" class="form-control" id="order_limit" placeholder="e.g. 500" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Max Branches</label>
                                        <input type="number" name="max_branches" class="form-control" id="max_branches" placeholder="e.g. 5" />
                                    </div>
                                     --}}
                                    {{-- <div class="col-md-12">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="ai_enabled" id="ai_enabled">
                                            <label class="form-check-label">AI Enabled</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="whatsapp_enabled" id="whatsapp_enabled">
                                            <label class="form-check-label">WhatsApp Enabled</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="multi_branch" id="multi_branch">
                                            <label class="form-check-label">Multi-Branch Support</label>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success save-btn">Save Plan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Plans</h4>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#planModal" id="createBtn">Create New Plan</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example3" class="display text-center" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Plan Name</th>
                                        <th>Monthly</th>
                                        <th>Yearly</th>
                                        {{-- <th>Limits</th>
                                        <th>Features</th> --}}
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($Plans as $item)
                                    <tr>
                                        <td class="id">{{ $item->id }}</td>
                                        <td class="name">{{ $item->name }}</td>
                                        <td class="p_monthly">{{ $item->price_monthly }}</td>
                                        {{-- <td>
                                            <span class="badge badge-info o_limit">Orders: {{ $item->order_limit }}</span><br>
                                            <span class="badge badge-info m_branches">Branches: {{ $item->max_branches }}</span>
                                        </td> --}}
                                        {{-- <td>
                                            <span class="badge {{ $item->ai_enabled ? 'badge-success' : 'badge-danger' }} ai_val" data-val="{{ $item->ai_enabled }}">AI</span>
                                            <span class="badge {{ $item->whatsapp_enabled ? 'badge-success' : 'badge-danger' }} wa_val" data-val="{{ $item->whatsapp_enabled }}">WA</span>
                                            <span class="badge {{ $item->multi_branch ? 'badge-success' : 'badge-danger' }} mb_val" data-val="{{ $item->multi_branch }}">Multi</span>
                                        </td> --}}
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button class="btn btn-primary shadow btn-xs sharp me-1 edit-plan-btn"><i class="fa fa-pencil"></i></button>
                                                <button class="btn btn-danger shadow btn-xs sharp" data-url="{{ route('Plans.delete', $item->id) }}" data-msg="Delete this plan?" data-method="get" onclick="logoutAndDeleteFunction(this)"><i class="fa fa-trash"></i></button>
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
            myAjax($(this).attr('action'), formdata, $(this).attr('method'));
        });

        // Edit Plan
        $(document).on('click', '.edit-plan-btn', function() {
            var tr = $(this).closest("tr");
            
            // Populate Modal
            $('#edit_id').val(tr.find(".id").text());
            $('#plan_name').val(tr.find(".name").text());
            $('#price_monthly').val(tr.find(".p_monthly").text());
            
            // Numbers from badges (Cleaning text)
            $('#order_limit').val(tr.find(".o_limit").text().replace('Orders: ', ''));
            $('#max_branches').val(tr.find(".m_branches").text().replace('Branches: ', ''));
            
            // Checkboxes from data-val attributes
            $('#ai_enabled').prop('checked', tr.find(".ai_val").data('val') == 1);
            $('#whatsapp_enabled').prop('checked', tr.find(".wa_val").data('val') == 1);
            $('#multi_branch').prop('checked', tr.find(".mb_val").data('val') == 1);

            $(".modal-title").text("Edit Plan");
            $("#planModal").modal("show");
        });

        // Create Button Reset
        $('#createBtn').on('click', function() {
            $('.myform')[0].reset();
            $('#edit_id').val('');
            $(".modal-title").text("Add Plan");
        });
    });
</script>
@endsection