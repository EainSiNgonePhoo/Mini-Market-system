<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MM-Market</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* 🌟 1. Hero Section (Full Screen) */
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #32bdcf 100%);
            color: white;
            min-height: calc(100vh - 56px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* 🌟 2. About Section (Full Screen) */
        #about {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 0;
        }

        /* Nav Link Hover & Active Effect */
        .navbar-nav .nav-link {
            transition: all 0.3s ease-in-out;
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #ffc107 !important;
            font-weight: bold;
        }

        /* Feature Box & Contact Card Hover Effects */
        .feature-box {
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background: #14a4cb;
            color: white;
            height: 100%;
            transition: transform 0.2s ease-in-out;
        }
        .feature-box:hover {
            transform: translateY(-5px);
        }

        .contact-card {
            transition: all 0.3s ease;
        }
        .contact-card:hover {
            border-color: #0d6efd !important;
            box-shadow: 0 6px 15px rgba(13, 110, 253, 0.15);
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-light">

    <!-- 1️⃣ Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">🛒 MM-Market</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-outline-light px-4 fw-bold" href="{{ route('login') }}">🔑 Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2️⃣ Hero Banner (Full Screen) -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">MM-Market POS & Accounting System</h1>
            <p class="lead mb-4">Retail Point of Sale and Inventory Management System</p>
            <a href="{{ route('login') }}" class="btn btn-warning btn-lg fw-bold px-5 py-3 shadow">
                Get Started 🚀
            </a>
        </div>
    </section>

    <!-- 3️⃣ About Us Section (Full Screen) -->
    <section id="about">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">About MM-Market</h2>
                <p class="text-muted col-md-8 mx-auto">
                    MM-Market is a smart, user-friendly Point of Sale (POS) and inventory management system designed specifically for retail stores, mini-marts, and grocery shops.
                </p>
            </div>

            <h4 class="fw-bold text-dark mb-4 text-center">✨ Key Features</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="fs-1 mb-2">🛒</div>
                        <h5 class="fw-bold">Fast POS Counter</h5>
                        <p class="small mb-0">Process transactions in seconds using barcode scanning or instant search capabilities.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="fs-1 mb-2">📦</div>
                        <h5 class="fw-bold">Accurate Inventory Control</h5>
                        <p class="small mb-0">Manage product details, adjust prices, and track stock levels automatically in real time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box text-center">
                        <div class="fs-1 mb-2">👥</div>
                        <h5 class="fw-bold">Role-Based Access Control</h5>
                        <p class="small mb-0">Separate roles for Admins and Cashiers to secure system pages and data operations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4️⃣ Contact Section -->
    <section id="contact" class="py-5 bg-white border-top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h2 class="fw-bold text-primary mb-3">Contact Us</h2>
                    <p class="text-muted mb-4">Feel free to reach out to us for system support or inquiries.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 border rounded contact-card bg-light">
                                <h6>📍 Address</h6>
                                <small class="text-muted">Taunggyi, Shan State</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded contact-card bg-light">
                                <h6>📞 Phone</h6>
                                <small class="text-muted">+95 9 123 456 789</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded contact-card bg-light">
                                <h6>✉️ Email</h6>
                                <small class="text-muted">support@mmmarket.com</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5️⃣ Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <small>© {{ date('Y') }} MM-Market Management System. All rights reserved.</small>
        </div>
    </footer>

    <!-- Active Link Switch Script -->
    <script>
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            link.addEventListener('click', function () {
                document.querySelectorAll('.navbar-nav .nav-link').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>