@extends('layouts.admin') 

@section('salecreate')
<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow">
        <div class="card-body">
            <h4>🛒 Mini-Market Counter (POS Checkout)</h4>
            <hr>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('sales.store') }}" method="POST">
                @csrf
                
                <div id="product-list">
                    <div class="row g-2 mb-3 product-row">
                        <div class="col-md-7">
                            <label class="form-label">Select Product</label>
                            <select name="items[0][product_id]" class="form-select" required>
                                <option value="">-- Choose Item --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} ({{ number_format($product->selling_price) }} MMK | Stock: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="items[0][quantity]" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger w-100 remove-btn">Remove</button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-more-btn" class="btn btn-outline-primary mb-4">+ Add More Item</button>

                <button type="submit" class="btn btn-success w-100">🛒 Complete Order (Checkout)</button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary w-100 mt-2">Back to Sales List</a>
            </form>
        </div>
    </div>
</div>

<script>
    let itemIndex = 1;
    document.getElementById('add-more-btn').addEventListener('click', function() {
        let container = document.getElementById('product-list');
        let firstRow = document.querySelector('.product-row').cloneNode(true);
        
        // Update index for cloned dynamic fields
        firstRow.querySelector('select').name = `items[${itemIndex}][product_id]`;
        firstRow.querySelector('select').value = "";
        firstRow.querySelector('input').name = `items[${itemIndex}][quantity]`;
        firstRow.querySelector('input').value = "1";
        
        container.appendChild(firstRow);
        itemIndex++;
    });

    document.getElementById('product-list').addEventListener('click', function(e) {
        if(e.target.classList.contains('remove-btn')) {
            let rows = document.querySelectorAll('.product-row');
            if(rows.length > 1) {
                e.target.closest('.product-row').remove();
            } else {
                alert('At least one item must be included in the order.');
            }
        }
    });
</script>

@endsection