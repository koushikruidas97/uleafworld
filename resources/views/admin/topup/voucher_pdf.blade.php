<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Interest Voucher</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
            color: #2E86C1;
        }
        .voucher-details {
            margin-bottom: 20px;
        }
        .voucher-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .voucher-details th, .voucher-details td {
            padding: 8px;
            text-align: left;
        }
        .voucher-details th {
            background: #f4f4f4;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Adrizaa United Pvt Ltd</h2>
        <p><strong>Monthly Interest Voucher</strong></p>
    </div>

    <div class="voucher-details">
        <table>
            <tr>
                <th>Investor Name:</th>
                <td>{{ $user->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Top-up ID:</th>
                <td>{{ $topup->id }}</td>
            </tr>
            <tr>
                <th>Plan:</th>
                <td>{{ $topup->plan->name ?? 'N/A' }} </td>
            </tr>
            <tr>
                <th>Invested Amount:</th>
                <td>₹{{ number_format($topup->amount, 2) }}</td>
            </tr>
            <tr>
                <th>Voucher Month:</th>
                <td>{{ $month_label }}</td>
            </tr>

            <tr>
                <th>Voucher Date:</th>
                <td>{{ $voucher_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Interest Amount:</th>
                <td>₹{{ number_format($interest, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        This is a system-generated voucher. For assistance, contact support@adrizaaunited.com
    </div>
</body>
</html>
