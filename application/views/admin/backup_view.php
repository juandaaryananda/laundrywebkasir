<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ==========================================
   CSS SINKRONISASI TEMA MAJU LAUNDRY
   ========================================== */
:root {
    --primary: #2b8b8b;
    --primary-dark: #1e6363;
    --secondary: #4eb6b6;
    --accent: #1abc9c;
    --accent-soft: rgba(26, 188, 156, 0.15);
    --text-dark: #334155;
    --primary-grad: linear-gradient(135deg, #2b8b8b, #76c7c0);
}

body {
    min-height: 100vh;
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(43, 139, 139, 0.75)), 
                url('<?= base_url("assets/Images/laundry1.jpg"); ?>') no-repeat center center fixed;
    background-size: cover;
    color: white;
}

.tracking-tight { letter-spacing: -0.03em; }
.tracking-wide { letter-spacing: 0.05em; }

.card-glass {
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 28px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    color: var(--text-dark);
}

.header-title { font-weight: 800; text-shadow: 0 4px 15px rgba(0,0,0,0.3); }

.btn-primary-grad {
    background: var(--primary-grad);
    border: none;
    color: white !important;
    font-weight: 700;
    border-radius: 50px;
    padding: 14px 30px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(43, 139, 139, 0.25);
}
.btn-primary-grad:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(43, 139, 139, 0.4);
    opacity: 0.95;
}
.btn-primary-grad:active {
    transform: translateY(0);
}

/* Animasi denyut halus pada ikon database gear */
@keyframes pulse-light {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(43, 139, 139, 0.2); }
    70% { transform: scale(1.03); box-shadow: 0 0 0 12px rgba(43, 139, 139, 0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(43, 139, 139, 0); }
}
.animate-pulse-light {
    animation: pulse-light 2.5s infinite ease-in-out;
}
</style>

<div class="container py-5 fade-in">

    <div class="mb-5">
        <h3 class="header-title m-0 text-white tracking-tight">
            <i class="bi bi-shield-lock-fill me-2 text-accent"></i> Perawatan Sistem
        </h3>
        <p class="text-white-50 mb-0">Pusat utilitas pemeliharaan dan pengamanan basis data Maju Laundry</p>
    </div>

    <div class="card card-glass shadow-xl border-0 mx-auto" style="max-width: 600px;">
        <div class="card-body p-4 p-md-5 text-center">

            <div class="my-3 position-relative d-inline-block">
                <div class="bg-soft-success rounded-circle d-flex align-items-center justify-content-center shadow-sm mx-auto animate-pulse-light" 
                     style="width: 100px; height: 100px; background-color: rgba(43, 139, 139, 0.1); color: var(--primary);">
                    <i class="bi bi-database-fill-gear" style="font-size: 3rem;"></i>
                </div>
            </div>

            <h4 class="fw-bold text-dark mt-4 mb-2 tracking-tight">Cadangkan Database</h4>
            <p class="text-secondary small px-2 mb-4" style="line-height: 1.6; font-size: 0.9rem;">
                Unduh seluruh rekaman transaksi kasir harian, data timbangan pelanggan, akun operator pengguna, dan riwayat status keuangan langsung ke dalam satu file arsip kompresi aman (<span class="fw-bold text-dark">.zip</span>).
            </p>

            <div class="alert alert-info border-0 rounded-3 text-start d-flex align-items-start gap-3 p-3 mb-5 shadow-sm" role="alert" style="background-color: #f0f9ff; border-radius: 16px !important;">
                <i class="bi bi-info-circle-fill text-info fs-4 lh-1"></i>
                <div class="small text-dark-emphasis" style="line-height: 1.5; color: #1e3a8a;">
                    <span class="fw-bold d-block mb-1" style="color: #1e40af;">Tips Pemeliharaan:</span> 
                    Amankan file hasil unduhan di luar penyimpanan utama laptop kasir, seperti menyimpannya di Google Drive atau Flashdisk cadangan demi mencegah hilangnya riwayat jika terjadi kendala hardware.
                </div>
            </div>

            <div class="d-grid gap-2 mb-4">
                <a href="<?= site_url('admin/utility/proses_backup'); ?>" class="btn btn-primary-grad py-3 fw-bold text-uppercase tracking-wide" id="btnBackup">
                    <i class="bi bi-cloud-arrow-down-fill me-2 fs-5"></i> Mulai Amankan Data
                </a>
            </div>
            
            <a href="<?= site_url('dashboard'); ?>" class="btn btn-link text-decoration-none text-muted btn-sm fw-semibold d-inline-flex align-items-center gap-1 hover-gray">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard Utama
            </a>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('btnBackup').addEventListener('click', function() {
        const btn = this;
        btn.classList.add('disabled');
        btn.style.opacity = '0.8';
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyelaraskan Berkas SQL...';
        
        // Mengembalikan tombol menjadi normal secara otomatis setelah proses download dilempar ke browser
        setTimeout(() => {
            btn.classList.remove('disabled');
            btn.style.opacity = '1';
            btn.innerHTML = '<i class="bi bi-cloud-arrow-down-fill me-2 fs-5"></i> Mulai Amankan Data';
        }, 5000);
    });
</script>