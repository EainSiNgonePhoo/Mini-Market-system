@extends('layouts.admin') 

@section('saleindex')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-success">📦 View Inventory</a>
        <a href="{{ route('sales.create') }}" class="btn btn-success">🛒 Open Counter / New Sale</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card bg-dark text-white mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">💰 Total Revenue</h5>
            <h2>{{ number_format($total_accounting) }} MMK</h2>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Sale Date & Time</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total Amount</th>
                        <th>Action</th>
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
                                {{ $item->quantity }} pcs<br>
                            @endforeach
                        </td>
                        
                        <td>
                            @foreach($order->items as $item)
                                {{ number_format($item->price) }} MMK<br>
                            @endforeach
                        </td>
                        
                        <td><strong>{{ number_format($order->total_amount) }} MMK</strong></td>
                        
                        <td>
                            <a href="{{ route('sales.show', $order->id) }}" target="_blank" class="btn btn-sm btn-success">📄 Print Receipt</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No sales records found for today.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection