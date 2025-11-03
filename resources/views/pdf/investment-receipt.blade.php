<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
             font-family: 'DejaVu Sans', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            font-size: 14px;
            color: #333;
        }
        .receipt-box {
            background: #ffffff;
            max-width: 700px;
            margin: auto;
            padding: 30px 40px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .header {
            border-bottom: 2px solid #0066cc;
            padding-bottom: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        .header h2 {
            color: #0066cc;
            margin: 0;
        }
        .header h4 {
            color: #444;
            margin-top: 5px;
            font-weight: normal;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-weight: bold;
            color: #444;
            margin-bottom: 8px;
            border-left: 4px solid #0066cc;
            padding-left: 10px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 10px;
            vertical-align: top;
        }
        .info-table td.label {
            width: 35%;
            font-weight: bold;
            color: #555;
        }
        .footer {
            margin-top: 40px;
            font-size: 13px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="receipt-box">
        <div class="header">
            <h2>Uleaf World</h2>
            <h4>Investment Payment Receipt</h4>
        </div>

        <div class="section">
            <div class="section-title">Investor Details</div>
            <table class="info-table">
                <tr>
                    <td class="label">Name:</td>
                    <td>{{ $investment->investor->name }}</td>
                </tr>
                <tr>
                    <td class="label">Email:</td>
                    <td>{{ $investment->investor->email }}</td>
                </tr>
                <tr>
                    <td class="label">Investor ID:</td>
                    <td>{{ $investment->investor->id }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Investment Details</div>
            <table class="info-table">
                <tr>
                    <td class="label">Plan:</td>
                    <td>{{ $investment->plan->name }}</td>
                </tr>
                <tr>
                    <td class="label">Amount:</td>
                    <td>₹{{ number_format($investment->amount, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Invested At:</td>
                    <td>{{ \Carbon\Carbon::parse($investment->invested_at)->format('d M Y, h:i A') }}</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Receipt Info</div>
            <table class="info-table">
                <tr>
                    <td class="label">Receipt ID:</td>
                    <td>INV#{{ $investment->id }}</td>
                </tr>
                <tr>
                    <td class="label">Generated At:</td>
                    <td>{{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Thank you for investing with us. For any queries, contact support@adrizaaunited.com<br>
            © {{ date('Y') }} Adrizaa United Pvt Ltd. All rights reserved.
        </div>
    </div>
</body>
</html>
