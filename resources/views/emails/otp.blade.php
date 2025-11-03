<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f6f9fc;
            margin: 0;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            color: #333333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0d472f;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #0d472f;
            margin: 0;
        }

        .otp-box {
            font-size: 28px;
            font-weight: bold;
            color: #0d472f;
            text-align: center;
            background-color: #e8f5e9;
            padding: 20px;
            border-radius: 10px;
            margin: 30px 0;
            letter-spacing: 8px;
        }

        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #999;
            text-align: center;
        }

        @media (max-width: 600px) {
            .otp-box {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Uleaf World</h1>
        </div>

        <p>Hi,</p>

        <p>We received a request to reset your password. Use the OTP below to proceed. This code is valid for 5 minutes:</p>

        <div class="otp-box">
            {{ $otp }}
        </div>

        <p>If you did not request a password reset, please ignore this email.</p>

        <p>Thank you,<br><strong>Uleaf World</strong></p>

        <div class="footer">
            &copy; {{ date('Y') }} Uleaf World. All rights reserved.
        </div>
    </div>
</body>
</html>
