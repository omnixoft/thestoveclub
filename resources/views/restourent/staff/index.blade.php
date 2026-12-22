@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="modal fade" id="staffModal">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Staff</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form class="myform" action="{{ route('store.Staff') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <input type="hidden" name="edit_id" id="edit_id" />
                                    <input type="hidden" name="user_id" id="user_id" />

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" id="name" required />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" id="email" required />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Password <small class="text-muted">(At least 8 characters. When editing, leave blank to keep the current one)</small></label>
                                            <input type="password" name="password" class="form-control" id="password" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="text" name="phone" class="form-control" id="phone" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Role <span class="text-danger">*</span></label>
                                            <select name="role" id="role_select" class="form-control" required onchange="toggleFields()">
                                                <option value="">Select Role</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}">{{ ucfirst(str_replace('-', ' ', $role->name)) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Shift</label>
                                            <select name="shift" id="shift" class="form-control">
                                                <option value="morning">Morning</option>
                                                <option value="evening">Evening</option>
                                                <option value="night">Night</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">CNIC Number</label>
                                            <input type="text" name="cnic" class="form-control" id="cnic" placeholder="42101-XXXXXXX-X" />
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">CNIC Front</label>
                                            <input type="file" name="cnic_front" class="form-control" />
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">CNIC Back</label>
                                            <input type="file" name="cnic_back" class="form-control" />
                                        </div>

                                        <div class="col-md-6 mb-3 rider_fields" style="display:none;">
                                            <label class="form-label">Bike Number</label>
                                            <input type="text" name="bike_number" id="bike_number" class="form-control" />
                                        </div>
                                        <div class="col-md-6 mb-3 rider_fields" style="display:none;">
                                            <label class="form-label">License Number</label>
                                            <input type="text" name="license_number" id="license_number" class="form-control" />
                                        </div>
                                        <div class="col-md-12 mb-3 kitchen_fields" style="display:none;">
                                            <label class="form-label">Specialization</label>
                                            <input type="text" name="specialization" id="specialization" class="form-control" placeholder="e.g. Fast Food, Italian, Desi" />
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea name="address" id="address" class="form-control" rows="2"></textarea>
                                        </div>
                                        <div class="col-md-6 mb-3" id="status_div">
                                            <label class="form-label">Status <span class="text-danger">*</span></label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="active">Active</option>
                                                <option value="pending">Pending</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Staff</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h4 class="card-title">Staff Management</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staffModal" onclick="resetStaffForm()">+ Add Staff</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example3" class="display text-center" style="min-width: 845px">
                                    <thead>
                                        <tr>
                                            <th>Emp ID</th>
                                            <th>Staff Name</th>
                                            <th>Role</th>
                                            <th>Contact</th>
                                            <th>Shift Details</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($Staff as $item)
                                            <tr>
                                                <td><strong>{{ $item->employee_id ?? 'N/A' }}</strong></td>
                                                <td class="text-start">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ms-3">
                                                            <h5 class="mb-0 fs-14">{{ $item->user->name }}</h5>
                                                            <p class="mb-0">{{ $item->user->email }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php $role = $item->user->getRoleNames()->first(); @endphp
                                                    <span class="badge badge-info">{{ strtoupper($role ?? 'Staff') }}</span>
                                                </td>
                                                <td>{{ $item->phone }}</td>
                                                <td>
                                                    <div class="text-muted">
                                                        @if($role == 'rider')
                                                            <i class="fa fa-motorcycle"></i> {{ $item->bike_number }}
                                                        @elseif($role == 'kitchen')
                                                            <i class="fa fa-cutlery"></i> {{ $item->specialization }}
                                                        @else
                                                            <i class="fa fa-clock-o"></i> {{ ucfirst($item->shift) }}
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $item->status == 'active' ? 'badge-success' : 'badge-danger' }}">
                                                        {{ ucfirst($item->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        <a href="javascript:void(0)" class="btn btn-primary shadow btn-xs sharp me-1 edit-staff-btn"
                                                                data-info="{{ json_encode($item) }}"
                                                                data-user="{{ json_encode($item->user) }}"
                                                                data-role="{{ $role }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" class="btn btn-danger shadow btn-xs sharp"
                                                                data-url="{{ route('delete.Staff', $item->id) }}"
                                                                data-method="GET"
                                                                data-msg="Delete this staff and their login account?"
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
            // Show/Hide fields based on role
            function toggleFields() {
                var role = $('#role_select').val();
                $('.rider_fields, .kitchen_fields').fadeOut(200);

                if (role === 'rider') {
                    $('.rider_fields').fadeIn(300);
                } else if (role === 'kitchen') {
                    $('.kitchen_fields').fadeIn(300);
                }
            }

            // Edit Button Click
          $(document).on('click', '.edit-staff-btn', function() {
            var staff = $(this).data('info');
            var user = $(this).data('user');
            var role = $(this).data('role');

            $('#edit_id').val(staff.id);
            $('#user_id').val(user.id);
            $('#name').val(user.name);
            $('#email').val(user.email);
            $('#password').val('');
            $('#phone').val(staff.phone);
            $('#cnic').val(staff.cnic);
            $('#address').val(staff.address);
            $('#role_select').val(role);

            // --- Yeh Line Add Karein ---
            $('#status').val(staff.status);
            // ---------------------------

            $('#bike_number').val(staff.bike_number);
            $('#license_number').val(staff.license_number);
            $('#specialization').val(staff.specialization);
            $('#shift').val(staff.shift);

            toggleFields();
            $(".modal-title").text("Edit Staff: " + user.name);
            $("#staffModal").modal("show");
        });

            // Reset form for New Entry
            function resetStaffForm() {
                $('.myform')[0].reset();
                $('#edit_id').val('');
                $('#user_id').val('');
                $('.rider_fields, .kitchen_fields').hide();
                $(".modal-title").text("Add New Staff");
            }

            // Ajax Submission
            $(document).on('submit', '.myform', function(e) {
                e.preventDefault();
                var formdata = new FormData(this);
                var url = $(this).attr('action');
                var submitBtn = $(this).find(':submit');

                submitBtn.attr('disabled', true).text('Processing...');

                // myAjax function assumed to be globally available in your app.js
                myAjax(url, formdata, 'POST');
            });
    </script>
@endsection
