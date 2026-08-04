@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0 text-gray-800">📦 Inventory List</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add New Item</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Code</th>
                    <th>Item Name</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>In Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                      
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="align-middle">
                    <td><code>{{ $product->product_code }}</code></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->buying_price) }} MMK</td>
                    <td>{{ number_format($product->selling_price) }} MMK</td>
                    <td><strong>{{ $product->stock }}</strong> pcs</td>
                    <td>
                        @if($product->stock > 5)
                            <span class="badge bg-success">In Stock</span>
                        @elseif($product->stock > 0)
                            <span class="badge bg-warning text-dark">Low Stock</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning fw-bold">
                            ✏️ Restock / Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">No products found. Please add a new product.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection