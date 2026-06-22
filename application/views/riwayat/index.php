<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* --- PENYELAMAT SPASI TABEL RIWAYAT --- */
.modern-table th, .modern-table td {
    white-space: nowrap; 
    padding-left: 15px !important;
    padding-right: 15px !important;
}

/* Beri kelonggaran lebar khusus untuk kolom pelanggan */
.modern-table tbody tr td:nth-child(3), 
.modern-table th:nth-child(3) {
    min-width: 180px; 
}

/* Beri warna teks harga yang lebih tegas dan premium */
.modern-table .text-primary {
    color: #2b8b8b !important;
    font-size: 1.05rem;
}
:root {
    --primary: #2b8b8b;
    --primary-dark: #1e6363;
    --secondary: #4eb6b6;
    --accent: #1abc9c;
    --text-dark: #334155;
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

/* Glassmorphism Card Premium */
.card-glass {
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.5);
    color: var(--text-dark);
}

.header-title {
    font-weight: 800;
    text-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* Table Modern Styling */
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
    padding: 18px 20px;
    border: none;
}

.modern-table tbody tr td:first-child {
    border-top-left-radius: 16px;
    border-bottom-left-radius: 16px;
}
.modern-table tbody tr td:last-child {
    border-top-right-radius: 16px;
    border-bottom-right-radius: 16px;
}

/* Avatar Inisial */
.avatar-circle-sm {
    width: 34px;
    height: 34px;
    background: rgba(43, 139, 139, 0.1);
    color: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.9rem;
}

/* Custom Soft Badges */
.custom-badge {
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.3px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.bg-soft-success { background: #f0fdf4; color: #166534; }
.bg-soft-warning { background: #fff7ed; color: #9a3412; }
.bg-soft-primary { background: #eff6ff; color: #1e40af; }
.bg-soft-secondary { background: #f1f5f9; color: #475569; }

/* Action Buttons */
.btn-cetak-premium {
    background: linear-gradient(135deg, #2b8b8b, #1abc9c);
    color: white !important;
    border: none;
    font-weight: 700;
    font-size: 0.8rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(26, 188, 156, 0.2);
}
.btn-cetak-premium:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 15px rgba(26, 188, 156, 0.4);
    filter: brightness(1.05);
}

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">

    <div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h3 class="header-title m-0 text-white tracking-tight">
                <i class="bi bi-clock-history me-2 text-accent"></i> Riwayat Transaksi (Kasir)
            </h3>
            <p class="text-white-50 mb-0">Arsip seluruh transaksi laundry yang telah diproses oleh kasir</p>
        </div>
        <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm small fw-bold">
            Total Record: <?= !empty($riwayat) ? count($riwayat) : 0; ?>
        </span>
    </div>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4">
            
            <div class="row g-3 mb-4">
                <div class="col-md-7">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Pencarian Data Realtime</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 50px 0 0 50px; border: 1.5px solid #e2e8f0;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="cariRiwayat" class="form-control border-start-0" placeholder="Ketik nama pelanggan atau ID Transaksi..." style="border-radius: 0 50px 50px 0; border: 1.5px solid #e2e8f0; padding: 12px 20px; font-weight: 500;" autocomplete="off">
                    </div>
                </div>
                
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted text-uppercase tracking-wider">Filter Status Pengambilan</label>
                    <select id="filterStatusAmbil" class="form-select" style="border-radius: 50px; border: 1.5px solid #e2e8f0; padding: 12px 20px; font-weight: 500; color: #334155; background-color: white;">
                        <option value="semua">-- Semua Status Ambil --</option>
                        <option value="sudah diambil">Sudah Diambil</option>
                        <option value="belum">Belum Diambil / Di Rak</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle m-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 50px;">No</th>
                            <th>ID Transaksi</th>
                            <th class="text-start">Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Bayar</th>
                            <th>Tgl Selesai</th>
                            <th>Status Ambil</th>
                            <th>Metode Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if(!empty($riwayat)) : ?>
                            <?php foreach ($riwayat as $r): ?>
                            <tr class="text-center baris-riwayat">
                                <td class="text-muted small fw-semibold nomor-urut"><?= $no++; ?></td>
                                
                                <td>
                                    <span class="badge bg-white text-dark border px-2 py-1 rounded-3 small">#TRX-<?= $r['id']; ?></span>
                                </td>

                                <td class="text-start fw-bold text-dark nama-pelanggan">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-circle-sm"><?= strtoupper(substr(trim($r['nama']), 0, 1)); ?></div>
                                        <?= $r['nama']; ?>
                                    </div>
                                </td>
                                
                                <td><span class="fw-semibold text-secondary small"><?= $r['layanan']; ?></span></td>
                                <td class="fw-semibold text-dark"><?= $r['berat']; ?> kg</td>
                                <td class="fw-bold text-primary text-nowrap">Rp <?= number_format($r['total_harga'], 0, ',', '.'); ?></td>
                                
                                <td class="small text-muted fw-semibold"><?= date('d M Y', strtotime($r['tanggal_selesai'])); ?></td>

                                <td class="status-ambil-text">
                                    <span class="custom-badge <?= ($r['status_ambil'] == 'Sudah Diambil') ? 'bg-soft-success' : 'bg-soft-warning'; ?>">
                                        <?= ($r['status_ambil'] == 'Sudah Diambil') ? '<i class="bi bi-check-circle-fill"></i> Sudah Diambil' : '<i class="bi bi-hourglass-split"></i> Belum'; ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if(!empty($r['metode_bayar'])): ?>
                                        <span class="custom-badge bg-soft-primary">
                                            <i class="bi bi-wallet2"></i> <?= $r['metode_bayar']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="custom-badge bg-soft-secondary">
                                            <i class="bi bi-exclamation-circle"></i> Belum Bayar
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a href="<?= base_url('transaksi/cetak/'.$r['id']); ?>" 
                                       class="btn btn-sm btn-cetak-premium rounded-pill px-3 py-2" 
                                       target="_blank"
                                       title="Cetak Struk Kembali">
                                        <i class="bi bi-printer-fill me-1"></i> Struk
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr id="barisKosongAwal">
                                <td colspan="10" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/teal/empty-folder.svg" style="width: 160px;" class="mb-4 opacity-75">
                                    <h5 class="fw-bold text-dark mb-1">Arsip Riwayat Kosong</h5>
                                    <p class="text-muted small">Belum ada riwayat transaksi laundry yang tersimpan di sistem.</p>
                                </td>
                            </tr>
                        <?php endif; ?>

                        <tr id="rowPencarianKosong" style="display: none;">
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x d-block mb-2 fs-2 text-secondary"></i>
                                <span class="fw-semibold">Arsip riwayat transaksi yang Anda cari tidak ditemukan.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputCari = document.getElementById('cariRiwayat');
    const selectFilter = document.getElementById('filterStatusAmbil');
    const semuaBaris = document.querySelectorAll('.baris-riwayat');
    const rowPencarianKosong = document.getElementById('rowPencarianKosong');

    function jalankanFilter() {
        const keyword = inputCari.value.toLowerCase().trim();
        const statusPilihan = selectFilter.value.toLowerCase();
        let adaDataCocok = false;
        let counterUrut = 1;

        semuaBaris.forEach(row => {
            const idTx = row.cells[1].innerText.toLowerCase();
            const nama = row.querySelector('.nama-pelanggan').innerText.toLowerCase();
            const statusAmbil = row.querySelector('.status-ambil-text').innerText.toLowerCase();

            const cocokKeyword = idTx.includes(keyword) || nama.includes(keyword);
            const cocokStatus = (statusPilihan === 'semua') || 
                                (statusPilihan === 'sudah diambil' && statusAmbil.includes('sudah diambil')) || 
                                (statusPilihan === 'belum' && statusAmbil.includes('belum'));

            if (cocokKeyword && cocokStatus) {
                row.style.display = '';
                row.querySelector('.nomor-urut').innerText = counterUrut++; 
                adaDataCocok = true;
            } else {
                row.style.display = 'none';
            }
        });

        if (!adaDataCocok && semuaBaris.length > 0) {
            rowPencarianKosong.style.display = '';
        } else {
            rowPencarianKosong.style.display = 'none';
        }
    }

    if (inputCari) inputCari.addEventListener('input', jalankanFilter);
    if (selectFilter) selectFilter.addEventListener('change', jalankanFilter);
});
</script>