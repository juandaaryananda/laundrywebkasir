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

/* Custom Badge Pill */
.custom-badge { 
    padding: 6px 14px; 
    border-radius: 50px; 
    font-size: 0.72rem; 
    font-weight: 700; 
    letter-spacing: 0.3px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.bg-soft-tosca { background: #e6f4f4; color: #1e6363; }
.bg-soft-purple { background: #f3e8ff; color: #6b21a8; }
.bg-soft-amber { background: #fff7ed; color: #9a3412; }

/* Modal Styling Premium */
.modal-content { border-radius: 28px; border: none; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
.modal-header { background: var(--primary-grad); color: white; border: none; padding: 20px 25px; }
.modal-body { padding: 25px; }
.modal-footer { border: none; padding: 0 25px 25px 25px; }

/* Form Control Inside Modal */
.form-control, .input-group-text {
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
.input-group .form-control {
    border-top-left-radius: 0px !important;
    border-bottom-left-radius: 0px !important;
}
.input-group-text {
    border-top-right-radius: 0px !important;
    border-bottom-right-radius: 0px !important;
    background-color: #f8fafc;
    font-weight: 700;
    color: #64748b;
}

/* Teks Helper Live Format Rupiah */
.live-rupiah-text {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--primary);
    display: block;
}

/* Custom Soft Alert Notifikasi */
.alert-tosca-soft {
    background-color: #f0fdf4 !important;
    border: 1px solid rgba(22, 101, 52, 0.15) !important;
    color: #166534 !important;
}

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">
    
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <div>
            <h3 class="header-title m-0 tracking-tight"><i class="bi bi-tags-fill me-2 text-accent"></i> Master Layanan</h3>
            <p class="text-white-50 mb-0">Atur jenis ketersediaan paket layanan beserta standar tarif kasir harian</p>
        </div>
        <button class="btn btn-light fw-bold rounded-pill px-4 py-2 shadow-sm text-primary transition-all" data-bs-toggle="modal" data-bs-target="#modalTambahLayanan" style="transition: 0.3s;">
            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Layanan
        </button>
    </div>

    <?php if ($this->session->flashdata('flash')) : ?>
    <div class="alert alert-tosca-soft alert-dismissible fade show rounded-4 shadow-sm mb-4 p-3" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>Data paket master layanan berhasil <strong><?= $this->session->flashdata('flash'); ?></strong>.</span>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close" style="top: 14px;"></button>
    </div>
    <?php endif; ?>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4">

            <div class="row mb-4">
                <div class="col-md-5">
                    <form onsubmit="return false;">
                        <div class="input-group">
                            <input type="text" id="cariLayanan" class="form-control search-input" placeholder="Cari nama paket layanan..." autocomplete="off">
                            <button class="btn btn-primary-grad btn-search-radius" type="button" disabled>
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle m-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 80px;">No</th>
                            <th class="text-start">Nama Jenis Layanan</th>
                            <th>Kategori Estimasi</th>
                            <th>Harga / Kg / Satuan</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelLayananBody">
                        <?php if(empty($layanan)): ?>
                            <tr id="barisKosongLayanan">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam d-block mb-2 fs-2 text-secondary"></i>
                                    <span class="fw-semibold">Belum ada data layanan yang didaftarkan.</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($layanan as $l): 
                                $nama_layanan_lower = strtolower($l['nama_layanan']);
                            ?>
                            <tr class="text-center baris-layanan">
                                <td class="text-muted small fw-semibold nomor-urut"><?= $no++; ?></td>
                                <td class="text-start fw-bold text-dark nama-layanan"><?= $l['nama_layanan']; ?></td>
                                
                                <td>
                                    <?php if(strpos($nama_layanan_lower, 'express') !== false || strpos($nama_layanan_lower, 'kilat') !== false): ?>
                                        <span class="custom-badge bg-soft-amber"><i class="bi bi-lightning-charge-fill"></i> Express / Kilat</span>
                                    <?php elseif(strpos($nama_layanan_lower, 'setrika') !== false && strpos($nama_layanan_lower, 'cuci') !== false): ?>
                                        <span class="custom-badge bg-soft-tosca"><i class="bi bi-water"></i> Komplit Reguler</span>
                                    <?php else: ?>
                                        <span class="custom-badge bg-soft-purple"><i class="bi bi-stars"></i> Khusus / Satuan</span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold text-nowrap" style="color: var(--primary) !important; font-size: 1.05rem;">Rp <?= number_format($l['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <div class="btn-group shadow-sm rounded-pill overflow-hidden border">
                                        <button class="btn btn-sm btn-light text-warning border-end px-3" data-bs-toggle="modal" data-bs-target="#modalEditLayanan<?= $l['id']; ?>" title="Edit Tarif"><i class="bi bi-pencil-square fs-6"></i></button>
                                        <a href="<?= base_url('layanan/hapus/' . $l['id']); ?>" class="btn btn-sm btn-light text-danger px-3" onclick="return confirm('Yakin ingin menghapus jenis layanan ini dari sistem?');" title="Hapus"><i class="bi bi-trash fs-6"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <tr id="rowPencarianKosong" style="display: none;">
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-tags d-block mb-2 fs-2 text-secondary"></i>
                                <span class="fw-semibold">Paket layanan laundry tidak ditemukan.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahLayanan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('layanan'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Layanan Baru</h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    <div class="mb-4">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Komplit Express, Setrika Saja" required autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Harga per Kg / Satuan Tarif</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" class="form-control input-harga" placeholder="Contoh: 8000" required autocomplete="off">
                        </div>
                        <small class="live-rupiah-text px-1"></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary-grad w-100 py-3">Simpan & Daftarkan Tarif Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($layanan as $l): ?>
<div class="modal fade" id="modalEditLayanan<?= $l['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('layanan/ubah/' . $l['id']); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Layanan</h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    <div class="mb-4">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control" value="<?= $l['nama_layanan']; ?>" required autocomplete="off">
                    </div>
                    <div class="mb-2">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Harga per Kg / Satuan Tarif</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga" class="form-control input-harga" value="<?= $l['harga']; ?>" required autocomplete="off">
                        </div>
                        <small class="live-rupiah-text px-1">Terformat: Rp <?= number_format($l['harga'], 0, ',', '.'); ?></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary-grad w-100 py-3">Simpan Pembaruan Tarif</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Logika Live Search Filter Layanan
    const inputCari = document.getElementById('cariLayanan');
    const semuaBaris = document.querySelectorAll('.baris-layanan');
    const rowPencarianKosong = document.getElementById('rowPencarianKosong');

    if(inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            let adaDataCocok = false;
            let counterUrut = 1;

            semuaBaris.forEach(row => {
                const namaLayanan = row.querySelector('.nama-layanan').innerText.toLowerCase();

                if(namaLayanan.includes(keyword)) {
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

    // 2. Logika Real-time Text Format Rupiah Helper
    const inputsHarga = document.querySelectorAll('.input-harga');
    
    inputsHarga.forEach(input => {
        input.addEventListener('input', function() {
            const nominal = this.value;
            const containerTeks = this.closest('.mb-2').querySelector('.live-rupiah-text');
            
            if(nominal === '' || nominal < 0) {
                containerTeks.innerText = '';
                return;
            }

            // Jalankan fungsi format mata uang ribuan
            const formatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(nominal);

            containerTeks.innerText = 'Terformat: ' + formatted;
        });
    });
});
</script>