<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Voucher #{{ $order->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; width: 80mm; margin: 0 auto; padding: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .item-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .item-table th { border-bottom: 1px dashed #000; padding: 5px 0; text-align: left; }
        .item-table td { padding: 5px 0; }
        .btn-print { background-color: #28a745; color: white; border: none; padding: 8px; width: 100%; cursor: pointer; border-radius: 5px; margin-bottom: 10px; }
        @media print { .btn-print { display: none; } }
    </style>
</head>
<body>

    <button class="btn-print" onclick="window.print()">🖨️ ဘောင်ချာ Print ထုတ်မည်</button>

    <div class="text-center">
        <h3>Eain Si MINI-MARKET Store</h3>
        <p>အမှတ် (၁၂၃)၊ ကလောမြို့</p>
    </div>

    <div class="line"></div>
    <p>Voucher No: #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
    <p>ရက်စွဲ: {{ $order->created_at->format('d/m/Y h:i A') }}</p>
    <div class="line"></div>

    <table class="item-table">
        <thead>
            <tr>
                <th>ပစ္စည်းအမည်</th>
                <th class="text-center">ခုရေ</th>
                <th class="text-right">ကျသင့်ငွေ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}<br><small>({{ number_format($item->price) }} x {{ $item->quantity }})</small></td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->subtotal) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="line"></div>
    <table style="width: 100%; font-size: 14px; font-weight: bold;">
        <tr>
            <td>စုစုပေါင်း ကျသင့်ငွေ:</td>
            <td class="text-right">{{ number_format($order->total_amount) }} MMK</td>
        </tr>
    </table>
    <div class="line"></div>

    <div class="text-center" style="font-size: 12px; margin-top: 15px;">
        <p>ဝယ်ယူအားပေးမှုကို ကျေးဇူးတင်ပါသည်!</p>
    </div>
</body>
</html>