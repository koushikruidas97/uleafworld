<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f7fa;
            padding: 40px;
            color: #333;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        }
        .email-header {
            background-color: #24292e;
            padding: 20px;
            color: #ffffff;
            text-align: center;
        }
        .email-body {
            padding: 30px;
        }
        .otp-box {
            background: #f0f0f0;
            font-size: 28px;
            padding: 15px;
            text-align: center;
            border-radius: 6px;
            font-weight: bold;
            margin: 20px 0;
            letter-spacing: 5px;
        }
        .footer {
            text-align: center;
            font-size: 13px;
            color: #888;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h2>Uleaf World</h2>
        </div>
        <div class="email-body">
            <p>Hi {{ $name }},</p>
            <p>Thank you for registering at <strong>Uleaf World</strong>.</p>
            <p>Your OTP (One-Time Password) for verification is:</p>
            <div class="otp-box">{{ $otp }}</div>
            <p>Please enter this code to complete your signup process. This OTP is valid for 10 minutes.</p>
            <p>If you didn’t request this, please ignore this email.</p>
            <p>Thanks,<br>The Uleaf World Team</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Uleaf World. All rights reserved.
        </div>
    </div>
</body>
</html>
