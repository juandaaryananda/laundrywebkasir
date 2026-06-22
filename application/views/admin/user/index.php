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

.btn-primary-grad { 
    background: var(--primary-grad); 
    border: none; 
    color: white !important; 
    font-weight: 700; 
    border-radius: 50px; 
    padding: 11px 24px; 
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
    border-spacing: 0 12px;
}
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
    border-radius: 16px;
    transition: all 0.2s ease;
}
.modern-table tbody tr:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05) !important;
}
.modern-table tbody td { 
    padding: 16px 20px; 
    border: none; 
}
.modern-table th, .modern-table td {
    white-space: nowrap;
}

.modern-table tbody tr td:first-child { border-top-left-radius: 16px; border-bottom-left-radius: 16px; }
.modern-table tbody tr td:last-child { border-top-right-radius: 16px; border-bottom-right-radius: 16px; }

/* Avatar Inisial Kasir Semula */
.avatar-kasir {
    width: 36px;
    height: 36px;
    background: var(--accent-soft);
    color: var(--primary);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.95rem;
}

/* Input Search Modern */
.search-input {
    border-radius: 50px 0 0 50px !important;
    border: 1.5px solid #e2e8f0;
    padding: 12px 24px;
    font-weight: 500;
}
.search-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.15);
    outline: none;
}
.btn-search-radius {
    border-radius: 0 50px 50px 0 !important;
    padding: 12px 24px;
}

/* Custom Soft Badge Access Role */
.custom-badge { 
    padding: 6px 14px; 
    border-radius: 50px; 
    font-size: 0.72rem; 
    font-weight: 700; 
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.bg-soft-info { background: #e0f2fe; color: #0369a1; }

/* Modal Styling Premium */
.modal-content { border-radius: 28px; border: none; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
.modal-header { background: var(--primary-grad); color: white; border: none; padding: 20px 25px; }
.modal-body { padding: 25px; }
.modal-footer { border: none; padding: 0 25px 25px 25px; }

/* Form Control Inside Modal */
.form-control {
    border-radius: 12px;
    padding: 10px 15px;
    border: 1.5px solid #e2e8f0;
    font-weight: 500;
    color: #334155;
}
.form-control:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.15);
}

/* Penyelamat Tabrakan Ikon Password Browser */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none;
}
input[type="password"]::-webkit-contacts-auto-fill-button,
input[type="password"]::-webkit-credentials-auto-fill-button {
    display: none !important;
}

/* Custom Soft Alert Notifikasi */
.alert-tosca-soft {
    background-color: #f0fdf4 !important;
    border: 1px solid rgba(22, 101, 52, 0.15) !important;
    color: #166534 !important;
}
.alert-danger-soft {
    background-color: #fef2f2 !important;
    border: 1px solid rgba(153, 27, 27, 0.15) !important;
    color: #991b1b !important;
}

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <div>
            <h3 class="header-title m-0 tracking-tight"><i class="bi bi-person-badge-fill me-2 text-accent"></i> Kelola Akun Kasir</h3>
            <p class="text-white-50 mb-0">Atur kredensial login dan hak akses operasional kasir karyawan</p>
        </div>
        <button class="btn btn-light fw-bold rounded-pill px-4 py-2 shadow-sm text-primary transition-all" data-bs-toggle="modal" data-bs-target="#modalTambahKasir" style="transition: 0.3s;">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Kasir Baru
        </button>
    </div>

    <?php if ($this->session->flashdata('sukses_user')) : ?>
        <div class="alert alert-tosca-soft alert-dismissible fade show rounded-4 shadow-sm mb-4 p-3" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <span><?= $this->session->flashdata('sukses_user'); ?></span>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" style="top: 14px;"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($this->session->flashdata('error_user')) : ?>
        <div class="alert alert-danger-soft alert-dismissible fade show rounded-4 shadow-sm mb-4 p-3" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-circle-fill fs-5"></i>
                <span><?= $this->session->flashdata('error_user'); ?></span>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" style="top: 14px;"></button>
        </div>
    <?php endif; ?>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4">

            <div class="row mb-4">
                <div class="col-md-5">
                    <form onsubmit="return false;">
                        <div class="input-group">
                            <input type="text" id="cariAkunKasir" class="form-control search-input" placeholder="Cari nama atau email kasir..." autocomplete="off">
                            <button class="btn btn-primary-grad btn-search-radius" type="button" disabled>
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle mb-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 80px;">No</th>
                            <th class="text-start">Nama Lengkap</th>
                            <th class="text-start">Email Akun</th>
                            <th>Role Hak Akses</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelKasirBody">
                        <?php if(empty($kasir)): ?>
                            <tr id="barisKosongAwal">
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/teal/work-from-home.svg" style="width: 140px;" class="mb-3 opacity-75">
                                    <p class="text-muted small mb-0 fw-semibold">Belum ada akun operasional kasir yang didaftarkan ke sistem.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($kasir as $k): ?>
                            <tr class="text-center baris-kasir">
                                <td class="text-muted small fw-semibold nomor-urut"><?= $no++; ?></td>
                                <td class="text-start fw-bold text-dark nama-kasir">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-kasir"><?= strtoupper(substr($k['nama_lengkap'], 0, 1)); ?></div>
                                        <?= $k['nama_lengkap']; ?>
                                    </div>
                                </td>
                                <td class="text-start text-secondary fw-medium email-kasir"><?= $k['email']; ?></td>
                                <td>
                                    <span class="custom-badge bg-soft-info">
                                        <i class="bi bi-shield-lock-fill"></i> <?= $k['role']; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                        <button class="btn btn-sm btn-light text-warning border-end px-3" data-bs-toggle="modal" data-bs-target="#modalEditKasir<?= $k['id_user']; ?>" title="Edit Akun Kasir"><i class="bi bi-pencil-square fs-6"></i></button>
                                        <a href="<?= base_url('admin/user/hapus/'.$k['id_user']); ?>" class="btn btn-sm btn-light text-danger px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus akun akses kasir ini?');" title="Hapus Akun permanent"><i class="bi bi-trash fs-6"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <tr id="rowPencarianKosong" style="display: none;">
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x d-block mb-2 fs-2 text-secondary"></i>
                                <span class="fw-semibold">Data akun karyawan kasir tidak ditemukan.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahKasir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-xl">
            <form action="<?= base_url('admin/user/tambah'); ?>" method="post">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person-plus-fill fs-4"></i>
                        <h5 class="modal-title fw-bold m-0">Pendaftaran Kasir</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Lengkap Karyawan</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap kasir..." required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Email Aktif (Username Login)</label>
                        <input type="email" name="email" class="form-control" placeholder="contoh: kasirmaju@gmail.com" required autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Password Akun</label>
                        <div class="input-group">
                            <input type="password" name="password" id="passTambah" class="form-control" style="border-radius: 12px 0 0 12px;" placeholder="Masukkan sandi minimal 6 karakter..." required>
                            <button class="btn btn-outline-secondary btn-toggle-pass" type="button" data-target="passTambah" style="border-radius: 0 12px 12px 0; border: 1.5px solid #e2e8f0;">
                                <i class="bi bi-eye-slash-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-grad px-4">Simpan & Daftarkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(!empty($kasir)): ?>
    <?php foreach ($kasir as $k): ?>
    <div class="modal fade" id="modalEditKasir<?= $k['id_user']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> 
            <div class="modal-content shadow-xl border-0">
                <form action="<?= base_url('admin/user/edit/'.$k['id_user']); ?>" method="post">
                    <div class="modal-header text-white border-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-person-gear me-2"></i> Edit Akses Data Kasir</h5>
                        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-start text-dark p-4">
                        
                        <div class="mb-3">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Lengkap Karyawan</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= $k['nama_lengkap']; ?>" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Email Akun Login</label>
                            <input type="email" name="email" class="form-control" value="<?= $k['email']; ?>" required autocomplete="off">
                        </div>
                        <div class="mb-2">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Sandi / Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="passEdit<?= $k['id_user']; ?>" class="form-control" style="border-radius: 12px 0 0 12px;" placeholder="Isi hanya jika ingin mengubah password lama...">
                                <button class="btn btn-outline-secondary btn-toggle-pass" type="button" data-target="passEdit<?= $k['id_user']; ?>" style="border-radius: 0 12px 12px 0; border: 1.5px solid #e2e8f0;">
                                    <i class="bi bi-eye-slash-fill"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-grad px-4">Simpan Perubahan</button>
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
    // Logika Live Search Tabel Akun Kasir
    const inputCari = document.getElementById('cariAkunKasir');
    const semuaBaris = document.querySelectorAll('.baris-kasir');
    const rowPencarianKosong = document.getElementById('rowPencarianKosong');

    if(inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            let adaDataCocok = false;
            let counterUrut = 1;

            semuaBaris.forEach(row => {
                const nama = row.querySelector('.nama-kasir').innerText.toLowerCase();
                const email = row.querySelector('.email-kasir').innerText.toLowerCase();

                if(nama.includes(keyword) || email.includes(keyword)) {
                    row.style.display = '';
                    row.querySelector('.nomor-urut').innerText = counterUrut++;
                    adaDataCocok = true;
                } else {
                    row.style.display = 'none';
                }
            });

            if(!adaDataCocok && semuaBaris.length > 0) {
                rowPencarianKosong.style.display = '';
            } else {
                rowPencarianKosong.style.display = 'none';
            }
        });
    }

    // Logika Show/Hide Password Toggle
    const tombolToggle = document.querySelectorAll('.btn-toggle-pass');
    tombolToggle.forEach(btn => {
        btn.addEventListener('click', function() {
            const idTarget = this.getAttribute('data-target');
            const inputPass = document.getElementById(idTarget);
            const ikon = this.querySelector('i');

            if(inputPass.type === 'password') {
                inputPass.type = 'text';
                ikon.className = 'bi bi-eye-fill text-primary';
            } else {
                inputPass.type = 'password';
                ikon.className = 'bi bi-eye-slash-fill';
            }
        });
    });
});
</script>