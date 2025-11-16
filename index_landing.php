<?php
    $page_title = 'Gold Invest - Landing Page';
    include 'header.php';
?>
<!-- Hero Section -->
<header class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Selamat Datang di GOLD INVEST</h1>
                <p class="lead mb-3">Platform terpercaya untuk mengelola dan memantau investasi emas Anda — catat pembelian, pantau nilai, dan tetap aman.</p>
                <div class="hero-ctas">
                    <a href="login.php" class="btn btn-primary btn-lg me-2">Login</a>
                    <a href="register.php" class="btn btn-outline-secondary btn-lg">Register</a>
                </div>

                <div class="row stats mt-4">
                    <div class="col-4 text-center">
                        <div class="stat-number">1.000.000+</div>
                        <div class="stat-label">Pengguna</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Mitra</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Bank</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 py-4 text-center">
                <img src="gold1.jpg" alt="App Screenshot" class="img-fluid app-screenshot">
            </div>
        </div>
    </div>
</header>

<!-- Features Section -->
<section id="features" class="features">
    <div class="container">
        <h2 class="text-center mb-5">Fitur Kunci</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Secepat Kilat</h3>
                    <p>Pencatatan pembelian yang cepat dan mudah, tanpa proses berbelit.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h3>Aman & Terpercaya</h3>
                    <p>Data Anda disimpan secara aman. Privasi dan integritas adalah prioritas kami.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Analitik Sederhana</h3>
                    <p>Ringkasan portofolio dan statistik cepat untuk membantu keputusan investasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

        <div class="expanding-panels">
            <div class="panel-container">
                <div class="panel active" style="background-image: url('https://rondewitt.com/wp-content/uploads/2024/04/understanding_investor_behavior_and_gold.jpg')">
                    <h3>Invest in Gold</h3>
                </div>
                <div class="panel" style="background-image: url('https://buyingoldnow.com/wp-content/uploads/2025/05/Investing-in-Gold-Bullion-Beginners-Ultimate-Guide-2025.png')">
                    <h3>Potensi Terbesar</h3>
                </div>
                <div class="panel" style="background-image: url('https://rondewitt.com/wp-content/uploads/2024/04/gold_investment_tips_guide.jpg')">
                    <h3>Paling Berharga</h3>
                </div>
                <div class="panel" style="background-image: url('https://buyingoldnow.com/wp-content/uploads/2025/06/Gold-Price-Forecast-2026-Trends-Every-Investor-Should-Watch.jpeg')">
                    <h3>Harga Selalu Naik</h3>
                </div>
                <div class="panel" style="background-image: url('https://howtoinvest.gold/wp-content/uploads/2024/02/influence_on_investment_decisions.jpg')">
                    <h3>Terpercaya</h3>
                </div>
            </div>
        </div>

    <script src="script.js"></script>

<?php include 'footer.php'; ?>