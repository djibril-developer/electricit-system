<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; margin: 0; padding: 0; background: #0f172a; }
        .container { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .header { text-align: center; padding: 30px 0; border-bottom: 2px solid #f59e0b; }
        .header h1 { color: #f59e0b; font-size: 24px; margin: 0; }
        .header p { color: #94a3b8; font-size: 14px; margin: 5px 0 0; }
        .content { padding: 30px 0; color: #e2e8f0; }
        .content h2 { color: #f1f5f9; font-size: 18px; margin: 0 0 15px; }
        .content p { color: #94a3b8; font-size: 14px; line-height: 1.6; margin: 0 0 15px; }
        .bill-details { background: #1e293b; border-radius: 12px; padding: 24px; margin: 20px 0; border: 1px solid #334155; }
        .bill-details table { width: 100%; border-collapse: collapse; }
        .bill-details td { padding: 10px 0; border-bottom: 1px solid #334155; font-size: 14px; }
        .bill-details td:last-child { text-align: right; color: #f1f5f9; font-weight: bold; }
        .bill-details .label { color: #94a3b8; font-weight: normal; }
        .total-row td { border-bottom: none !important; padding-top: 15px; font-size: 16px; }
        .total-row td:last-child { color: #f59e0b; font-size: 18px; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: bold; }
        .status-unpaid { background: #7f1d1d; color: #fca5a5; }
        .status-paid { background: #064e3b; color: #6ee7b7; }
        .button { display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #d97706, #f59e0b); color: #fff; text-decoration: none; border-radius: 10px; font-weight: bold; font-size: 14px; margin: 10px 0; }
        .footer { text-align: center; padding: 20px 0; border-top: 1px solid #334155; }
        .footer p { color: #475569; font-size: 12px; margin: 5px 0; }
        .alert-box { background: #7f1d1d; border: 1px solid #991b1b; border-radius: 8px; padding: 12px 16px; margin: 15px 0; color: #fca5a5; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚡ PowerBill</h1>
            <p>Electricity Billing Management System</p>
        </div>

        <div class="content">
            @if($type === 'overdue')
                <div class="alert-box">⚠️ This bill is past due. Immediate payment is required to avoid service disconnection.</div>
            @endif

            <h2>@if($type === 'receipt') ✅ Payment Receipt @elseif($type === 'overdue') ⚠️ Overdue Notice @else 📄 Bill Reminder @endif</h2>

            <p>Dear <strong>{{ $bill->customer->name }}</strong>,</p>

            @if($type === 'receipt')
                <p>Thank you for your payment. Here is your payment receipt for the electricity bill.</p>
            @elseif($type === 'overdue')
                <p>This is a reminder that your electricity bill is now <strong>past due</strong>. Please make payment immediately to avoid late penalties and service interruption.</p>
            @else
                <p>This is a friendly reminder that your electricity bill is due soon. Please ensure timely payment to avoid late fees.</p>
            @endif

            <div class="bill-details">
                <table>
                    <tr>
                        <td class="label">Bill Number</td>
                        <td>#{{ str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Meter Number</td>
                        <td>{{ $bill->customer->meter_number }}</td>
                    </tr>
                    <tr>
                        <td class="label">Bill Date</td>
                        <td>{{ $bill->bill_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Due Date</td>
                        <td>{{ $bill->due_date->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Units Consumed</td>
                        <td>{{ number_format($bill->units_used, 2) }} kWh</td>
                    </tr>
                    <tr>
                        <td class="label">Status</td>
                        <td><span class="status-badge status-unpaid">Unpaid</span></td>
                    </tr>
                    <tr class="total-row">
                        <td class="label">Total Amount Due</td>
                        <td>{{ number_format($bill->total_amount, 2) }} RWF</td>
                    </tr>
                </table>
            </div>

            <p style="text-align: center; margin: 25px 0;">
                <a href="{{ route('bills.show', $bill) }}" class="button">View Bill Online</a>
            </p>

            <p><strong>Payment Options:</strong></p>
            <p style="font-size: 13px; color: #64748b;">
                • Cash at any PowerBill office<br>
                • Mobile Money (MTN / Airtel)<br>
                • Bank Transfer
            </p>

            <p style="font-size: 13px; color: #475569; margin-top: 20px;">
                If you have already made payment, please ignore this message.<br>
                For any questions, contact our support team.
            </p>
        </div>

        <div class="footer">
            <p>⚡ PowerBill — Electricity Billing Management System</p>
            <p>Kigali, Rwanda | support@powerbill.com | +250 788 000 000</p>
            <p>© {{ date('Y') }} PowerBill. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
