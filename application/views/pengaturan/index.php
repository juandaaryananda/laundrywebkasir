<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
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

/* Card Glassmorphism Premium */
.card-glass {
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 28px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    color: var(--text-dark);
}

.header-title {
    font-weight: 800;
    text-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* Button Custom */
.btn-primary-grad {
    background: var(--primary-grad);
    border: none;
    color: white !important;
    font-weight: 700;
    border-radius: 50px;
    padding: 10px 25px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(26, 188, 156, 0.25);
}
.btn-primary-grad:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(26, 188, 156, 0.4);
    filter: brightness(1.05);
}

/* Modern Table Styling */
.modern-table {
    border-collapse: separate;
    border-spacing: 0 8px;
}
.modern-table thead th { 
    background: transparent; 
    color: #64748b; 
    text-transform: uppercase; 
    font-size: 0.7rem; 
    font-weight: 700;
    letter-spacing: 0.08em; 
    padding: 10px 15px; 
    border: none; 
}
.modern-table tbody tr {
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.2s ease;
}
.modern-table tbody tr:hover {
    background: white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05) !important;
}
.modern-table tbody td { 
    padding: 12px 15px; 
    border: none; 
}
.modern-table tbody tr td:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
.modern-table tbody tr td:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

/* Form Control Premium */
.form-control {
    border-radius: 12px;
    padding: 11px 16px;
    border: 1.5px solid #e2e8f0;
    font-weight: 500;
    color: #334155;
}
.form-control:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.15);
}

/* Modal Premium */
.modal-content { border-radius: 28px; border: none; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
.modal-header { background: var(--primary-grad); color: white; border: none; padding: 20px 25px; }

/* Custom Soft Alert */
.alert-tosca-soft {
    background-color: #f0fdf4 !important;
    border: 1px solid rgba(26, 188, 156, 0.2) !important;
    color: #115e59 !important;
}

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">
    
    <div class="mb-5">
        <h3 class="header-title m-0 tracking-tight">
            <i class="bi bi-gear-complex-fill me-2 text-accent"></i> Pengaturan Pembayaran
        </h3>
        <p class="text-white-50 mb-0">Sesuaikan informasi banyak rekening Bank Transfer dan berkas barcode QRIS Toko</p>
    </div>

    <?php if ($this->session->flashdata('flash')) : ?>
    <div class="alert alert-tosca-soft alert-dismissible fade show rounded-4 shadow-sm mb-4 p-3" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-5 text-accent"></i>
            <span>Data sistem pembayaran toko berhasil <strong><?= $this->session->flashdata('flash'); ?></strong>.</span>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" style="top: 14px;"></button>
    </div>
    <?php endif; ?>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4 p-md-5">
            <div class="row g-5">
                
                <div class="col-lg-7 border-lg-end pe-lg-4 text-dark">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0 d-flex align-items-center gap-2" style="color: var(--primary);">
                            <i class="bi bi-credit-card-2-front-fill"></i> Akun Transfer Bank
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahBank">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Bank
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table modern-table table-borderless align-middle m-0" style="font-size: 0.9rem;">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 50px;">No</th>
                                    <th class="text-start">Bank</th>
                                    <th class="text-start">No. Rekening</th>
                                    <th class="text-start">Atas Nama</th>
                                    <th style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($rekening)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted small fw-semibold">Belum ada akun bank transfer yang ditambahkan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($rekening as $r): ?>
                                    <tr class="text-center">
                                        <td class="text-muted small fw-semibold"><?= $no++; ?></td>
                                        <td class="text-start fw-bold text-dark text-uppercase"><?= $r['nama_bank']; ?></td>
                                        <td class="text-start text-secondary font-monospace fw-medium"><?= $r['no_rekening']; ?></td>
                                        <td class="text-start fw-semibold text-muted text-uppercase" style="font-size: 0.85rem;"><?= $r['atas_nama']; ?></td>
                                        <td>
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                                <button type="button" class="btn btn-sm btn-light text-warning border-end px-2" data-bs-toggle="modal" data-bs-target="#modalEditBank<?= $r['id_bank']; ?>"><i class="bi bi-pencil-square"></i></button>
                                                <a href="<?= base_url('pengaturan/hapus_bank/' . $r['id_bank']); ?>" class="btn btn-sm btn-light text-danger px-2" onclick="return confirm('Hapus rekening bank ini?');"><i class="bi bi-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-5 ps-lg-4 text-center text-md-start">
                    <form action="<?= base_url('pengaturan/update_qris'); ?>" method="post" enctype="multipart/form-data">
                        <h5 class="fw-bold mb-4 d-flex align-items-center justify-content-center justify-content-md-start gap-2" style="color: var(--primary);">
                            <i class="bi bi-qr-code-scan"></i> Barcode QRIS Toko
                        </h5>
                        
                        <div class="mb-4 text-center p-3 bg-light rounded-4 border border-dashed d-inline-block mx-auto d-md-block">
                            <small class="text-muted fw-bold text-uppercase tracking-wider small d-block mb-2">QRIS Saat Ini Aktif</small>
                            <?php 
                                $img_qris = !empty($qris['qr_image']) ? base_url('assets/Images/' . $qris['qr_image']) : 'https://placehold.co/180x180/ffffff/000000/png?text=QR+CODE';
                            ?>
                            <img id="previewQRIS" 
                                 src="<?= $img_qris; ?>" 
                                 class="img-fluid border rounded-3 bg-white p-2 shadow-sm mb-1" 
                                 style="max-height: 180px; min-height: 180px; width: 180px; object-fit: contain;"
                                 onerror="this.onerror=null; this.src='https://placehold.co/180x180/ffffff/000000/png?text=QR+CODE';">
                        </div>

                        <div class="mb-4 text-start">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Upload Barcode QRIS Baru</label>
                            <input type="file" name="qr_image" id="inputQRIS" class="form-control bg-light" accept="image/*">
                        </div>

                        <div class="text-end text-md-start">
                            <button type="submit" class="btn btn-primary-grad w-100">
                                <i class="bi bi-save-fill me-2"></i> Simpan Gambar QRIS
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahBank" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-dark">
            <form action="<?= base_url('pengaturan/tambah_bank'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Rekening Bank</h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Bank</label>
                        <input type="text" name="nama_bank" class="form-control" placeholder="Contoh: BCA, MANDIRI, BRI" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nomor Rekening</label>
                        <input type="text" name="no_rekening" class="form-control" placeholder="Masukkan nomor rekening..." required autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Atas Nama Pemilik</label>
                        <input type="text" name="atas_nama" class="form-control" placeholder="Masukkan nama pemilik rekening..." required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary-grad w-100 py-2">Daftarkan Rekening</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(!empty($rekening)): ?>
    <?php foreach ($rekening as $r): ?>
    <div class="modal fade" id="modalEditBank<?= $r['id_bank']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <form action="<?= base_url('pengaturan/edit_bank/' . $r['id_bank']); ?>" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Rekening Bank</h5>
                        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Bank</label>
                            <input type="text" name="nama_bank" class="form-control" value="<?= $r['nama_bank']; ?>" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nomor Rekening</label>
                            <input type="text" name="no_rekening" class="form-control" value="<?= $r['no_rekening']; ?>" required autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Atas Nama Pemilik</label>
                            <input type="text" name="atas_nama" class="form-control" value="<?= $r['atas_nama']; ?>" required autocomplete="off">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary-grad w-100 py-2">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputQRIS = document.getElementById('inputQRIS');
    const previewQRIS = document.getElementById('previewQRIS');

    if (inputQRIS && previewQRIS) {
        inputQRIS.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) { previewQRIS.src = e.target.result; }
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>