@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">API & Marketing Integrations</h4>
                        <small class="text-muted">Configure your Stripe and Facebook Pixel settings</small>
                    </div>
                    <div class="card-body">
                        <form class="myform" action="{{ route('update.integrations') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="card border-primary border">
                                        <div class="card-header bg-primary py-2">
                                            <h5 class="card-title text-white mb-0"><i class="fab fa-stripe me-2"></i>Stripe Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Stripe Publishable Key <span class="text-danger">*</span></label>
                                                <input type="text" name="stripe_key" class="form-control" 
                                                       value="{{ Auth::user()->restaurant->integration->stripe_key ?? '' }}" 
                                                       placeholder="pk_test_..." >
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Stripe Secret Key <span class="text-danger">*</span></label>
                                                <input type="password" name="stripe_secret" class="form-control" 
                                                       value="{{ Auth::user()->restaurant->integration->stripe_secret ?? '' }}" 
                                                       placeholder="sk_test_..." >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="card border-info border">
                                        <div class="card-header bg-info py-2">
                                            <h5 class="card-title text-white mb-0"><i class="fab fa-facebook me-2"></i>Facebook Pixel</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Facebook Pixel ID</label>
                                                <input type="text" name="fb_pixel_id" class="form-control" 
                                                       value="{{ Auth::user()->restaurant->integration->fb_pixel_id ?? '' }}" 
                                                       placeholder="1234567890">
                                                <small class="text-muted">Orders and Add-to-cart events will be tracked automatically.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary px-5">Save Settings</button>
                                </div>
                            </div>
                        </form>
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
    var form = this;
    var formdata = new FormData(form);
    var url = $(form).attr('action');
    var btn = $(form).find(':submit');

    btn.attr('disabled', true).text('Saving...');

    $.ajax({
        url: url,
        type: 'POST',
        data: formdata,
        processData: false,
        contentType: false,
        success: function(response) {
            btn.attr('disabled', false).text('Save Settings');

            if(response.status === 'success'){
                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        },
        error: function(xhr) {
            btn.attr('disabled', false).text('Save Settings');

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Something went wrong!'
            });
        }
    });
});
    });
</script>
@endsection