<!DOCTYPE html>
<html lang="en" class="h-100">

    <head>
        <!-- Meta -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="format-detection" content="telephone=no">

        <!-- Mobile Specific -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- PAGE TITLE HERE -->
        <title>Register</title>

        <!-- Favicon icon -->
        <link rel="icon" type="image/png" sizes="16x16" href="public/assets/images/favicon.png">
        <link href="public/assets/vendor/jquery-nice-select/css/nice-select.css" rel="stylesheet">
        <link href="public/assets/css/style.css" rel="stylesheet">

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

                                        </div>
                                        <h4 class="text-center mb-4">Sign up your account</h4>
                                        <form method="POST" action="{{ route('register') }}">
                                            @csrf

                                            <div class="mb-3">
                                                <label class="mb-1"><strong>Username</strong></label>
                                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus placeholder="username">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="mb-1"><strong>Email</strong></label>
                                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="hello@example.com">
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="mb-3 position-relative">
                                                <label class="mb-1"><strong>Password</strong></label>
                                                <input type="password" name="password" class="form-control" required placeholder="Enter password">
                                                <span class="show-pass eye">
                                                    <i class="fa fa-eye-slash"></i>
                                                    <i class="fa fa-eye"></i>
                                                </span>
                                                @error('password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="mb-3 position-relative">
                                                <label class="mb-1"><strong>Confirm Password</strong></label>
                                                <input type="password" name="password_confirmation" class="form-control" required placeholder="Confirm password">
                                            </div>

                                            <div class="text-center mt-4">
                                                <button type="submit" class="btn btn-primary btn-block">Sign me up</button>
                                            </div>
                                        </form>

                                        <div class="new-account mt-3">
                                            <p>Already have an account? <a class="text-primary" href="/login">Sign in</a></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Required vendors -->
        <script src="public/assets/vendor/global/global.min.js"></script>
        <script src="public/assets/vendor/jquery-nice-select/js/jquery.nice-select.min.js"></script>
        <script src="public/assets/js/custom.min.js"></script>
        <script src="public/assets/js/deznav-init.js"></script>
        <script src="public/assets/js/demo.js"></script>
        <script src="public/assets/js/styleSwitcher.js"></script>
    </body>

</html>
