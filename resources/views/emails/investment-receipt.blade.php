<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .header {
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #0066cc;
        }
        .section {
            margin-bottom: 20px;
        }
        .section h4 {
            margin-bottom: 5px;
            color: #555;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .details-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
        }
        .footer {
            font-size: 13px;
            color: #777;
            text-align: center;
            margin-top: 30px;
        }
        .highlight {
            font-weight: bold;
            color: #000;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Investment Payment Receipt</h2>
        <p>Date: {{ \Carbon\Carbon::now()->format('d M, Y') }}</p>
    </div>

    <div class="section">
        <h4>Investor Details</h4>
        <table class="details-table">
            <tr>
                <td>Name:</td>
                <td class="highlight">{{ $investor->name }}</td>
            </tr>
            <tr>
                <td>Email:</td>
                <td>{{ $investor->email }}</td>
            </tr>
            <tr>
                <td>Investor ID:</td>
                <td>{{ $investor->user_id ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h4>Investment Details</h4>
        <table class="details-table">
            <tr>
                <td>Plan Name:</td>
                <td>{{ $plan->name }}</td>
            </tr>
            <tr>
                <td>Amount Invested:</td>
                <td class="highlight">₹ {{ number_format($investment->amount, 2) }}</td>
            </tr>
            <tr>
                <td>Investment ID:</td>
                <td>{{ $investment->id }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Thank you for choosing Uleaf World<br>
        For support, contact us at support@uleafworld.com
    </div>
</div>
</body>
</html>
