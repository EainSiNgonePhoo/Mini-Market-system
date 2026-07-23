<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    body { background-color: #91b7dc;  }
</style>
<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shaw">
            <div class="card-body">
                <h4> ကုန်ပစ္စည်းအသစ် ထည့်သွင်းရန်</h4>
                <hr>
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">ကုန်ပစ္စည်း ကုဒ် (Product Code)</label>
                    
                        <input type="text" name="product_code" class="form-control" placeholder="pro-001" required>
                        
                    </div>
                    <div class="mb-3">
                     <label class="form-label">ပစ္စည်းနာမည် (Product Name)</label>
                    <input type="text" name="name" class="form-control" placeholder="အချိုရည်၊ မုန့်..." required>   

                    </div>
                    <div class="row">
                            <div class="col-md-6 mb-3">
                            <label class="form-label">ဝယ်ရင်းဈေး (Buying Price)</label>
                            <input type="number" name="buying_price" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ရောင်းဈေး (Selling Price)</label>
                            <input type="number" name="selling_price" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">စတော့အရေအတွက် (Initial Stock)</label>
                        <input type="number" name="stock" class="form-control" value="0" required>
                    </div>
                        <button type="submit" class="btn btn-success w-100">သိမ်းဆည်းမည်</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary w-100 mt-2">နောက်သို့</a>
                </form>

            </div>

        </div>

    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>