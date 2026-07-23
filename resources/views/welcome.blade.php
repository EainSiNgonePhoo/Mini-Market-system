<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MM-Market</title>
    
    <!-- အော့ဖ်လိုင်း Bootstrap CSS ချိတ်ဆက်ခြင်း -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
        }
        .welcome-card {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 550px;
            width: 100%;
        }
        .market-icon {
            font-size: 4.5rem;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }
        .btn-enter {
            background-color: #0d6efd;
            border: none;
            padding: 12px 35px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-enter:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>

    <div class="welcome-card mx-3">
        <div class="market-icon">🏪</div>
        <h1 class="fw-bold text-dark mb-2">MM-Market</h1>
        <p class="text-muted fs-5 mb-4">Mini-Market Management System မှ ကြိုဆိုပါသည်</p>
        
        <hr class="my-4 text-secondary opacity-25">
        
        <p class="text-secondary small mb-4">
            ကုန်ပစ္စည်းစာရင်းများ စစ်ဆေးရန်၊ POS အရောင်းကောင်တာ ဖွင့်လှစ်ရန်နှင့် 
            နေ့ချုပ်စာရင်းများ ကြည့်ရှုရန် အောက်ပါခလုတ်ကို နှိပ်၍ စနစ်အတွင်းသို့ ဝင်ရောက်ပါ။
        </p>
        
        <!-- Dashboard (Products Index) သို့ သွားမည့် ခလုတ် -->
        <!-- welcome.blade.php ထဲတွင် ပြင်ရန် -->
<a href="{{ route('login') }}" class="btn btn-primary btn-enter fw-semibold shadow-sm">
    စနစ်အတွင်းသို့ ဝင်ရန် 🚀
</a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>