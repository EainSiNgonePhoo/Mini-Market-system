@extends('layouts.admin')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-body">
            <h4>📦 Restock / Edit Product</h4>
            <hr>
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Product Code</label>
                    <input type="text" class="form-control" value="{{ $product->product_code }}" readonly disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" value="{{ $product->name }}" readonly disabled>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Buying Price</label>
                        <input type="number" name="buying_price" class="form-control" value="{{ $product->buying_price }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Selling Price</label>
                        <input type="number" name="selling_price" class="form-control" value="{{ $product->selling_price }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Stock</label>
                    <input type="text" class="form-control" value="{{ $product->stock }} pcs" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label text-success fw-bold">+ Add Stock Quantity</label>
                    <input type="number" name="add_stock" class="form-control border-success" value="0" min="0" required>
                </div>

                <button type="submit" class="btn btn-success w-100">Save Changes</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary w-100 mt-2">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection