<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini-Market - Sales & Accounting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background-color: #ddd8e2;"> -->
     @extends('layouts.admin') @section('saleindex')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📊 အရောင်းမှတ်တမ်း</h2>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">📦 ပစ္စည်းစာရင်း ပြန်ကြည့်ရန်</a>
                <a href="{{ route('sales.create') }}" class="btn btn-success">🛒 ကောင်တာဖွင့် / ပစ္စည်းရောင်းရန်</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card bg-success text-white mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">💰 စုစုပေါင်း အရောင်းရငွေ (Total Revenue)</h5>
                <h2>{{ number_format($total_accounting) }} MMK</h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            
                            <th>ရောင်းရသည့်အချိန်</th>
                            <th>ပစ္စည်းနာမည်</th>
                            <th>အရေအတွက်</th>
                            <th>တစ်ခုချင်းစီ၏ ရောင်းဈေး</th>
                            <th>စုစုပေါင်းကျသင့်ငွေ</th>
                            <th>လုပ်ဆောင်ချက်</th>
                        </tr>
                    </thead>
                    <tbody>
                                            @forelse($orders as $order)
                        <tr class="align-middle">
                            <td>{{ $order->created_at->format('d M Y - h:i A') }}</td>
                            
                            <td>
                                @foreach($order->items as $item)
                                    • {{ $item->product->name }}<br>
                                @endforeach
                            </td>
                            
                            <td>
                                @foreach($order->items as $item)
                                    {{ $item->quantity }} ခု<br>
                                @endforeach
                            </td>
                            
                            <td>
                                @foreach($order->items as $item)
                                    {{ number_format($item->price) }} MMK<br>
                                @endforeach
                            </td>
                            
                            <td><strong>{{ number_format($order->total_amount) }} MMK</strong></td>
                            
                            <td>
                                <a href="{{ route('sales.show', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">📄 ဘောင်ချာထုတ်ရန်</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">ဒီနေ့ အရောင်းစာရင်း မရှိသေးပါ။</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html> -->