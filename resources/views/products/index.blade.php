@extends('layouts.admin') @section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-gray-800">📦 ကုန်ပစ္စည်းလက်ကျန် စာရင်း</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ ပစ္စည်းအသစ်ထည့်ရန်</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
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
                <tr class="align-middle">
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
@endsection