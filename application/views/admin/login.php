<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="login-wrapper d-flex justify-content-center align-items-center min-vh-100">
    <div class="glass-card shadow-2xl p-4 p-md-5">
        
        <div class="text-center mb-5">
            <div class="logo-circle mx-auto mb-3 shadow-sm">
                <i class="bi bi-droplets-fill text-white"></i>
            </div>
            <h3 class="fw-bolder text-dark mb-1 tracking-tight">Maju Laundry</h3>
            <p class="text-muted small mb-0">Silakan masuk ke akun Anda</p>
        </div>

        <?php if($this->session->flashdata('message')): ?>
            <div class="mb-4">
                <?= $this->session->flashdata('message'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('index.php/admin/login/proses_login') ?>" method="post">

            <div class="input-group-custom mb-4">
                <div class="icon-box">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <input type="email" class="form-control input-premium" id="email" name="email" placeholder="Alamat Email" required autocomplete="off">
            </div>

            <div class="input-group-custom mb-5">
                <div class="icon-box">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <input type="password" class="form-control input-premium" id="password" name="password" placeholder="Kata Sandi" required>
            </div>

            <button type="submit" class="btn btn-login-premium w-100 mb-4">
                Masuk Sistem <i class="bi bi-arrow-right ms-2"></i>
            </button>

            <div class="text-center">
                <a href="<?= base_url('index.php/pelanggan/cek_status') ?>" class="back-link text-muted">
                    <i class="bi bi-arrow-left-short me-1"></i>Kembali ke Beranda
                </a>
            </div>

        </form>
    </div>
</div>

<style>
    :root {
        --primary: #2b8b8b;
        --primary-dark: #1e6363;
        --accent: #1abc9c;
        --bg-dark: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.85), rgba(43, 139, 139, 0.75)), 
                    url('<?= base_url("assets/Images/laundry2.jpg"); ?>') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
    }

    .tracking-tight { letter-spacing: -0.03em; }

    /* GLASS CARD EFFECT */
    .glass-card {
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        animation: floatUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes floatUp {
        0% { opacity: 0; transform: translateY(40px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* LOGO CIRCLE */
    .logo-circle {
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    /* CUSTOM INPUTS */
    .input-group-custom {
        position: relative;
        display: flex;
        align-items: center;
    }

    .icon-box {
        position: absolute;
        left: 20px;
        color: #94a3b8;
        font-size: 1.2rem;
        transition: 0.3s;
        z-index: 10;
    }

    .input-premium {
        width: 100%;
        background: #f8fafc;
        border: 2px solid transparent;
        border-radius: 50px;
        padding: 16px 20px 16px 55px;
        font-size: 0.95rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.3s ease;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }

    .input-premium::placeholder {
        color: #cbd5e1;
        font-weight: 500;
    }

    .input-premium:focus {
        background: white;
        border-color: var(--accent);
        box-shadow: 0 0 0 4px rgba(26, 188, 156, 0.15);
        outline: none;
    }

    .input-premium:focus + .icon-box,
    .input-group-custom:focus-within .icon-box {
        color: var(--accent);
    }

    /* PREMIUM BUTTON */
    .btn-login-premium {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        color: white;
        border: none;
        border-radius: 50px;
        padding: 16px;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 20px rgba(43, 139, 139, 0.25);
    }

    .btn-login-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(43, 139, 139, 0.4);
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        color: white;
    }

    /* BACK LINK */
    .back-link {
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
    }
    
    .back-link:hover {
        color: var(--primary) !important;
        transform: translateX(-3px);
    }
</style>