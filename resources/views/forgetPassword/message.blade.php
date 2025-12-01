<!DOCTYPE html>
<html>

<head>
    <title>nextsweb</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
        }

        .content {
            padding: 20px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #555;
            padding-top: 10px;
        }
    </style>
    <link rel="icon" type="image/png" href="{{ asset('asset/dashboard/image/nextsweb.png') }}">

</head>

<body>
    <div class="container">
        <div class="header" style="border-radius: 10px">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('asset/dashboard/image/nextsweb.png') }} " alt=""
                    style="width: 60px; height: 60px;">
            </div>
            <h2>{{ $data['title'] }}</h2>
        </div>
        <div class="content">
            <p>Hello {{ $data['name'] }},</p>
            <p>{{ $data['message'] }}</p>
        </div>
        <div class="content">
            <p>Thank you,</p>
            <p>The NextWeb Team.</p>
        </div>
        <div class="footer">
            <p>© {{ date('Y') }} !Nextsweb.com All rights reserved.</p>
        </div>
    </div>
</body>

</html>
