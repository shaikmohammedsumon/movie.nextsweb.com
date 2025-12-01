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
                            <div class="d-flex justify-content-center">
                                <img src="{{ asset('asset/dashboard/image/nextsweb.png') }} " alt=""
                                    style="width: 60px; height: 60px;">
                            </div>
                            <h3 class="mb-3 text-center">Set new password!</h3>

                            <form action="{{ route('update.forget.password', $user->slug) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <input type="password" name="password"
                                        id="password"class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter new password" value="{{ Old('password') }}">
                                    @error('password')
                                        <p class="text-danger mt-1"> {{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <input type="password" name="password_confirmation"
                                        id="password_confirmation"class="form-control @error('password_confirmation') is-invalid @enderror"
                                        placeholder="confirm password" value="{{ Old('password') }}">
                                    @error('password_confirmation')
                                        <p class="text-danger mt-1"> {{ $message }}</p>
                                    @enderror
                                </div>


                                <button type="submit" class="btn btn-primary w-100">Submit</button>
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
