<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Market Dashboard</title>
    
    <!-- ၁။ မူရင်း Bootstrap CSS ဖိုင် (အော့ဖ်လိုင်းသုံး) -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- ၂။ ခင်ဗျား သီးသန့်ခွဲရေးထားတဲ့ ကိုယ်ပိုင် CSS ဖိုင် -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 px-0 sidebar">
                <h5 class="text-center mb-4 text-primary">🛒 MM-Market</h5>
                <a href="{{ route('products.index') }}" class="{{ Request::is('products*') ? 'active' : '' }}">📦 ကုန်ပစ္စည်းစာရင်း</a>
                <a href="{{ route('sales.create') }}" class="{{ Request::is('sales/create') ? 'active' : '' }}">🛒 POS ကောင်တာဖွင့်ရန်</a>
                <a href="{{ route('sales.index') }}" class="{{ Request::is('sales') ? 'active' : '' }}">📊 အရောင်းနှင့် နေ့ချုပ်</a>
            </div>

            <div class="col-md-10 px-0">
                <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1 fs-5">🏪 Mini-Market Management System</span>
                        <div class="text-muted">ယနေ့စံတော်ချိန်: {{ date('d M Y') }}</div>
                    </div>
                </nav>

                <div class="content-area">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

</body>
</html>