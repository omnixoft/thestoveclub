
<!DOCTYPE html>
<html lang="en" class="h-100">


<!-- Mirrored from innap.dexignzone.com/codeigniter/demo/page_login by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 11 Dec 2025 07:38:33 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
	<!-- Meta -->
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignZone">
	<meta name="robots" content="">
	<meta name="keywords" content="accommodation, admin dashboard, admin template, apartment, booking, codeigniter, bootstrap 5, dinning, hostel, hotel booking, hotel template, motel, resort, restaurant, room">
	<meta name="description" content="Innap is a clean-coded, responsive CodeIgniter template that can be easily customised to fit the needs of various hotel booking and hotel template, booking, dinning, hostel, and other businesses">
	<meta property="og:title" content="Innap - CodeIgniter Hotel Admin Dashboard Templates">
	<meta property="og:description" content="Innap is a clean-coded, responsive CodeIgniter template that can be easily customised to fit the needs of various hotel booking and hotel template, booking, dinning, hostel, and other businesses">
	<meta property="og:image" content="../social-image.html">
	<meta name="format-detection" content="telephone=no">
	
	<!-- Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- PAGE TITLE HERE -->
	<title>Login</title>

    <!-- Favicon icon -->
	<link rel="icon" type="image/png" sizes="16x16" href="public/assets/images/favicon.png">	
    <link href="{{asset('public/assets/vendor/jquery-nice-select/css/nice-select.css')}}" rel="stylesheet">
    <link href="{{asset('public/assets/css/style.css')}}" rel="stylesheet">
	
</head>

<body class="vh-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
									<div class="text-center mb-3">
                                        <a href="index.html"><img  class="light-login" src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" alt=""></a>
										<a href="index.html"><img  class="dark-login" src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" alt="" style="height: 100px"></a>
									{{-- <img src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" alt="" height="50"
                        width="50"> --}}
                                    </div>
                                    <h4 class="text-center mb-4">Sign in your account</h4>
                                    <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label class="mb-1"><strong>Email</strong></label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        {{-- @error('email')
            <span class="text-danger">{{ $message }}</span>
        @enderror --}}
    </div>

    <div class="mb-3 position-relative">
        <label class="mb-1"><strong>Password</strong></label>
        <input type="password" name="password" class="form-control" required>
        {{-- @error('password')
            <span class="text-danger">{{ $message }}</span>
        @enderror --}}
    </div>

    <div class="row d-flex justify-content-between mt-4 mb-2">
        <div class="mb-3">
            <div class="form-check custom-checkbox ms-1">
                <input type="checkbox" name="remember" class="form-check-input" id="basic_checkbox_1">
                <label class="form-check-label" for="basic_checkbox_1">Remember my preference</label>
            </div>
        </div>
        <div class="mb-3">
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot Password?</a>
            @endif
        </div>
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-block">Sign Me In</button>
    </div>
</form>

                                    <div class="new-account mt-3">
                                        <p>Don't have an account? <a class="text-primary" href="register">Sign up</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!--**********************************
	Scripts
***********************************-->
<!-- Required vendors -->
<script src="{{asset('public/assets/vendor/global/global.min.js')}}"></script>
<script src="{{asset('public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js')}}"></script>
<script src="{{asset('public/assets/js/custom.min.js')}}"></script>
<script src="{{asset('public/assets/js/deznav-init.js')}}"></script>
<script src="{{asset('public/assets/js/demo.js')}}"></script>
<script src="{{asset('public/assets/js/styleSwitcher.js')}}"></script>
</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Agar koi bhi validation error (email, password, ya status) mojud ho
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Opps...',
                text: '{{ $errors->first() }}', // Pehla error message dikhayega
                confirmButtonColor: '#3eacff', // Aapke theme ka primary color
            });
        @endif

        // Agar koi success message session mein ho
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    });
</script>
<!-- Mirrored from innap.dexignzone.com/codeigniter/demo/page_login by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 11 Dec 2025 07:38:33 GMT -->
</html>