<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #BILL-{{ str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 40px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #f59e0b;
            font-size: 24px;
            margin: 0 0 5px 0;
        }
        .header p {
            color: #666;
            margin: 0;
        }
        .company-info {
            margin-bottom: 30px;
        }
        .customer-info {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #f59e0b;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .totals {
            float: right;
            width: 300px;
        }
        .totals table td {
            padding: 8px;
            border: none;
        }
        .totals table td:last-child {
            text-align: right;
        }
        .grand-total {
            font-weight: bold;
            font-size: 14px;
            color: #f59e0b;
        }
        .status-paid { color: #10b981; font-weight: bold; }
        .status-unpaid { color: #ef4444; font-weight: bold; }
        .footer {
            text-align: center;
            color: #999;
            font-size: 10px;
            margin-top: 50px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚡ POWERBILL</h1>
        <p>Electricity Billing Management System</p>
        <p>Kigali, Rwanda</p>
    </div>

    <div class="company-info">
        <table>
            <tr>
                <td style="width: 50%; border: none;">
                    <strong>Invoice:</strong> #BILL-{{ str_pad($bill->bill_id, 5, '0', STR_PAD_LEFT) }}<br>
                    <strong>Bill Date:</strong> {{ $bill->bill_date->format('M d, Y') }}<br>
                    <strong>Due Date:</strong> {{ $bill->due_date->format('M d, Y') }}<br>
                    <strong>Status:</strong> 
                    @if($bill->status === 'paid')
                        <span class="badge badge-success">PAID</span>
                    @elseif($bill->status === 'partial')
                        <span class="badge badge-warning">PARTIAL</span>
                    @else
                        <span class="badge badge-danger">UNPAID</span>
                    @endif
                </td>
                <td style="width: 50%; border: none; text-align: right;">
                    <strong>Meter No:</strong> {{ $bill->customer->meter_number }}<br>
                    <strong>Meter ID:</strong> #MT-{{ str_pad($bill->meter_id, 5, '0', STR_PAD_LEFT) }}
                </td>
            </tr>
        </table>
    </div>

    <div class="customer-info">
        <strong>Bill To:</strong><br>
        {{ $bill->customer->name }}<br>
        {{ $bill->customer->address }}<br>
        Phone: {{ $bill->customer->phone }}<br>
        Email: {{ $bill->customer->email }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: right;">Units (kWh)</th>
                <th style="text-align: right;">Rate (RWF)</th>
                <th style="text-align: right;">Amount (RWF)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Electricity Consumption ({{ $bill->bill_date->format('F Y') }})</td>
                <td style="text-align: right;">{{ number_format($bill->units_used, 2) }}</td>
                <td style="text-align: right;">{{ number_format($bill->price_per_unit, 2) }}</td>
                <td style="text-align: right;">{{ number_format($bill->amount, 2) }}</td>
            </tr>
            @if($bill->penalty > 0)
            <tr>
                <td colspan="3" style="text-align: right;">Late Payment Penalty</td>
                <td style="text-align: right;">{{ number_format($bill->penalty, 2) }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal</td>
                <td>{{ number_format($bill->amount, 2) }}</td>
            </tr>
            @if($bill->penalty > 0)
            <tr>
                <td>Penalty</td>
                <td>{{ number_format($bill->penalty, 2) }}</td>
            </tr>
            @endif
            <tr class="grand-total">
                <td>Total Due</td>
                <td>{{ number_format($bill->total_amount, 2) }} RWF</td>
            </tr>
            @if($bill->paid_amount > 0)
            <tr>
                <td>Paid Amount</td>
                <td style="color: #10b981;">{{ number_format($bill->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Balance</td>
                <td style="color: #ef4444;">{{ number_format($bill->balance, 2) }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div style="clear: both;"></div>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee;">
        <p><strong>Payment Terms:</strong> Payment is due within 30 days of the bill date.</p>
        <p><strong>Payment Methods:</strong> Cash, Mobile Money (MTN/Airtel), Bank Transfer</p>
    </div>

    <div class="footer">
        <p>⚡ PowerBill - Electricity Billing Management System</p>
        <p>Generated on {{ now()->format('M d, Y \\a\\t H:i') }} | This is a computer-generated invoice</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
