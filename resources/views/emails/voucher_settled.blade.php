<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voucher Settled</title>
</head>
<body>
    <h2 style="color: #2E86C1;">Uleaf World</h2>
    <p>Dear {{ $topup->user->name ?? 'Investor' }},</p>

    <p>We are pleased to inform you that your interest voucher has been successfully settled.</p>

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; margin-top: 10px;">
        <tr><th>Topup ID</th><td>{{ $topup->id }}</td></tr>
        <tr><th>Plan</th><td>{{ $topup->plan->name ?? 'N/A' }}</td></tr>
        <tr><th>Investment</th><td>₹{{ number_format($topup->amount, 2) }}</td></tr>
        <tr><th>Voucher Month</th><td>{{ $monthLabel }}</td></tr>
        <tr><th>Voucher Date</th><td>{{ $voucherDate->format('d M Y') }}</td></tr>
        <tr><th>Interest Amount</th><td>₹{{ number_format($interest, 2) }}</td></tr>
    </table>

    <p style="margin-top: 15px;">Thank you for choosing Uleaf World.<br>
    For any queries, feel free to contact us.</p>

    <p>Regards,<br>Team Adrizaa</p>
</body>
</html>
