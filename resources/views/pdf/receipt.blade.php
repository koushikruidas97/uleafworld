<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Topup Receipt</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background-color: #f8f9fa;
            font-size: 14px;
            color: #212529;
            padding: 20px;
        }
        .receipt-container {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            max-width: 700px;
            margin: auto;
            padding: 30px 40px;
        }
        .company-header {
            text-align: center;
            border-bottom: 1px solid #dee2e6;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }
        .company-header h2 {
            margin: 0;
            font-size: 24px;
            color: #dc3545;
        }
        .receipt-title {
            font-size: 20px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            color: #495057;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th,
        .table td {
            padding: 10px;
            border: 1px solid #dee2e6;
            vertical-align: top;
            text-align: left;
        }
        .table th {
            background-color: #f1f3f5;
            font-weight: 600;
        }
        .footer-note {
            text-align: center;
            font-size: 13px;
            color: #6c757d;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="company-header">
            <h2>Uleaf World</h2>
            <small>Official Investment Receipt</small>
        </div>

        <div class="receipt-title">Topup Receipt</div>

        <table class="table">
            <tr>
                <th>Date</th>
                <td>{{ \Carbon\Carbon::parse($topup->invested_at)->format('d M Y, h:i A') }}</td>
            </tr>
            <tr>
                <th>User Name</th>
                <td>{{ $user->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $user->email }}</td>
            </tr>
            <tr>
                <th>Plan</th>
                <td>{{ $plan->name }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td><strong>₹{{ number_format($topup->amount, 2) }}</strong></td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>TOPUP-{{ str_pad($topup->id, 6, '0', STR_PAD_LEFT) }}</td>
            </tr>
        </table>

        <div class="footer-note">
            Thank you for choosing Adrizaa United Pvt Ltd.<br>
            This receipt is system generated and does not require a signature.
        </div>
    </div>
</body>
</html>
