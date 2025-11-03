<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fund Request Status</title>
    <style>
        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .email-wrapper {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #dc3545;
        }
        .content p {
            font-size: 15px;
            line-height: 1.6;
            color: #212529;
        }
        .status {
            font-weight: bold;
            font-size: 16px;
        }
        .approved {
            color: green;
        }
        .rejected {
            color: red;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            text-align: center;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <h2>Uleaf World</h2>
            <small>Fund Request Status Update</small>
        </div>

        <div class="content">
            <p>Dear {{ $request->user->name }},</p>

            <p>Your fund request of <strong>₹{{ number_format($request->amount, 2) }}</strong> made on
            <strong>{{ \Carbon\Carbon::parse($request->created_at)->format('d M Y h:i A') }}</strong> has been:</p>

            <p class="status {{ $request->status == 'approved' ? 'approved' : 'rejected' }}">
                {{ strtoupper($request->status) }}
            </p>

            <p>If you have any questions, feel free to contact our support team.</p>

            <p>Thank you,<br><strong>Uleaf World</strong></p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Uleaf World. All rights reserved.
        </div>
    </div>
</body>
</html>
