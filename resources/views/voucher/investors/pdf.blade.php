<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Interest Payment Receipt</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #eee;
            padding: 20px;
            margin: 0;
        }

        .receipt {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 0 6px rgba(0,0,0,0.1);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header img {
            max-height: 60px;
            margin-bottom: 8px;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .company-address {
            font-size: 14px;
            color: #555;
        }

        .receipt-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin: 20px 0;
            color: #007BFF;
            text-transform: uppercase;
            border-top: 2px dashed #ccc;
            border-bottom: 2px dashed #ccc;
            padding: 10px 0;
        }

        .details {
            margin-bottom: 25px;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            padding: 8px 4px;
            vertical-align: top;
        }

        .details .label {
            font-weight: bold;
            color: #333;
            width: 180px;
        }

        .amount-section {
            font-size: 16px;
            font-weight: bold;
            background: #f8f9fa;
            padding: 12px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .status.settled {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.unsettled {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .footer {
            font-size: 13px;
            text-align: right;
            color: #888;
            margin-top: 40px;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
            font-size: 14px;
        }

        .signature-line {
            display: inline-block;
            margin-top: 30px;
            border-top: 1px solid #333;
            width: 200px;
            text-align: center;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <div class="company-name">Uleaf World</div>
            <!--<div class="company-address">Burdhawam</div>-->
        </div>

        <div class="receipt-title">Interest Payment Receipt</div>

        <div class="details">
            <table>
                <tr>
                    <td class="label">Receipt Date:</td>
                    <td>{{ now()->format('d M, Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Investor Name:</td>
                    <td>{{ $investor->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Investment ID:</td>
                    <td>{{ $investment->id ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Investment Amount:</td>
                    <td>₹{{ number_format($investment->amount ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Investment Start Date:</td>
                    <td>{{ \Carbon\Carbon::parse($investment->start_date)->format('d M, Y') }}</td>
                </tr>
               
                <tr>
                    <td class="label">Plan Name:</td>
                    <td>{{ $investment->plan->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Interest Month:</td>
                    <td>{{ \Carbon\Carbon::parse($voucher->month)->format('F Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Status:</td>
                    <td>
                        @if($voucher->settled)
                            <span class="status settled">✔ Settled</span>
                        @else
                            <span class="status unsettled">✖ Not Settled</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="amount-section">
            Interest Amount Paid: ₹{{ number_format($voucher->interest_amount, 2) }}
        </div>

        <div class="signature">
            <div class="signature-line">Authorized Signature</div>
        </div>

        <div class="footer">
            This is a system generated receipt. No signature required.
        </div>
    </div>
</body>
</html>
