<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Market Dashboard</title>
    
    <!-- ၁။ မူရင်း Bootstrap CSS ဖိုင် (အော့ဖ်လိုင်းသုံးရန်/အွန်လိုင်းသုံးရန်) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <!-- ၂။ ခင်ဗျား သီးသန့်ခွဲရေးထားတဲ့ ကိုယ်ပိုင် CSS ဖိုင် -->
    <link href="{{ asset('custom.css') }}" rel="stylesheet">
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            
            <!-- 🌟 Sidebar အပိုင်း (တစ်ခုတည်းသာ ထားရှိထားပါသည်) -->
            <div class="col-md-2 px-0 sidebar d-flex flex-column min-vh-100">
                <h5 class="text-center my-3 text-primary fw-bold">🛒 MM-Market</h5>
                
                <!-- 👑 Admin သာ မြင်ရမည့် Menu -->
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('products.index') }}" class="{{ Request::is('products*') ? 'active' : '' }}">
                        📦 ကုန်ပစ္စည်းစာရင်း
                    </a>
                @endif

                <!-- 🛒 Admin ရော Cashier ရော ကြည့်နိုင်သည့် POS Menu -->
                <a href="{{ route('sales.create') }}" class="{{ Request::is('sales/create') ? 'active' : '' }}">
                    🛒 POS ကောင်တာ
                </a>

                <!-- 📊 Admin သာ မြင်ရမည့် နေ့ချုပ် Menu -->
                @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('sales.index') }}" class="{{ Request::is('sales') ? 'active' : '' }}">
                        📊 အရောင်းနှင့် နေ့ချုပ်
                    </a>
                @endif

                <!-- 👤 ဝင်ထားသည့် User နာမည်နှင့် Logout ခလုတ် (အောက်ဆုံးတွင် ကပ်ထားမည်) -->
                <div class="mt-auto p-3 border-top border-secondary">
                    <div class="text-light small mb-2 text-truncate">
                        👤 {{ Auth::user()->name ?? 'User' }} 
                        <span class="badge bg-info text-dark ms-1">{{ Auth::user()->role ?? '' }}</span>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                            🚪 Logout ထွက်မည်
                        </button>
                    </form>
                </div>
            </div>

            <!-- 🌟 Main Content အပိုင်း -->
            <div class="col-md-10 px-0">
                <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1 fs-5">🏪 Mini-Market Management System</span>
                        <div class="text-muted">ယနေ့စံတော်ချိန်: {{ date('d M Y') }}</div>
                    </div>
                </nav>

                <div class="content-area">
                    @yield('content')
                    @yield('salecreate')
                    @yield('saleindex')
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>