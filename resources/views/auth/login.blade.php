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
                        <h3 class="card-title text-center mb-1"><img src="{{ asset('asset/dashboard/image/nextsweb-baner.png') }}" alt="" style="width: 320px; height: 100px;"></h3>

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <!-- Email -->
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control  @error('email') is-invalid @enderror"
                                    name="email" placeholder="Email">
                                <label for="email"><i class="bi bi-envelope me-2"></i>Email</label>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control  @error('password') is-invalid @enderror"
                                    name="password" placeholder="Password">
                                <label for="password"><i class="bi bi-lock me-2"></i>Password</label>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" name="remember"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rememberMe">
                                        Remember me
                                    </label>
                                </div>
                                <a href="{{ route('forget.password') }}" class="text-decoration-none">
                                    Forgot Password?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-3">
                                <button class="btn btn-primary btn-lg" type="submit">Login</button>
                            </div>
                            <p class="text-center mt-3">Don't have an account? <a href="{{ route('register') }}">Sign
                                    Up</a></p>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
