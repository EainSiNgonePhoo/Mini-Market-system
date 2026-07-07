<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS - Cashier</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

   </head>
<body class="bg-secondary"> -->
    @extends('layouts.admin') @section('salecreate')
    <div class="container mt-5" style="max-width: 700px;">
        <div class="card shadow">
            <div class="card-body">
                <h4>🛒 Mini-Market ကောင်တာ (ပစ္စည်းမျိုးစုံရောင်းရန်)</h4>
                <hr>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('sales.store') }}" method="POST">
                    @csrf
                    
                    <div id="product-list">
                        <div class="row g-2 mb-3 product-row">
                            <div class="col-md-7">
                                <label class="form-label">ကုန်ပစ္စည်း</label>
                                <select name="items[0][product_id]" class="form-select" required>
                                    <option value="">-- ပစ္စည်းရွေးရန် --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }} ({{ number_format($product->selling_price) }} MMK | စတော့: {{ $product->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">အရေအတွက်</label>
                                <input type="number" name="items[0][quantity]" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger w-100 remove-btn">ဖျက်</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-more-btn" class="btn btn-outline-primary mb-4">+ ပစ္စည်းထပ်ထည့်ရန်</button>

                    <button type="submit" class="btn btn-success w-100">🛒 အော်ဒါပိတ်မည် (ဘောင်ချာဖြတ်မည်)</button>
                    <a href="{{ route('sales.index') }}" class="btn btn-secondary w-100 mt-2">အရောင်းစာရင်းသို့ ပြန်သွားရန်</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        let itemIndex = 1;
        document.getElementById('add-more-btn').addEventListener('click', function() {
            let container = document.getElementById('product-list');
            let firstRow = document.querySelector('.product-row').cloneNode(true);
            
            // ရှင်သန်အောင် နာမည် Index ပြောင်းခြင်း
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
                    alert('အနည်းဆုံး ပစ္စည်းတစ်ခုတော့ ပါဝင်ရပါမည်။');
                }
            }
        });
    </script>

    @endsection
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html> -->