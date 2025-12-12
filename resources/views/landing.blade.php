<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Beres - Servis Tanpa Drama</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #0a0a0a; /* Hitam pekat */
            color: white;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden; /* Hilangkan scroll samping */
        }

        /* NAVBAR */
        .navbar {
            padding-top: 20px;
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
            font-size: 1.2rem;
        }
        .btn-nav {
            border-radius: 20px;
            padding: 5px 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .btn-signup {
            background-color: #1a1a1a;
            color: white;
            border: 1px solid #333;
        }
        .btn-login {
            background-color: #808080; /* Abu-abu sesuai gambar */
            color: white;
            border: none;
            margin-left: 10px;
        }

        /* HERO SECTION */
        .hero-section {
            padding: 60px 20px;
            position: relative;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .hero-title span {
            color: #d1d1d1; /* Warna abu terang untuk variasi */
        }
        .hero-subtitle {
            margin-top: 15px;
            color: #b0b0b0;
            font-size: 1rem;
            max-width: 400px;
        }
        /* Placeholder untuk Gambar Obeng 3D */
        .wrench-img {
            max-width: 100%;
            height: auto;
            transform: rotate(-10deg);
            /* Kalau punya gambar asli, ganti src img di bawah */
        }

        /* FEATURES BOX */
        .feature-box {
            border: 1px solid #444;
            border-radius: 20px;
            padding: 30px;
            margin-top: 50px;
            background: linear-gradient(180deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0) 100%);
            position: relative;
        }
        .feature-title {
            color: #d4a056; /* Warna emas/oranye dikit sesuai gambar */
            font-weight: 700;
            margin-bottom: 20px;
        }
        .feature-list li {
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #ddd;
        }

        /* SOCIAL PROOF */
        .social-proof-section {
            padding: 50px 0;
        }
        .testimonial-card {
            background-color: #2a2a2a; /* Abu gelap */
            border-radius: 15px;
            padding: 20px;
            font-size: 0.85rem;
            color: #ccc;
            height: 100%;
        }

        /* FOOTER / CTA */
        .footer-cta {
            margin-top: 30px;
            padding: 40px 0;
            position: relative;
        }
        .download-btn {
            border: 1px solid white;
            border-radius: 10px;
            padding: 15px;
            width: 100%;
            text-align: center;
            color: white;
            text-decoration: none;
            display: block;
            background: transparent;
            font-weight: 600;
        }
        .gear-img {
            width: 150px;
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-houses-fill"></i> Rumah Beres
        </a>
        <div class="ms-auto">
            <a href="{{ url('/register-option') }}" class="btn btn-nav btn-signup">Sign Up</a>
            <a href="{{ url('/login-option') }}" class="btn btn-nav btn-login">Login</a>
        </div>
    </nav>

    <div class="container">
        <div class="row align-items-center hero-section">
            <div class="col-md-7 z-1"> <h1 class="hero-title">
                    Wujudkan <span style="color: #888;">Servis</span><br>
                    Perabotan <span>Tanpa</span><br>
                    Drama!
                </h1>
                <p class="hero-subtitle">
                    Satu langkah lagi menuju perabotan yang terawat.
                </p>
                <hr style="width: 100px; border: 2px solid white; opacity: 1;">
            </div>

            <div class="col-md-5 text-center">
                <i class="bi bi-tools" style="font-size: 10rem; color: #ccc;"></i>
                </div>
        </div>

        <div class="feature-box">
            <h4 class="mb-1" style="color: #888;">Mengapa Harus</h4>
            <h3 class="feature-title" style="color: white;">Rumah Beres?</h3>
            
            <ul class="list-unstyled feature-list mt-4">
                <li>
                    <strong>• AI Diagnostic & Transparent:</strong> 
                    "Ketahui estimasi biaya di awal. Tidak ada mark-up harga tiba-tiba".
                </li>
                <li>
                    <strong>• Teknisi Terverifikasi:</strong> 
                    "Semua teknisi bersertifikat dan telah melalui proses verifikasi ketat".
                </li>
                <li>
                    <strong>• Layanan Fleksibel:</strong> 
                    "Pilih solusi sesuai budget: AI Check, Video Call, atau Kunjungan Langsung".
                </li>
            </ul>
        </div>

        <div class="social-proof-section">
            <h4 class="fw-bold mb-4">Social Proof</h4>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="testimonial-card">
                        "Awalnya takut dipatok harga mahal servis AC, tapi pakai Rumah Beres estimasinya pas dan transparan. Teknisi sangat sopan!"
                        <br><br>
                        <strong>- Rizka, Bekasi</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card">
                        "Fitur AI Check-nya ngebantu banget buat tau kerusakan awal kulkas saya. Jadi gak bingung pas teknisi dateng."
                        <br><br>
                        <strong>- Gilang, Purwakarta</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-cta pb-5">
            <a href="#" class="download-btn mb-5">
                Download The <strong>Rumah Beres</strong><br>
                Official App Only On Store
            </a>

            <div class="row align-items-end">
                <div class="col-6">
                     <i class="bi bi-gear-wide-connected" style="font-size: 8rem; color: #666;"></i>
                     </div>
                <div class="col-6 text-end">
                    <i class="bi bi-house-check-fill" style="font-size: 3rem; color: white;"></i>
                </div>
            </div>
        </div>

    </div>

</body>
</html>