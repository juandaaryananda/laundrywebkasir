<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Laundry | Maju Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2b8b8b;
            --primary-dark: #1e6363;
            --secondary: #4eb6b6;
            --accent: #1abc9c;
            --accent-soft: rgba(26, 188, 156, 0.12);
            --dark-bg: #0f172a;
            --nav-dark-teal: rgba(20, 55, 55, 0.9); 
            --mint-light: #76c7c0;
            --card-white: rgba(255, 255, 255, 0.98);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--dark-bg); color: #ffffff; overflow-x: hidden; }
        
        .fw-extrabold { font-weight: 800; }
        .tracking-tight { letter-spacing: -0.03em; }
        .tracking-wide { letter-spacing: 0.05em; }

        .page-bg {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.97), rgba(43, 139, 139, 0.85)),
                        url('<?= base_url("assets/Images/laundry1.jpg"); ?>') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }
        .page-bg::before {
            content: ''; position: absolute; top:0; left:0; width:100%; height:100%;
            background-image: linear-gradient(rgba(26, 188, 156, 0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(26, 188, 156, 0.04) 1px, transparent 1px);
            background-size: 30px 30px; pointer-events: none; z-index: 1;
        }

        /* NAVBAR ORIGINAL */
        .nav-custom-premium {
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1050; padding: 16px 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .nav-custom-premium.scrolled { padding: 10px 0; }
        .nav-custom-premium.scrolled .nav-container-box {
            background: var(--nav-dark-teal) !important; backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(118, 199, 192, 0.25); border-radius: 100px; padding: 8px 28px; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.4);
        }
        .nav-container-box { width: 100%; display: flex; align-items: center; justify-content: space-between; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); padding: 0 15px; }
        .navbar-brand-custom { font-weight: 800; font-size: 1.25rem; letter-spacing: -0.5px; text-decoration: none; display: flex; align-items: center; color: #ffffff !important; transition: all 0.3s ease; }
        .navbar-brand-custom:hover { color: var(--mint-light) !important; text-shadow: 0 0 10px rgba(118, 199, 192, 0.5); }
        .nav-menu-wrapper { display: flex; align-items: center; gap: 5px; list-style: none; margin: 0; padding: 0; }
        .nav-link-custom { color: rgba(255, 255, 255, 0.85) !important; font-weight: 600; font-size: 0.9rem; text-decoration: none; padding: 8px 18px; border-radius: 50px; transition: all 0.3s ease; }
        .nav-link-custom:hover { color: var(--mint-light) !important; background: rgba(118, 199, 192, 0.12); }
        
        .btn-login-premium {
            background: rgba(255, 255, 255, 0.1); color: #ffffff !important; padding: 8px 22px; border-radius: 50px;
            text-decoration: none; font-weight: 700; font-size: 0.85rem; border: 1px solid rgba(255, 255, 255, 0.18);
            display: inline-flex; align-items: center; transition: all 0.3s ease;
        }
        .btn-login-premium:hover { background: var(--mint-light); color: var(--dark-bg) !important; border-color: var(--mint-light); transform: translateY(-1px); }
        .nav-custom-premium.scrolled .btn-login-premium { background: linear-gradient(135deg, var(--primary), var(--accent)); border: none; box-shadow: 0 4px 15px rgba(26, 188, 156, 0.35); }
        .menu-toggle-btn { display: none; background: transparent; border: none; color: #ffffff; font-size: 1.6rem; }

        .content-wrapper { padding-top: 100px; position: relative; z-index: 5; } 
        .hero-section { padding: 20px 0 85px 0; }
        .glass-panel-hero {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 28px; max-width: 880px; box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }
        .text-gradient { background: linear-gradient(to right, #64d2d2, #1abc9c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        .hero-switcher { display: inline-flex; background: rgba(255,255,255,0.05); padding: 4px; border-radius: 100px; border: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .switcher-btn { border: none; background: transparent; color: rgba(255,255,255,0.6); font-size: 0.78rem; font-weight: 700; padding: 6px 18px; border-radius: 100px; transition: all 0.2s ease; }
        .switcher-btn.active { background: var(--accent); color: var(--dark-bg); box-shadow: 0 4px 12px rgba(26, 188, 156, 0.3); }

        .btn-primary-custom { background: #ffffff; color: var(--dark-bg); padding: 12px 32px; border-radius: 50px; text-decoration: none; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        .btn-primary-custom:hover { transform: translateY(-2px); background: var(--mint-light); box-shadow: 0 10px 25px rgba(118, 199, 192, 0.35); }
        .btn-outline-custom { border: 2px solid rgba(255,255,255,0.35); color: #ffffff; padding: 10px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; }
        .btn-outline-custom:hover { border-color: #ffffff; background: rgba(255,255,255,0.06); }

        .traffic-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(26, 188, 156, 0.15); border: 1px solid rgba(26, 188, 156, 0.3); padding: 6px 16px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; color: var(--mint-light); }
        .traffic-pulse { width: 8px; height: 8px; background: #1abc9c; border-radius: 50%; animation: pulseGlow 1.5s infinite; }
        @keyframes pulseGlow { 0% { transform: scale(0.9); opacity: 0.6; } 50% { transform: scale(1.2); opacity: 1; } 100% { transform: scale(0.9); opacity: 0.6; } }

        .mini-capsule-row { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 25px; border-top: 1px dashed rgba(255,255,255,0.08); padding-top: 20px; }
        .mini-capsule { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 50px; padding: 5px 14px; font-size: 0.75rem; color: rgba(255,255,255,0.7); }
        .mini-capsule i { color: var(--mint-light); text-shadow: 0 0 6px rgba(118, 199, 192, 0.6); }
        .status-store-badge { display: inline-flex; align-items: center; gap: 5px; padding: 6px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; }

        .stacked-overlay-wrapper { margin-top: -65px; position: relative; z-index: 20; }

        .service-card { background: var(--card-white); border-radius: 20px; padding: 25px 20px; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.15); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
        .service-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(43, 139, 139, 0.22); }
        .icon-wrapper { width: 52px; height: 52px; background: var(--accent-soft); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.6rem; transition: all 0.3s ease; }
        .service-card:hover .icon-wrapper { transform: scale(1.1) rotate(-6deg); }

        .guarantee-box-card { background: rgba(26, 188, 156, 0.08); border-radius: 20px; border: 1px solid rgba(26, 188, 156, 0.18) !important; backdrop-filter: blur(10px); }

        /* TRACKING TABLE AREA ORIGINAL */
        .main-card { background: #ffffff; border-radius: 24px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18); overflow: hidden; }
        .search-section { background: linear-gradient(135deg, #143838, var(--primary-dark)); padding: 35px 20px !important; }
        .search-input-group { background: #ffffff; border-radius: 50px; padding: 4px; display: flex; align-items: center; max-width: 520px; margin: 0 auto; border: 1px solid #e2e8f0; transition: all 0.3s; }
        .search-input-group:focus-within { border-color: var(--accent); box-shadow: 0 0 12px rgba(26, 188, 156, 0.3); }
        .search-icon { padding-left: 16px; color: #94a3b8; }
        .form-control-custom { border: none; padding: 10px 12px; width: 100%; outline: none; font-size: 0.92rem; color: #334155; border-radius: 50px; background: transparent; }
        
        .btn-info-flow { background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255,255,255,0.25); color: #ffffff; border-radius: 50px; padding: 5px 14px; font-size: 0.75rem; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .btn-info-flow:hover { background: #ffffff; color: var(--dark-bg); }
        .btn-search { background: var(--accent); color: white; border: none; width: 42px; height: 42px; border-radius: 50px; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
        .btn-search:hover { background: #17a589; transform: scale(1.05); }

        .copy-shortcut { color: rgba(255, 255, 255, 0.6); font-size: 0.78rem; transition: all 0.2s; cursor: pointer; display: inline-block; }
        .copy-shortcut:hover { color: var(--mint-light); text-decoration: underline; }
        .toast-copy-success { position: fixed; bottom: 100px; left: 50%; transform: translateX(-50%) translateY(30px); background: var(--accent); color: white; padding: 8px 20px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; z-index: 2000; box-shadow: 0 8px 25px rgba(26, 188, 156, 0.4); opacity: 0; pointer-events: none; transition: all 0.3s ease; }
        .toast-copy-success.show { opacity: 1; transform: translateX(-50%) translateY(0); }

        .modern-table { border-collapse: separate; border-spacing: 0 6px; }
        .table-row { background: #f8fafc; transition: all 0.2s ease; }
        .table-row:hover { background: #ffffff; box-shadow: 0 6px 15px rgba(0,0,0,0.03); }
        .avatar-circle { width: 36px; height: 36px; background: var(--accent-soft); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        
        .custom-badge { padding: 5px 12px; border-radius: 50px; font-size: 11px; font-weight: 700; }
        .status-process { background: #fff7ed; color: #c2410c; }
        .status-done { background: #f0fdf4; color: #15803d; }
        .pay-pending { background: #fef2f2; color: #b91c1c; }
        .pay-done { background: #f0fdf4; color: #15803d; }
        .spinning { animation: spin 2s linear infinite; display: inline-block; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        .counter-badge-box { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 20px; backdrop-filter: blur(10px); padding: 20px; transition: transform 0.3s; }
        .counter-badge-box:hover { transform: translateY(-4px); border-color: rgba(118, 199, 192, 0.3); }

        .price-card { background: var(--card-white); border-radius: 20px; padding: 35px 25px; position: relative; transition: all 0.3s ease; box-shadow: 0 12px 30px rgba(0,0,0,0.03); height: 100%; display: flex; flex-direction: column; }
        .price-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(43, 139, 139, 0.15); }
        .price-card.featured { border: 2px solid var(--accent); background: linear-gradient(180deg, #ffffff 0%, #f4fbfb 100%); }
        .popular-badge { position: absolute; top: -13px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, var(--accent), var(--primary)); color: white; padding: 4px 18px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; }
        .price-value .amount { font-size: 2.4rem; font-weight: 800; color: var(--dark-bg); }
        .price-features { list-style: none; padding: 0; margin: 20px 0; text-align: left; flex-grow: 1; }
        .price-features li { padding: 8px 0; font-size: 0.9rem; color: #475569; border-bottom: 1px dashed #e2e8f0; display: flex; align-items: center; }
        .price-features li i { margin-right: 8px; color: var(--accent); }

        .btn-price-outline { border: 2px solid var(--primary-dark); color: var(--primary-dark); border-radius: 50px; padding: 9px; font-weight: 700; text-decoration: none; text-align: center; display: block; font-size: 0.9rem; }
        .btn-price-outline:hover { background: var(--primary-dark); color: white; }
        .btn-price-filled { background: var(--primary-dark); color: white; border-radius: 50px; padding: 9px; font-weight: 700; text-decoration: none; text-align: center; display: block; font-size: 0.9rem; }
        .btn-price-filled:hover { background: var(--primary); }

        .faq-search-input { background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 50px; color: #ffffff !important; padding: 10px 24px; font-size: 0.88rem; max-width: 400px; margin: 0 auto; outline: none; }
        .accordion-button::after { filter: invert(1) grayscale(1) brightness(2); }
        .accordion-button:not(.collapsed) { color: var(--accent) !important; background-color: transparent !important; box-shadow: none !important; }

        .modal-custom-glass .modal-content { background: rgba(15, 23, 42, 0.95); border: 1px solid rgba(118, 199, 192, 0.3); backdrop-filter: blur(25px); border-radius: 24px; color: #ffffff; }
        .flow-step-item { display: flex; gap: 15px; position: relative; padding-bottom: 20px; }
        .flow-step-item:not(:last-child)::before { content: ''; position: absolute; top: 28px; left: 14px; width: 2px; height: 100%; background: rgba(26, 188, 156, 0.3); }
        .flow-icon-circle { width: 30px; height: 30px; background: var(--accent); color: var(--dark-bg); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; z-index: 5; }

        .wa-float { position: fixed; width: 55px; height: 55px; bottom: 35px; right: 35px; background-color: #25d366; color: #FFF; border-radius: 50px; display: flex; align-items: center; justify-content: center; text-decoration: none; z-index: 1000; transition: 0.3s; box-shadow: 0 8px 25px rgba(37, 211, 102, 0.3); }
        .wa-float:hover { background-color: #128c7e; transform: scale(1.05); }
        .wa-text { position: absolute; right: 68px; background: white; color: #25d366; padding: 8px 14px; border-radius: 50px; font-size: 12px; font-weight: 700; opacity: 0; visibility: hidden; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.1); white-space: nowrap; }
        .wa-float:hover .wa-text { opacity: 1; visibility: visible; }

        .animate-fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 991.98px) {
            .nav-custom-premium { padding: 12px 0 !important; }
            .nav-custom-premium .nav-container-box { background: rgba(15, 23, 42, 0.85) !important; backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; padding: 10px 20px; }
            .menu-toggle-btn { display: block; }
            .nav-menu-container { position: absolute; top: 100%; left: 0; width: 100%; padding: 0 15px; margin-top: 10px; display: none; }
            .nav-menu-container.show { display: block; }
            .nav-menu-content-mobile { background: #ffffff; border-radius: 22px; padding: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); display: flex; flex-direction: column; gap: 10px; }
            .nav-menu-wrapper { flex-direction: column; align-items: stretch; gap: 4px; }
            .nav-link-custom { color: #334155 !important; display: block; padding: 11px 20px; border-bottom: 1px solid #f1f5f9; }
            .btn-login-premium { width: 100%; justify-content: center; background: linear-gradient(135deg, var(--primary), var(--accent)) !important; border: none; padding: 12px; margin-top: 8px; }
            .stacked-overlay-wrapper { margin-top: -25px !important; }
            .hero-section { padding-bottom: 50px !important; }
        }
        @media (min-width: 992px) { .nav-menu-container { display: flex !important; } }
    </style>
</head>
<body>

<div class="toast-copy-success" id="toastCopy"><i class="bi bi-check-circle-fill me-2"></i> ID Transaksi Berhasil Disalin!</div>

<div class="page-bg">
    
    <nav class="nav-custom-premium" id="mainNav">
        <div class="container">
            <div class="nav-container-box">
                <a class="navbar-brand-custom" href="#">
                    <i class="bi bi-droplets-fill me-2 text-accent"></i>MAJU LAUNDRY
                </a>

                <button class="menu-toggle-btn" id="navToggleMenu" type="button">
                    <i class="bi bi-list" id="toggleIcon"></i>
                </button>

                <div class="nav-menu-container" id="navMenuDropdown">
                    <div class="nav-menu-content-mobile">
                        <ul class="nav-menu-wrapper">
                            <li><a class="nav-link-custom" href="#beranda">Beranda</a></li>
                            <li><a class="nav-link-custom" href="#harga">Daftar Harga</a></li>
                            <li><a class="nav-link-custom" href="#tracking"><i class="bi bi-search me-1"></i>Lacak Pesanan</a></li>
                            <li><a class="nav-link-custom" href="#faq">FAQ</a></li>
                        </ul>
                        <div class="d-lg-none">
                            <a href="<?= base_url('login'); ?>" class="btn-login-premium">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login Kasir
                            </a>
                        </div>
                    </div>
                </div>

                <div class="d-none d-lg-block">
                    <a href="<?= base_url('login'); ?>" class="btn-login-premium">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container content-wrapper">
        
        <section id="beranda" class="hero-section text-center animate-fade-in">
            <div class="glass-panel-hero mx-auto p-4 p-md-5">
                
                <div class="hero-switcher">
                    <button class="switcher-btn active" onclick="switchHeroText('kiloan', this)"> Kiloan</button>
                    <button class="switcher-btn" onclick="switchHeroText('satuan', this)"> Satuan</button>
                    <button class="switcher-btn" onclick="switchHeroText('express', this)"> Express</button>
                </div>

                <h1 class="display-5 fw-extrabold text-white mb-3 tracking-tight" style="line-height: 1.2;">
                    Malasmu, <br><span class="text-gradient">Sumber Rezeki Ku</span>
                </h1>
                
                <p class="text-white-50 fs-6 mb-4 mx-auto" id="heroSubtitle" style="max-width: 560px; line-height: 1.6; min-height: 48px;">
                    Nikmati waktu luangmu tanpa pusing cucian menumpuk. Kami bersihkan dengan sepenuh hati, wangi premium, dan lipatan presisi.
                </p>
                
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-4">
                    <a href="#tracking" class="btn-primary-custom"><i class="bi bi-geo-alt-fill me-2"></i>Mulai Lacak</a>
                    <a href="#harga" class="btn-outline-custom"><i class="bi bi-grid-fill me-2"></i>Lihat Layanan</a>
                </div>

                <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 mx-auto mb-2">
                    <div class="traffic-badge">
                        <span class="traffic-pulse"></span>
                        <span><i class="bi bi-lightning-charge-fill me-1"></i> Status Antrean: Normal</span>
                    </div>
                    <div class="status-store-badge" id="storeLiveBadge">
                        <i class="bi bi-clock me-1"></i> Checking...
                    </div>
                </div>

                <div class="mini-capsule-row">
                    <div class="mini-capsule"><i class="bi bi-truck"></i> Free Antar Jemput</div>
                    <div class="mini-capsule"><i class="bi bi-shield-heart"></i> 1 Nota 1 Mesin Cuci</div>
                    <div class="mini-capsule"><i class="bi bi-droplet"></i> Detergen Parfumed Premium</div>
                </div>

            </div>
        </section>

        <div class="stacked-overlay-wrapper">

            <section id="layanan" class="mb-5">
                <div class="row g-3 text-center">
                    <div class="col-md-4">
                        <div class="service-card h-100 d-flex flex-column align-items-center">
                            <div class="icon-wrapper mb-2.5"><i class="bi bi-lightning-charge-fill"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Kilat & Bersih</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Cucian selesai tepat waktu dengan standar higienis maksimal.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card h-100 d-flex flex-column align-items-center">
                            <div class="icon-wrapper mb-2.5"><i class="bi bi-shield-check"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Terpercaya</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Garansi aman, tidak tertukar, diproses aman per nota kasir.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card h-100 d-flex flex-column align-items-center">
                            <div class="icon-wrapper mb-2.5"><i class="bi bi-flower1"></i></div>
                            <h6 class="fw-bold text-dark mb-1">Wangi Premium</h6>
                            <p class="small text-muted mb-0" style="font-size: 0.8rem;">Menggunakan racikan parfum anti-apek tahan lama.</p>
                        </div>
                    </div>
                </div>

                <div class="card border-0 p-3 text-center mt-4 guarantee-box-card">
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-center gap-2">
                        <div class="bg-white bg-opacity-10 text-accent rounded-circle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="bi bi-stopwatch-fill fs-5 text-gradient"></i>
                        </div>
                        <div class="text-md-start text-center">
                            <h6 class="fw-bold text-white mb-0 tracking-tight" style="font-size: 0.9rem;"> Jaminan Komitmen Tepat Waktu</h6>
                            <p class="m-0 text-white-50" style="font-size: 0.78rem;">
                                Cucian terlambat dari target jam nota? Kami beri **Diskon 50%** otomatis tanpa ribet untuk transaksi pengerjaan Anda berikutnya.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section id="tracking" class="main-card mx-auto mb-5">
                <div class="search-section text-center">
                    <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                        <span class="badge bg-white text-primary px-3 py-1.5 rounded-pill fw-bold" style="font-size:0.65rem;">LIVE TRACKING</span>
                        <button class="btn-info-flow" type="button" data-bs-toggle="modal" data-bs-target="#modalAlurInfo">
                            <i class="bi bi-info-circle-fill"></i> Arti Status
                        </button>
                    </div>
                    <h5 class="text-white mb-3 fw-bold">Lacak Status Cucian Anda</h5>
                    <form action="<?= site_url('pelanggan/cari_status') ?>#tracking" method="get">
                        <div class="search-input-group shadow-md mb-2">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" id="keywordField" name="keyword" class="form-control-custom" placeholder="Masukkan ID Nota Transaksi atau Nama..." required>
                            <button class="btn-search"><i class="bi bi-arrow-right-short fs-4"></i></button>
                        </div>
                    </form>
                    <span class="copy-shortcut" onclick="copyDummyInvoice('TRX-2026')">
                        <i class="bi bi-clipboard-plus me-1"></i> Klik untuk salin contoh ID: <strong class="text-white">TRX-2026</strong>
                    </span>
                </div>

                <div class="results-section p-3 px-md-4 py-md-3">
                    <div class="table-responsive">
                        <table class="table modern-table align-middle table-borderless m-0">
                            <thead>
                                <tr class="text-muted small text-uppercase tracking-wide text-center" style="font-size: 0.75rem;">
                                    <th class="text-start ps-3">Nama Pelanggan</th>
                                    <th>Status Progress</th>
                                    <th>Pembayaran</th>
                                    <th>Serah Terima</th>
                                    <th class="text-end pe-3">Total Tagihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($hasil) && count($hasil) > 0) : ?>
                                    <?php foreach($hasil as $row) : ?>
                                        <?php
                                            $statusClass = ($row->status == 'Selesai') ? 'status-done' : 'status-process';
                                            $statusBayar = strtolower(trim($row->status_bayar));
                                            $payClass = ($statusBayar === 'sudah bayar' || $statusBayar === 'lunas') ? 'pay-done' : 'pay-pending';
                                        ?>
                                        <tr class="table-row text-center" style="font-size: 0.88rem;">
                                            <td class="fw-bold text-dark text-start ps-3 py-2.5">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-2.5" style="font-size: 0.85rem;"><?= substr($row->nama, 0, 1) ?></div>
                                                    <?= htmlspecialchars($row->nama) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="custom-badge <?= $statusClass ?>">
                                                    <?= ($row->status == 'Selesai') ? '<i class="bi bi-check2-circle me-1"></i>' : '<i class="bi bi-arrow-repeat me-1 spinning"></i>' ?>
                                                    <?= $row->status ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="custom-badge <?= $payClass ?> text-uppercase">
                                                    <?= htmlspecialchars($row->status_bayar) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="custom-badge <?= ($row->status_ambil == 'Sudah Diambil') ? 'status-done' : 'pay-pending' ?>">
                                                    <?= $row->status_ambil ?>
                                                </span>
                                            </td>
                                            <td class="text-end fw-bold text-primary pe-3">
                                                Rp <?= number_format($row->total_harga,0,',','.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <img src="https://illustrations.popsy.co/teal/work-from-home.svg" width="100" class="mb-2 opacity-75">
                                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Belum Melakukan Pencarian</h6>
                                            <p class="small mb-0" style="font-size: 0.78rem;">Silakan input identitas Anda pada kolom pencarian diatas untuk melihat proses cucian.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="border-top pt-3 mt-2 text-center">
                        <small class="text-muted d-block mb-2 fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">METODE PEMBAYARAN DIDUKUNG KASIR PANEL:</small>
                        <div class="d-flex justify-content-center align-items-center gap-3 text-secondary opacity-50" style="font-size: 1.3rem;">
                            <span class="small fw-bold" style="font-size: 0.75rem;"><i class="bi bi-qr-code-scan me-1"></i> QRIS</span>
                            <span class="small fw-bold" style="font-size: 0.75rem;"><i class="bi bi-cash-coin me-1"></i> TUNAI</span>
                            <span class="small fw-bold" style="font-size: 0.75rem;"><i class="bi bi-bank me-1"></i> TRANSFER</span>
                        </div>
                    </div>
                </div>
            </section>

            <section id="harga" class="py-3 mb-4">
                <div class="text-center mb-4">
                    <span class="badge bg-accent-soft text-accent px-3 py-1.5 rounded-pill mb-2 fw-bold" style="font-size: 0.65rem;">PRICING</span>
                    <h3 class="fw-bold text-white header-title mb-1" style="font-size: 1.65rem;">Daftar Layanan & Harga</h3>
                    <p class="text-white-50 small">Pilih paket paket yang pas dengan gaya hidupmu</p>
                </div>

                <div class="row g-3 justify-content-center">
                    <?php if(!empty($layanan_master)) : ?>
                        <?php foreach ($layanan_master as $lay) : 
                            $nama_lay = strtolower($lay['nama_layanan']);
                            $is_featured = (strpos($nama_lay, 'express') !== false || strpos($nama_lay, 'kilat') !== false || strpos($nama_lay, 'ekspres') !== false) ? 'featured' : '';
                            
                            $fitur = [];
                            if (strpos($nama_lay, 'setrika') !== false && strpos($nama_lay, 'cuci') !== false) {
                                $fitur = [
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Cuci + Wangi Premium'],
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Setrika Uap Rapi'],
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Packing Plastik Segel'],
                                    ['icon' => 'bi-clock-history text-accent', 'text' => 'Estimasi Reguler 2 Hari']
                                ];
                            } elseif (strpos($nama_lay, 'kering') !== false || $is_featured !== '') {
                                $fitur = [
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Wangi Premium Anti-Apek'],
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Proses Kilat / Cepat'],
                                    ['icon' => 'bi-clock-history text-accent', 'text' => 'Estimasi Express 6 Jam']
                                ];
                            } else {
                                $fitur = [
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Cuci Bersih Higienis'],
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Semprot Parfum Premium'],
                                    ['icon' => 'bi-check-circle-fill', 'text' => 'Lipat Rapi Kering'],
                                    ['icon' => 'bi-clock-history text-accent', 'text' => 'Estimasi Sesuai Antrean']
                                ];
                            }
                        ?>
                            <div class="col-lg-3 col-md-6">
                                <div class="price-card <?= $is_featured; ?>">
                                    <?php if(!empty($is_featured)) : ?>
                                        <div class="popular-badge"><i class="bi bi-star-fill me-1"></i> Populer</div>
                                    <?php endif; ?>
                                    
                                    <div class="price-header text-center">
                                        <h6 class="text-uppercase tracking-wide mb-0 fw-bold" style="font-size: 0.88rem; color:#475569;"><?= $lay['nama_layanan']; ?></h6>
                                        <div class="price-value mt-2">
                                            <span class="currency">Rp</span>
                                            <span class="amount" style="font-size: 2.2rem;"><?= number_format($lay['harga'], 0, ',', '.'); ?></span>
                                            <span class="unit">/kg</span>
                                        </div>
                                    </div>
                                    
                                    <ul class="price-features" style="margin: 15px 0;">
                                        <?php foreach($fitur as $f) : ?>
                                            <li><i class="bi <?= $f['icon']; ?>"></i> <span class="feature-text" style="font-size: 0.85rem;"><?= $f['text']; ?></span></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    
                                    <a href="https://wa.me/6281345349901?text=Halo%20Maju%20Laundry,%20saya%20tertarik%20untuk%20order%20paket%20*<?= urlencode($lay['nama_layanan']); ?>*" target="_blank" class="btn <?= !empty($is_featured) ? 'btn-price-filled' : 'btn-price-outline'; ?> w-100 mt-auto">Order Paket</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="col-12 text-center text-white-50 py-4 glass-panel">
                            <i class="bi bi-info-circle d-block mb-2 fs-3 text-accent"></i>
                            <h6 class="fw-bold">Sedang Sinkronisasi</h6>
                            <p class="small mb-0">Daftar harga paket sedang diperbarui oleh sistem Admin.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="row g-3 text-center my-4 px-1">
                <div class="col-6 col-md-3">
                    <div class="counter-badge-box">
                        <h3 class="m-0 fw-extrabold text-gradient counter-number" data-target="1500">0</h3>
                        <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">Cucian Selesai/Bulan</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="counter-badge-box">
                        <h3 class="m-0 fw-extrabold text-white counter-number" data-target="350">0</h3>
                        <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">Pelanggan Tetap Kampus</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="counter-badge-box">
                        <h3 class="m-0 fw-extrabold text-white counter-number" data-target="100">0</h3>
                        <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">% Garansi Kain Aman</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="counter-badge-box">
                        <h3 class="m-0 fw-extrabold text-gradient counter-number" data-target="5">0</h3>
                        <small class="text-white-50 d-block mt-1" style="font-size: 0.72rem;">⭐ Rating Kepuasan Toko</small>
                    </div>
                </div>
            </section>

            <section id="faq" class="py-3 mb-4">
                <div class="text-center mb-3">
                    <span class="badge bg-accent-soft text-accent px-3 py-1.5 rounded-pill mb-2 fw-bold" style="font-size:0.7rem;">FAQ</span>
                    <h4 class="fw-bold text-white header-title mb-3">Frequently Asked Questions</h4>
                    <div class="d-flex justify-content-center px-2">
                        <input type="text" id="faqSearchInput" class="form-control faq-search-input" placeholder="🔍 Cari jawaban atau kata kunci pertanyaan...">
                    </div>
                </div>

                <div class="accordion accordion-flush p-2 p-md-3 rounded-4 mx-auto" id="accordionFaq" style="max-width: 780px; background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05);">
                    <div class="accordion-item bg-transparent border-bottom border-secondary border-opacity-25 py-1.5 faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white fw-bold border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="font-size: 0.92rem;">
                                <i class="bi bi-question-circle text-accent me-2"></i> Berapa batas minimal timbangan untuk cuci kiloan?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-white-50 small pt-0 ps-4">
                                Batas berat minimum untuk laundry kategori kiloan adalah 1 kg. Jika muatan pakaian Anda berada di bawah batas tersebut, kalkulasi invoice kasir akan tetap dibulatkan and dihitung flat seharga tarif 1 kg.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent border-0 py-1.5 faq-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent text-white fw-bold border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="font-size: 0.92rem;">
                                <i class="bi bi-question-circle text-accent me-2"></i> Bagaimana kompensasi jika pakaian rusak atau tertukar?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-white-50 small pt-0 ps-4">
                                Kami menerapkan pemisahan pakaian berbahan sensitif secara ketat sebelum pencucian. Namun jika terjadi kerusakan/kelalaian dari pihak kasir outlet, kami bertanggung jawab penuh memberikan ganti rugi sesuai regulasi perlindungan pelanggan outlet.
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div> 
    </div>

    <div class="modal fade modal-custom-glass" id="modalAlurInfo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom border-secondary border-opacity-25">
                    <h6 class="modal-title fw-bold text-gradient"><i class="bi bi-info-circle me-2"></i>Alur Melacak Nota Transaksi</h6>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="flow-step-item">
                        <div class="flow-icon-circle">1</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size:0.9rem;">Registrasi Kasir (Antrean)</h6>
                            <p class="small text-white-50 m-0">Pakaian Anda telah ditimbang oleh kasir dan masuk antrean mesin cuci harian.</p>
                        </div>
                    </div>
                    <div class="flow-step-item">
                        <div class="flow-icon-circle">2</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size:0.9rem;">Proses Cuci & Pengering</h6>
                            <p class="small text-white-50 m-0">Cucian sedang diproses menggunakan detergen khusus higienis secara privat per nota.</p>
                        </div>
                    </div>
                    <div class="flow-step-item">
                        <div class="flow-icon-circle">3</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="font-size:0.9rem;">Setrika Uap & Packing</h6>
                            <p class="small text-white-50 m-0">Pakaian disetrika rapi, disemprot parfum premium pilihan, dan disegel plastik kedap udara.</p>
                        </div>
                    </div>
                    <div class="flow-step-item">
                        <div class="flow-icon-circle">4</div>
                        <div>
                            <h6 class="fw-bold text-accent mb-1" style="font-size:0.9rem;">Selesai (Siap Diambil)</h6>
                            <p class="small text-white-50 m-0">Selesai dikerjakan! Anda bisa langsung ke outlet atau request kurir antar jemput via WA.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 mt-4 border-top border-white border-opacity-10" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-4 text-center text-md-start">
                    <p class="text-white fw-bold mb-1 tracking-wide" style="font-size: 0.95rem;">
                        <i class="bi bi-droplets-fill text-accent me-1"></i> MAJU LAUNDRY
                    </p>
                    <p class="text-white-50 small m-0" style="font-size: 0.76rem; max-width: 280px;">
                        Jl. G. Obos / Sekitaran Area Kampus STMIK Palangkaraya, Kalimantan Tengah
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="badge bg-dark bg-opacity-50 text-white-50 py-2 px-3 border border-secondary border-opacity-25 rounded-pill" style="font-size: 0.78rem;">
                        <i class="bi bi-cpu text-accent me-1"></i> <span id="liveClockDisplay">00:00:00 WIB</span>
                    </div>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <small class="text-muted d-block" style="font-size: 0.72rem;">
                        &copy; <?= date('Y'); ?> Maju Laundry. All Rights Reserved.
                    </small>
                    <small class="text-accent d-block" style="font-size: 0.68rem; font-weight: 600;">
                        Crafted for Academic Demonstration.
                    </small>
                </div>
            </div>
        </div>
    </footer>
    
    <a href="https://wa.me/6281345349901?text=Halo%20Maju%20Laundry" class="wa-float shadow-lg" target="_blank">
        <i class="bi bi-whatsapp"></i>
        <span class="wa-text">Tanya Admin</span>
    </a>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function switchHeroText(mode, element) {
        $('.switcher-btn').removeClass('active');
        $(element).addClass('active');
        const textSelector = document.getElementById('heroSubtitle');
        
        if(mode === 'kiloan') {
            textSelector.innerText = "Nikmati waktu luangmu tanpa pusing cucian menumpuk. Kami bersihkan dengan sepenuh hati, wangi premium, dan lipatan presisi.";
        } else if (mode === 'satuan') {
            textSelector.innerText = "Penanganan khusus untuk pakaian branded, jas formal, gaun, hingga sepatu kesayanganmu. Bersih maksimal dengan treatment sterilisasi uap privat.";
        } else if (mode === 'express') {
            textSelector.innerText = "Butuh pakaian siap pakai dalam sekejap? Pilih layanan Express kilat kami. Selesai dan rapi hanya dalam hitungan 6 jam kerja saja!";
        }
    }

    function copyDummyInvoice(text) {
        navigator.clipboard.writeText(text).then(function() {
            const toast = document.getElementById('toastCopy');
            toast.classList.add('show');
            document.getElementById('keywordField').value = text;
            setTimeout(() => { toast.classList.remove('show'); }, 2000);
        });
    }

    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 30) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    $(document).ready(function() {
        function checkStoreStatus() {
            const now = new Date();
            const hour = now.getHours();
            const badge = document.getElementById('storeLiveBadge');
            
            if (hour >= 7 && hour < 21) {
                badge.innerHTML = '<span class="text-success">●</span> Outlet: Menerima Cucian';
            } else {
                badge.innerHTML = '<span class="text-danger">●</span> Outlet: Sedang Tutup';
            }
        }
        checkStoreStatus();

        function updateLiveClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID') + ' WIB';
            document.getElementById('liveClockDisplay').innerText = timeString;
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();

        $('#faqSearchInput').on('keyup', function() {
            const val = $(this).val().toLowerCase();
            $('.faq-item').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
            });
        });

        $('#navToggleMenu').on('click', function(e) {
            e.preventDefault();
            const $dropdown = $('#navMenuDropdown');
            const $icon = $('#toggleIcon');
            
            $dropdown.toggleClass('show');
            if ($dropdown.hasClass('show')) {
                $icon.removeClass('bi-list').addClass('bi-x-lg');
            } else {
                $icon.removeClass('bi-x-lg').addClass('bi-list');
            }
        });

        const counters = document.querySelectorAll('.counter-number');
        const speed = 50; 

        const runCounter = () => {
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;

                    if (count < target) {
                        counter.innerText = (count + inc > target) ? target : Math.ceil(count + inc);
                        setTimeout(updateCount, 30);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    runCounter();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.6 });

        const counterSection = document.querySelector('.counter-number').closest('section');
        if(counterSection) observer.observe(counterSection);
    });
</script>
</body>
</html>