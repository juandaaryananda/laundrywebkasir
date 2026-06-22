<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
/* ==========================================
   CSS UNTUK TAMPILAN MONITOR OWNER (NORMAL)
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

.card-glass { 
    background: rgba(255, 255, 255, 0.96) !important; 
    backdrop-filter: blur(15px); 
    -webkit-backdrop-filter: blur(15px);
    border-radius: 16px; 
    border: 1px solid rgba(255, 255, 255, 0.5); 
    color: var(--text-dark); 
}

.header-title { font-weight: 800; text-shadow: 0 4px 15px rgba(0,0,0,0.3); }

.form-control {
    border-radius: 8px;
    padding: 10px 15px;
    border: 1.5px solid #e2e8f0;
    font-weight: 600;
    color: #334155;
}

.modern-table { border-collapse: separate; border-spacing: 0 12px; }
.modern-table thead th {
    background: transparent;
    color: #64748b;
    text-transform: uppercase;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    padding: 15px 20px;
    border: none;
}
.modern-table tbody tr {
    background: #f8fafc;
    border-radius: 10px;
    transition: all 0.2s ease;
}
.modern-table tbody tr:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05) !important;
}
.modern-table tbody td { padding: 16px 20px; border: none; }
.modern-table th, .modern-table td { white-space: nowrap; }
.modern-table tbody tr td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
.modern-table tbody tr td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }

.income-banner {
    background: var(--primary-grad);
    color: white;
    border-radius: 14px;
    padding: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 10px 25px rgba(43, 139, 139, 0.3);
}

.btn-primary-grad {
    background: var(--primary-grad);
    border: none;
    color: white !important;
    font-weight: 700;
    border-radius: 8px;
    padding: 11px 24px;
    transition: all 0.3s ease;
}
.btn-primary-grad:hover {
    transform: translateY(-1px);
    filter: brightness(1.05);
}

.btn-pdf-premium {
    background: linear-gradient(135deg, #e11d48, #be123c);
    color: white !important;
    border: none;
    font-weight: 700;
    border-radius: 8px;
    padding: 11px 24px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2);
}
.btn-pdf-premium:hover {
    transform: translateY(-1px);
    filter: brightness(1.05);
    box-shadow: 0 6px 15px rgba(225, 29, 72, 0.35);
}

.custom-badge {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.bg-soft-success { background: #f0fdf4; color: #166534; }
.bg-soft-danger { background: #fef2f2; color: #991b1b; }

.nominal-harga { color: var(--primary); font-weight: 700; }

.print-header-section { display: none; }
.print-footer-signature { display: none; }

/* ==========================================
   PASUKAN KHUSUS CSS PRINT (SAAT DI-PRINT)
   ========================================== */
@media print {
    #mainNav, .navbar, form, .col-lg-5, .col-md-7, button, .btn, hr, .text-white-50, .income-banner, .d-flex.align-items-center.justify-content-between.my-5, .mb-5, .row.align-items-center.g-4, .chart-box-wrapper, .no-print-section {
        display: none !important;
    }

    body {
        background: #ffffff !important;
        color: #000000 !important;
        font-size: 11pt;
        padding: 0 !important;
        margin: 0 !important;
    }

    .print-header-section {
        display: block !important;
        color: #000000 !important;
        text-align: left;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 3px double #000000 !important;
    }
    .print-header-section h4 {
        font-weight: 800 !important;
        margin: 0 0 4px 0 !important;
        font-size: 16pt;
        color: #000000 !important;
    }
    .print-header-section p {
        margin: 0 !important;
        font-size: 11pt;
        font-weight: 600;
        color: #000000 !important;
    }

    .container { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .card-glass { background: transparent !important; border: none !important; box-shadow: none !important; padding: 0 !important; }
    .card-body { padding: 0 !important; }

    .modern-table {
        width: 100% !important;
        border-spacing: 0 !important;
        border-collapse: collapse !important;
        margin-top: 5px !important;
        border: 1px solid #000000 !important;
    }
    .modern-table thead th {
        background: #f1f5f9 !important;
        color: #000000 !important;
        border: 1px solid #000000 !important;
        font-weight: 700 !important;
        padding: 8px 12px !important;
        font-size: 10pt !important;
    }
    .modern-table tbody tr { background: transparent !important; box-shadow: none !important; }
    .modern-table tbody td {
        color: #000000 !important;
        border: 1px solid #000000 !important;
        padding: 8px 12px !important;
        background: transparent !important;
        font-size: 10pt !important;
        vertical-align: middle !important;
    }

    .modern-table .text-primary,
    .modern-table .text-dark,
    .modern-table .fw-bold,
    .nominal-harga {
        color: #000000 !important;
    }
    .badge.bg-white { border: none !important; padding: 0 !important; font-weight: 500; color: #000000 !important; }
    .custom-badge { background: transparent !important; color: #000000 !important; padding: 0 !important; font-weight: 600 !important; }
    .custom-badge i { display: none !important; }
    
    .badge.bg-primary-subtle, .badge.bg-secondary-subtle {
        background: transparent !important;
        color: #000000 !important;
        border: none !important;
        padding: 0 !important;
        font-weight: 700 !important;
    }
    .badge i { display: none !important; }

    .print-footer-signature {
        display: block !important;
        margin-top: 50px;
        color: #000000 !important;
    }
}
</style>

<div class="container py-5">
    <div class="mb-4">
        <h3 class="fw-bold text-white"><i class="bi bi-sliders2-vertical me-2"></i> Pengaturan Toko</h3>
        <p class="text-white-50">Sesuaikan nama outlet, alamat, dan teks struk nota secara dinamis</p>
    </div>

    <div class="card shadow-lg border-0 style" style="background: rgba(255,255,255,0.96); border-radius:15px;">
        <div class="card-body p-4 p-md-5 text-dark">
            <?php if($this->session->flashdata('flash')): ?>
                <div class="alert alert-success fw-bold border-0 mb-4"><?= $this->session->flashdata('flash'); ?></div>
            <?php endif; ?>

            <?= form_open('transaksi/profil_toko'); ?>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary text-uppercase small">Nama Laundry</label>
                    <input type="text" name="nama_laundry" class="form-control py-2.5 fw-bold" value="<?= $profil['nama_laundry']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary text-uppercase small">Alamat Outlet</label>
                    <textarea name="alamat" class="form-control py-2" rows="3" required><?= $profil['alamat']; ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-secondary text-uppercase small">No. WhatsApp Struk (Gunakan Kode Negara 62)</label>
                        <input type="text" name="no_whatsapp" class="form-control py-2.5" value="<?= $profil['no_whatsapp']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-secondary text-uppercase small">Teks Catatan Kaki Struk</label>
                        <input type="text" name="teks_struk" class="form-control py-2.5" value="<?= $profil['teks_struk']; ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mt-3" style="background:linear-gradient(135deg, #2b8b8b, #76c7c0); border:none; border-radius:8px;">Simpan Perubahan Profil</button>
            <?= form_close(); ?>
        </div>
    </div>
</div>