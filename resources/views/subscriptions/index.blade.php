@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="modal fade" id="subModal">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Assign Subscription</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form class="myform" action="{{ route('Subscriptions.store') }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <input type="hidden" name="edit_id" id="edit_id" />
                                    <div class="row">
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Select Restaurant</label>
                                            <select name="restaurant_id" id="restaurant_id" class="form-control" required>
                                                <option value="">Choose Restaurant...</option>
                                                @foreach($Restaurants as $res)
                                                    <option value="{{ $res->id }}">{{ $res->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Select Plan</label>
                                            <select name="plan_id" id="plan_id" class="form-control" required>
                                                <option value="">Choose Plan...</option>
                                                @foreach($Plans as $plan)
                                                    <option value="{{ $plan->id }}">{{ $plan->name }} - (Rs{{ $plan->price_monthly }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Start Date</label>
                                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}" required />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">End Date (Expiry)</label>
                                            <input type="date" name="end_date" id="end_date" class="form-control" required />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="trial">Trial</option>
                                                <option value="active" selected>Active</option>
                                                <option value="expired">Expired</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6 d-flex align-items-center mt-4">
                                            <div class="form-check custom-checkbox">
                                                <input type="checkbox" name="auto_renew" class="form-check-input" id="auto_renew" checked>
                                                <label class="form-check-label" for="auto_renew">Auto Renew</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success save-btn">Save Subscription</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Subscriptions Management</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subModal" id="createBtn">Assign New Plan</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example3" class="display text-center" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Restaurant</th>
                                            <th>Plan</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($Subscriptions as $item)
                                            <tr>
                                                <td class="id">{{ $item->id }}</td>
                                                <td class="res_name" data-id="{{ $item->restaurant_id }}">{{ $item->restaurant->name ?? 'Deleted' }}</td>
                                                <td class="plan_name" data-id="{{ $item->plan_id }}">{{ $item->plan->name ?? 'N/A' }}</td>
                                                <td class="s_date">{{ $item->start_date }}</td>
                                                <td class="e_date">{{ $item->end_date }}</td>
                                                <td>
                                                    @php
                                                        $badge = ['trial' => 'badge-info', 'active' => 'badge-success', 'expired' => 'badge-danger'];
                                                    @endphp
                                                    <span class="badge {{ $badge[$item->status] }} status_val" data-val="{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                                                    <input type="hidden" class="auto_val" value="{{ $item->auto_renew }}">
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <button class="btn btn-primary shadow btn-xs sharp me-1 edit-sub-btn"><i class="fa fa-pencil"></i></button>
                                                        <button class="btn btn-danger shadow btn-xs sharp" data-url="{{ route('Subscriptions.delete', $item->id) }}" data-msg="Remove this subscription?" data-method="DELETE" onclick="logoutAndDeleteFunction(this)"><i class="fa fa-trash"></i></button>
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
            // Form Submit AJAX
            $(document).on('submit', '.myform', function(e) {
                e.preventDefault();
                var formdata = new FormData(this);
                myAjax($(this).attr('action'), formdata, $(this).attr('method'));
            });

            // Edit Subscription Click
            $(document).on('click', '.edit-sub-btn', function() {
                var tr = $(this).closest("tr");

                $('#edit_id').val(tr.find(".id").text().trim());
                $('#restaurant_id').val(tr.find(".res_name").data('id'));
                $('#plan_id').val(tr.find(".plan_name").data('id'));
                $('#start_date').val(tr.find(".s_date").text().trim());
                $('#end_date').val(tr.find(".e_date").text().trim());
                $('#status').val(tr.find(".status_val").data('val'));

                // Checkbox handling
                $('#auto_renew').prop('checked', tr.find(".auto_val").val() == 1);

                $(".modal-title").text("Edit Subscription");
                $("#subModal").modal("show");
            });

            // Reset Modal on Create
            $('#createBtn').on('click', function() {
                $('.myform')[0].reset();
                $('#edit_id').val('');
                $(".modal-title").text("Assign Subscription");
            });
        });
    </script>
@endsection
