<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nextsweb</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/dashboard/login.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('asset/dashboard/image/nextsweb.png') }}">

</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="card-body">
                        <div class="container ">
                            <div  class="d-flex justify-content-center">
                                <img src="{{ asset('asset/dashboard/image/nextsweb.png') }} " alt="" style="width: 60px; height: 60px;">
                            </div>
                            <h3 class="mb-3 text-center"> Forgot Your Password?</h3>
                            {{-- <p>Enter your email to receive a password reset code check your email.</p> --}}

                            <form action="{{ route('forget.password.code') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">Recipient Email</label>
                                    <input type="email" name="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="Enter recipient email" value="{{ Old('email') }}">
                                    @error('email')
                                        <p class="text-danger mt-1"> {{ $message }}</p>
                                    @enderror

                                </div>
                                <button type="submit" class="btn btn-primary w-100">Send Reset code</button>
                            </form>
                        </div>
                        <p class="text-center mt-3">Already have an account? <a href="{{ route('login') }}">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
