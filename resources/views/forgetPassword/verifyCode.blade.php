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
                            <h3 class="mb-3 text-center">Verify Code!</h3>
                            <p>Please check your email for the verification code. <span class="text-danger"
                                    id="countdown"></span></p>

                            <form action="{{ route('forget.password.code.verify.submit', $user->slug) }}"
                                method="POST">
                                @csrf
                                <div class="mb-3">
                                    <input type="numde" name="verifyCode"
                                        id="verifyCode"class="form-control @error('verifyCode') is-invalid @enderror"
                                        placeholder="send 6 digit code" value="{{ Old('verifyCode') }}">
                                    @error('verifyCode')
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


<script>
    // Blade থেকে timestamp পাঠাচ্ছি ISO format এ
    let codeGeneratedTime = new Date("{{ $user->updated_at->toIso8601String() }}");
    let countdownDuration = 3 * 60 * 1000; // 3 মিনিট মিলিসেকেন্ড
    let endTime = codeGeneratedTime.getTime() + countdownDuration;

    function updateCountdown() {
        let now = new Date().getTime();
        let distance = endTime - now;

        if (distance > 0) {
            let minutes = Math.floor(distance / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);
            document.getElementById("countdown").innerText =
                ("0" + minutes).slice(-2) + ":" + ("0" + seconds).slice(-2);
        } else {
            document.getElementById("countdown").innerText = "00:00";
            // Form disable করা চাইলে uncomment করুন
            // document.getElementById("verifyCode").disabled = true;
        }
    }

    setInterval(updateCountdown, 1000);
</script>



</html>
