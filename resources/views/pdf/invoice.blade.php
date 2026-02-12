<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .company-details { text-align: right; }
        .invoice-details { margin-bottom: 20px; }
        table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        table td { padding: 5px; vertical-align: top; }
        table tr td:nth-child(2) { text-align: right; }
        .heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .item td { border-bottom: 1px solid #eee; }
        .total td { border-top: 2px solid #eee; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <div>
                <h1>INVOICE</h1>
            </div>
            <div class="company-details">
                <strong>{{ $company['name'] }}</strong><br>
                {{ $company['address'] }}<br>
                {{ $company['email'] }}<br>
                {{ $company['phone'] }}
            </div>
        </div>

        <div class="invoice-details">
            <strong>Bill To:</strong><br>
            {{ $order->user->name ?? 'Guest' }}<br>
            {{ $order->address->address_line_1 ?? '' }}<br>
            {{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }} {{ $order->address->postal_code ?? '' }}<br>
            {{ $order->user->email ?? '' }}<br>
            <br>
            <strong>Invoice #:</strong> {{ $order->order_number }}<br>
            <strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}<br>
            <strong>Status:</strong> {{ ucfirst($order->status) }}
        </div>

        <table>
            <tr class="heading">
                <td>Item</td>
                <td>Price</td>
                <td>Qty</td>
                <td>Total</td>
            </tr>

            @foreach($order->items as $item)
            <tr class="item">
                <td>{{ $item->product->name ?? 'Unknown Item' }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach

            <tr class="total">
                <td colspan="3">Subtotal</td>
                <td>${{ number_format($order->subtotal, 2) }}</td>
            </tr>
            @if($order->tax_total > 0)
            <tr class="total">
                <td colspan="3">Tax</td>
                <td>${{ number_format($order->tax_total, 2) }}</td>
            </tr>
            @endif
            @if($order->shipping_total > 0)
            <tr class="total">
                <td colspan="3">Shipping</td>
                <td>${{ number_format($order->shipping_total, 2) }}</td>
            </tr>
            @endif
            <tr class="total">
                <td colspan="3">Total</td>
                <td>${{ number_format($order->grand_total, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
