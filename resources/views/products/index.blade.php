<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini-Market - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📦 ကုန်ပစ္စည်းလက်ကျန် စာရင်း</h2>
            <div>
                <a href="{{ route('sales.index') }}" class="btn btn-dark">📊 အရောင်းနှင့် နေ့ချုပ်စာရင်း</a>
                <a href="{{ route('products.create') }}" class="btn btn-primary">+ ပစ္စည်းအသစ်ထည့်ရန်</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>ကာ့ဒ်နံပါတ် (Code)</th>
                            <th>ပစ္စည်းနာမည်</th>
                            <th>ဝယ်ရင်းဈေး</th>
                            <th>ရောင်းဈေး</th>
                            <th>လက်ကျန်စတော့</th>
                            <th>အခြေအနေ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td><code>{{ $product->product_code }}</code></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ number_format($product->buying_price) }} MMK</td>
                            <td>{{ number_format($product->selling_price) }} MMK</td>
                            <td><strong>{{ $product->stock }}</strong> ခု</td>
                            <td>
                                @if($product->stock > 5)
                                    <span class="badge bg-success">စတော့လုံလောက်သည်</span>
                                @elseif($product->stock > 0)
                                    <span class="badge bg-warning text-dark">စတော့နည်းနေသည်</span>
                                @else
                                    <span class="badge bg-danger">စတော့ပြတ်နေသည်</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">ကုန်ပစ္စည်း မရှိသေးပါ။ အသစ်ထည့်ပေးပါ။</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>