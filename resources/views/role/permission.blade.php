@extends('layouts.app')

@section('content')

    <div class="content-body">
        <!-- row -->
        <div class="container-fluid">
            <div class="row">
                <!-- Button trigger modal -->
                <div class="col-xl-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Assign Permission</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">
                                <form action="{{ route('role.permission.assign') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="role_id" value="{{ $role->id }}">

                                    <h4 class="mb-2">Role: {{ $role->name }}</h4>
                                    <hr>

                                    <div class="row">
                                        @foreach($permissions as $permission)
                                            <div class="col-md-4 col-sm-6 mb-2">
                                                <div class="form-check d-flex align-items-center">
                                                    <input class="form-check-input me-2"
                                                        type="checkbox"
                                                        name="permission_id[]"
                                                        value="{{ $permission->id }}"
                                                        id="perm{{ $permission->id }}"
                                                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>

                                                    <label class="form-check-label" for="perm{{ $permission->id }}">
                                                        {{ $permission->name }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <button type="submit" class="btn btn-primary mt-3">
                                        Save Permissions
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
