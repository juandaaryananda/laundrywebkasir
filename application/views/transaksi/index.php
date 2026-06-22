<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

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
.tracking-wide { letter-spacing: 0.05em; }

/* Card Glassmorphism Dashboard */
.card-glass { 
    background: rgba(255, 255, 255, 0.96) !important; 
    backdrop-filter: blur(15px); 
    border-radius: 16px; 
    border: 1px solid rgba(255, 255, 255, 0.5); 
    color: var(--text-dark); 
}

/* Mini Stats Dashboard Cards */
.mini-stat-card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 14px;
    padding: 16px 20px;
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
    border-radius: 8px; 
    padding: 10px 20px; 
    transition: all 0.3s ease; 
}
.btn-primary-grad:hover { 
    transform: translateY(-2px); 
    filter: brightness(1.05);
}

/* Table Design Update */
.modern-table { border-collapse: separate; border-spacing: 0 8px; }
.modern-table thead th { 
    background: transparent; 
    color: #64748b; 
    text-transform: uppercase; 
    font-size: 0.72rem; 
    font-weight: 700;
    letter-spacing: 0.05em; 
    padding: 12px 16px; 
    border: none; 
}
.modern-table tbody tr {
    background: #f8fafc;
    transition: all 0.2s ease;
}
.modern-table tbody tr:hover {
    background: #ffffff;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.04) !important;
}
.modern-table tbody td { padding: 14px 16px; border: none; }
.modern-table tbody tr td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
.modern-table tbody tr td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }

.baris-selesai-sempurna {
    background: #f1f5f9 !important;
    opacity: 0.85;
}

.avatar-icon {
    width: 32px;
    height: 32px;
    background: var(--accent-soft);
    color: var(--primary);
    border-radius: 8px; 
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.8rem;
}

/* Custom Badges Kotak Sleek */
.custom-badge { 
    padding: 6px 12px; 
    border-radius: 6px; 
    font-size: 0.72rem; 
    font-weight: 700; 
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.bg-soft-success { background: #f0fdf4; color: #166534; }
.bg-soft-danger { background: #fef2f2; color: #991b1b; }
.bg-soft-info { background: #f0f9ff; color: #0369a1; }
.bg-soft-warning { background: #fff7ed; color: #c2410c; }

/* Form Cari Utama */
.search-input {
    border-radius: 8px 0 0 8px !important;
    border: 1.5px solid #e2e8f0;
    padding: 10px 18px;
}
.btn-search-radius { border-radius: 0 8px 8px 0 !important; padding: 10px 18px; }

.modal-content { border-radius: 14px; border: none; overflow: hidden; }
.modal-header { background: var(--primary-grad); color: white; border: none; padding: 18px 24px; }
.form-select, .form-control { border-radius: 8px; padding: 9px 14px; border: 1.5px solid #e2e8f0; }

.fade-in { animation: fadeIn 0.7s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">
    
    <?php if($this->session->flashdata('error_waktu')): ?>
        <div class="alert alert-danger alert-dismissible fade show fw-bold rounded-3 shadow-sm mb-4 py-3 text-dark border-0" role="alert" style="background-color: #fef2f2; border-left: 5px solid #ef4444 !important;">
            <i class="bi bi-exclamation-octagon-fill me-2 fs-5 text-danger"></i> 
            <?= $this->session->flashdata('error_waktu'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="header-title m-0 tracking-tight"><i class="bi bi-receipt-cutoff me-2 text-accent"></i> Panel Transaksi</h3>
            <p class="text-white-50 mb-0">Daftar monitoring cucian masuk & riwayat kasir harian</p>
        </div>
        <button class="btn btn-light fw-bold rounded-3 px-4 py-2 shadow-sm text-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle-fill me-2"></i> Transaksi Baru
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="mini-stat-card d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-25 text-warning rounded-3"><i class="bi bi-hourglass-split fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block mb-0.5">Antrean Sedang Berjalan</small>
                    <h5 class="m-0 fw-bold tracking-wide">Aktif Diproses</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat-card d-flex align-items-center gap-3">
                <div class="p-3 bg-danger bg-opacity-25 text-danger rounded-3"><i class="bi bi-cash-stack fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block mb-0.5">Belum Selesai Pembayaran</small>
                    <h5 class="m-0 fw-bold tracking-wide">Tagihan Kasir</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mini-stat-card d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-25 text-success rounded-3"><i class="bi bi-box-seam fs-4"></i></div>
                <div>
                    <small class="text-white-50 d-block mb-0.5">Siap Diambil Pemilik</small>
                    <h5 class="m-0 fw-bold tracking-wide">Rak Penyimpanan</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4">

            <div class="row mb-4 align-items-center justify-content-between">
                <div class="col-md-5">
                    <form onsubmit="return false;">
                        <div class="input-group">
                            <input type="text" id="inputCariTransaksi" class="form-control search-input" placeholder="Ketik nama pelanggan untuk mencari..." autocomplete="off">
                            <button class="btn btn-primary-grad btn-search-radius" type="button" disabled><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle m-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 60px;">No</th>
                            <th class="text-start">Nama Pelanggan</th>
                            <th>Paket Layanan</th>
                            <th>Berat Nota</th>
                            <th>Total Biaya</th>
                            <th>Status Bayar</th>
                            <th>Status Cucian</th>
                            <th style="width: 260px;">Tindakan / Opsi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelTransaksiBodyMaster">
                        
                        <?php 
                        $no_master = 1;
                        
                        // FASE 1: AMBIL DATA YANG BELUM SELESAI (DITARUH DI ATAS)
                        foreach ($transaksi as $t): 
                            if ($t['status_ambil'] != 'Sudah Diambil' || $t['status_bayar'] != 'Lunas' || $t['status'] == 'Proses'): 
                        ?>
                        <tr class="text-center baris-transaksi">
                            <td class="text-muted small fw-semibold nomor-urut"><?= $no_master++; ?></td>
                            <td class="text-start fw-bold text-dark nama-pelanggan">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-icon"><?= substr($t['nama'], 0, 1); ?></div>
                                    <span><?= $t['nama']; ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-white text-dark border px-2.5 py-1.5 rounded-2 fw-semibold fs-7"><?= $t['layanan']; ?></span></td>
                            <td class="fw-semibold text-dark"><?= $t['berat']; ?> kg</td>
                            <td class="fw-bold text-primary">Rp <?= number_format($t['total_harga'],0,',','.'); ?></td>
                            <td>
                                <span class="custom-badge <?= ($t['status_bayar'] == 'Lunas') ? 'bg-soft-success' : 'bg-soft-danger'; ?>">
                                    <?= ($t['status_bayar'] == 'Lunas') ? '<i class="bi bi-check-circle-fill"></i> Lunas' : '<i class="bi bi-x-circle-fill"></i> Belum Bayar'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($t['status'] == 'Proses'): ?>
                                    <span class="custom-badge bg-soft-warning"><i class="bi bi-hourglass-split"></i> Diproses</span>
                                <?php else: ?>
                                    <span class="custom-badge bg-soft-info"><i class="bi bi-box-seam"></i> Siap Ambil</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">
                                    <?php if($t['status_bayar'] == 'Belum Bayar'): ?>
                                        <button class="btn btn-sm btn-primary fw-bold rounded-2 px-3 py-1.5 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalBayar<?= $t['id']; ?>"><i class="bi bi-cash-coin me-1"></i>Bayar</button>
                                    <?php endif; ?>

                                    <?php if($t['status'] == 'Proses'): ?>
                                        <a href="<?= base_url('transaksi/selesai/'.$t['id']); ?>" class="btn btn-sm btn-success fw-bold rounded-2 px-3 py-1.5 flex-shrink-0"><i class="bi bi-check2 me-1"></i>Selesai</a>
                                    <?php endif; ?>

                                    <?php if($t['status_ambil'] == 'Belum Diambil' && $t['status'] == 'Selesai' && $t['status_bayar'] == 'Lunas'): ?>
                                        <a href="<?= base_url('transaksi/ambil/'.$t['id']); ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-2 px-3 py-1.5 flex-shrink-0" onclick="return confirm('Konfirmasi penyerahan baju?');"><i class="bi bi-box-arrow-right me-1"></i>Serahkan</a>
                                    <?php endif; ?>

                                    <?php 
                                       $no_hp_raw = isset($t['nohp']) ? $t['nohp'] : '';
                                       if (empty($no_hp_raw) && isset($t['id_pelanggan'])) {
                                           $cek_pelanggan = $this->db->get_where('pelanggan', ['id' => $t['id_pelanggan']])->row_array();
                                           if (!empty($cek_pelanggan)) $no_hp_raw = $cek_pelanggan['nohp'];
                                       }
                                       $no_hp_clean = preg_replace('/[^0-9]/', '', trim($no_hp_raw)); 
                                       if (substr($no_hp_clean, 0, 1) === '0') $no_hp_clean = '62' . substr($no_hp_clean, 1);

                                       $teksFriendly = "Maju Laundry Palangkaraya\n\nHalo Kak " . $t['nama'] . ", ini rincian nota transaksi cuciannya:\nLayanan : " . $t['layanan'] . "\nBerat : " . $t['berat'] . " kg\nTotal : Rp " . number_format($t['total_harga'], 0, ',', '.') . " (" . $t['status_bayar'] . ")\n\n" . ($t['status'] == 'Selesai' ? "Cucian sudah selesai disetrika rapi Kak, siap diambil di outlet ya." : "Cucian saat ini sedang diproses rapi.");
                                       $urlWhatsApp = "https://api.whatsapp.com/send?text=" . urlencode($teksFriendly) . (!empty($no_hp_clean) ? "&phone=" . $no_hp_clean : "");
                                    ?>
                                    <a href="<?= $urlWhatsApp; ?>" target="_blank" class="btn btn-sm btn-outline-success border rounded-2 px-2 py-1.5 flex-shrink-0" title="Kirim WA"><i class="bi bi-whatsapp"></i></a>
                                    <a href="<?= base_url('transaksi/cetak/'.$t['id']); ?>" target="_blank" class="btn btn-sm btn-outline-info border rounded-2 px-2 py-1.5 flex-shrink-0" title="Cetak Nota"><i class="bi bi-printer"></i></a>
                                    <a href="<?= base_url('transaksi/hapus/'.$t['id']); ?>" class="btn btn-sm btn-outline-danger border rounded-2 px-2 py-1.5 flex-shrink-0" onclick="return confirm('Hapus transaksi ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endif; 
                        endforeach; 
                        
                        // FASE 2: AMBIL DATA YANG SUDAH SELESAI & LUNAS & DIAMBIL (DITARUH DI BAWAH)
                        // FIX: Dibatasi HANYA menampilkan riwayat lunas untuk hari ini saja biar tabel tidak kepanjangan
                        $tanggal_hari_ini = date('Y-m-d');
                        
                        foreach ($transaksi as $t): 
                            // Ambil patokan waktu, utamakan tanggal_selesai
                            $tgl_cek = !empty($t['tanggal_selesai']) ? date('Y-m-d', strtotime($t['tanggal_selesai'])) : date('Y-m-d', strtotime($t['tanggal_masuk']));
                            
                            // Tambahkan syarat: $tgl_cek harus sama dengan hari ini
                            if ($t['status_bayar'] == 'Lunas' && $t['status'] == 'Selesai' && $t['status_ambil'] == 'Sudah Diambil' && $tgl_cek == $tanggal_hari_ini): 
                        ?>
                        <tr class="text-center baris-transaksi baris-selesai-sempurna">
                            <td class="text-muted small fw-semibold nomor-urut"><?= $no_master++; ?></td>
                            <td class="text-start fw-bold text-dark nama-pelanggan">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-icon" style="background:#cbd5e1; color:#64748b;"><?= substr($t['nama'], 0, 1); ?></div>
                                    <span class="text-secondary"><?= $t['nama']; ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-white text-muted border px-2.5 py-1.5 rounded-2 fw-semibold fs-7"><?= $t['layanan']; ?></span></td>
                            <td class="fw-semibold text-muted"><?= $t['berat']; ?> kg</td>
                            <td class="fw-bold text-success">Rp <?= number_format($t['total_harga'],0,',','.'); ?></td>
                            <td><span class="custom-badge bg-soft-success"><i class="bi bi-check-circle-fill"></i> Lunas</span></td>
                            <td><span class="custom-badge bg-soft-info"><i class="bi bi-person-check-fill"></i> Diserahkan</span></td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2 flex-nowrap">
                                    <a href="<?= base_url('transaksi/cetak/'.$t['id']); ?>" class="btn btn-sm btn-outline-info border rounded-2 px-3 py-1.5 flex-shrink-0" target="_blank"><i class="bi bi-printer me-1"></i>Nota</a>
                                    <a href="<?= base_url('transaksi/hapus/'.$t['id']); ?>" class="btn btn-sm btn-outline-danger border rounded-2 px-2 py-1.5 flex-shrink-0" onclick="return confirm('Hapus permanen riwayat lunas ini?');" title="Hapus Riwayat"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            endif; 
                        endforeach;

                        if($no_master === 1): 
                        ?>
                        <tr><td colspan="8" class="text-center py-5 text-muted fw-bold">Belum ada rekaman transaksi laundry hari ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div id="rowPencarianKosong" style="display: none;">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-search d-block mb-2 fs-4 text-secondary"></i>
                    <span class="fw-semibold">Nama pelanggan tidak ditemukan dalam tabel ini.</span>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('transaksi'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Transaksi Baru</h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark">
                    <div class="mb-4">
                        <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Pelanggan</label>
                        <select name="id_pelanggan" id="select_pelanggan" class="form-select" required>
                            <option value="">-- Cari Nama atau No. HP --</option>
                            <?php foreach($pelanggan as $p): ?>
                                <option value="<?= $p['id']; ?>"><?= $p['nama']; ?> (<?= $p['nohp']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-4">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Berat (Kg)</label>
                            <input type="number" step="0.1" name="berat" id="berat_input" class="form-control bg-light" placeholder="0.0" required>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Layanan Paket</label>
                            <select name="layanan" id="layanan_select" class="form-select bg-light" required>
                                <option value="">-- Pilih Layanan --</option>
                                <?php foreach($daftar_layanan as $l): ?>
                                    <option value="<?= $l['nama_layanan']; ?>" data-harga="<?= $l['harga']; ?>">
                                        <?= $l['nama_layanan']; ?> (Rp <?= number_format($l['harga'], 0, ',', '.'); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="harga_perkg" id="harga_val">
                    <div class="p-4 bg-light rounded-3 text-center border border-dashed mt-2">
                        <small class="text-muted fw-bold text-uppercase tracking-wider small d-block mb-1">Estimasi Total Bayar</small>
                        <h2 class="m-0 text-primary fw-extrabold" id="total_teks" style="color: var(--primary) !important;">Rp 0</h2>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary-grad w-100 py-3">Simpan & Masukkan Antrean</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($transaksi as $t): ?>
<div class="modal fade" id="modalBayar<?= $t['id']; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 480px;">
        <div class="modal-content shadow-lg border-0">
            <form action="<?= base_url('transaksi/bayar/'.$t['id']); ?>" method="post" style="margin: 0;">
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #2b8b8b, #76c7c0); color: white;">
                    <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                        <i class="bi bi-cash-coin fs-5"></i> Konfirmasi Pembayaran
                    </h5>
                    <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-dark px-4 py-3" style="max-height: 65vh; overflow-y: auto; background-color: #f8fafc;">
                    <div class="p-3 mb-3 text-center border-0 shadow-sm" style="background: white; border-radius: 10px;">
                        <span class="text-muted small fw-bold text-uppercase tracking-wider d-block mb-1" style="font-size: 0.7rem;">Total Tagihan Invoice</span>
                        <h2 class="fw-bold m-0" style="color: #2b8b8b; font-size: 1.8rem; font-weight: 800;">Rp <?= number_format($t['total_harga'],0,',','.'); ?></h2>
                    </div>
                    
                    <div class="mb-3">
                        <label class="fw-bold mb-1.5 text-secondary small text-uppercase tracking-wide" style="font-size: 0.72rem;"><i class="bi bi-wallet2 me-1"></i> Metode Pembayaran</label>
                        <select name="metode_bayar" class="form-select select-metode shadow-sm" data-id="<?= $t['id']; ?>" data-total="<?= $t['total_harga']; ?>" style="border-radius: 10px; padding: 11px 15px;" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="Tunai">Tunai / Cash</option>
                            <option value="Transfer">Bank Transfer</option>
                            <option value="Qris">QRIS Digital</option>
                            <option value="Ganda">Pembayaran Ganda (Tunai + Non-Tunai)</option>
                        </select>
                    </div>

                    <div id="containerSplit<?= $t['id']; ?>" class="mb-3 mt-3 p-3 rounded-3 bg-white border shadow-sm style-split" style="display: none; border-style: dashed !important;">
                        <div class="mb-3">
                            <label class="fw-bold mb-1 text-dark small"><i class="bi bi-cash text-success"></i> 1. Nominal Uang Tunai (Cash)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold small text-muted">Rp</span>
                                <input type="number" name="nominal_tunai_split" class="form-control input-split-cash py-2" id="splitCash<?= $t['id']; ?>" data-id="<?= $t['id']; ?>" placeholder="0" value="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1 text-dark small"><i class="bi bi-qr-code text-primary"></i> 2. Nominal Non-Tunai (QRIS / Bank)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold small text-muted">Rp</span>
                                <input type="number" name="nominal_digital_split" class="form-control input-split-digital py-2" id="splitDigital<?= $t['id']; ?>" data-id="<?= $t['id']; ?>" placeholder="0" value="0">
                            </div>
                        </div>
                        <div class="p-2.5 rounded-3 d-flex align-items-center justify-content-between shadow-xs mt-2" id="wrapperSplitStatus<?= $t['id']; ?>" style="background-color: #fff7ed; border: 1px solid #ffedd5;">
                            <span class="fw-bold text-warning-emphasis small" id="labelSplitStatus<?= $t['id']; ?>">Kekurangan Pembayaran:</span>
                            <span class="fw-bold" id="textSplitStatus<?= $t['id']; ?>" style="font-size: 1.1rem; color: #c2410c;">Rp <?= number_format($t['total_harga'],0,',','.'); ?></span>
                        </div>
                    </div>
                    
                    <div id="containerKalkulator<?= $t['id']; ?>" class="mb-2 mt-3" style="display: none;">
                        <div class="mb-3">
                            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide d-block" style="font-size: 0.72rem;"><i class="bi bi-lightning-charge-fill text-warning"></i> Pilih Uang Cepat (Pintasan)</label>
                            <button type="button" class="btn btn-sm btn-light border fw-bold w-100 mb-2 py-2 shadow-sm text-dark btn-quick-cash" style="border-radius: 8px; font-size: 0.8rem;" data-id="<?= $t['id']; ?>" data-val="pas"><i class="bi bi-check-all text-success me-1"></i> Uang Pas</button>
                            <div class="row g-2">
                                <div class="col-6"><button type="button" class="btn btn-sm btn-outline-primary fw-bold w-100 py-2 btn-quick-cash" style="border-radius: 8px; font-size: 0.8rem; border-color: rgba(43,139,139,0.3); color: #2b8b8b;" data-id="<?= $t['id']; ?>" data-val="10000">Rp 10.000</button></div>
                                <div class="col-6"><button type="button" class="btn btn-sm btn-outline-primary fw-bold w-100 py-2 btn-quick-cash" style="border-radius: 8px; font-size: 0.8rem; border-color: rgba(43,139,139,0.3); color: #2b8b8b;" data-id="<?= $t['id']; ?>" data-val="20000">Rp 20.000</button></div>
                                <div class="col-6"><button type="button" class="btn btn-sm btn-outline-primary fw-bold w-100 py-2 btn-quick-cash" style="border-radius: 8px; font-size: 0.8rem; border-color: rgba(43,139,139,0.3); color: #2b8b8b;" data-id="<?= $t['id']; ?>" data-val="50000">Rp 50.000</button></div>
                                <div class="col-6"><button type="button" class="btn btn-sm btn-outline-primary fw-bold w-100 py-2 btn-quick-cash" style="border-radius: 8px; font-size: 0.8rem; border-color: rgba(43,139,139,0.3); color: #2b8b8b;" data-id="<?= $t['id']; ?>" data-val="100000">Rp 100.000</button></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1.5 text-secondary small text-uppercase tracking-wide" style="font-size: 0.72rem;"><i class="bi bi-cash me-1"></i> Nominal Uang Diterima</label>
                            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                <span class="input-group-text border-end-0 bg-white fw-bold text-muted small">Rp</span>
                                <input type="number" class="form-control border-start-0 py-2.5 fw-bold text-dark input-cash" id="inputCash<?= $t['id']; ?>" data-id="<?= $t['id']; ?>" placeholder="0">
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="p-3 rounded-3 d-flex align-items-center justify-content-between shadow-sm wrapper-display-kembalian" id="wrapperDisplay<?= $t['id']; ?>" style="background-color: #f0fdf4; border: 1.5px solid #bbf7d0;">
                                <span class="fw-bold text-success-emphasis text-uppercase" id="labelStatusKembalian<?= $t['id']; ?>" style="font-size: 0.72rem;">Sisa Kembalian:</span>
                                <h4 class="m-0 fw-bold text-success text-kembalian-val" id="textKembalian<?= $t['id']; ?>" style="font-weight: 800; font-size: 1.3rem;">Rp 0</h4>
                            </div>
                        </div>
                    </div>

                    <div id="infoTransfer<?= $t['id']; ?>" class="mt-3" style="display:none;">
                        <div class="border rounded-3 bg-light overflow-hidden shadow-sm">
                            <button class="btn w-100 d-flex justify-content-between align-items-center bg-white py-2.5 px-3 border-0 text-dark fw-bold btn-toggle-bank" type="button" data-target="#boxListBank<?= $t['id']; ?>" style="font-size: 0.8rem; box-shadow: none;">
                                <span><i class="bi bi-bank me-2 text-primary"></i> Pilihan Rekening Bank</span>
                                <i class="bi bi-chevron-down icon-panah"></i>
                            </button>
                            <div id="boxListBank<?= $t['id']; ?>" class="p-3 bg-white border-top content-bank-slide" style="display: none;">
                                <div class="d-flex flex-column gap-2" style="max-height: 180px; overflow-y: auto;">
                                    <?php if(empty($rekening)): ?>
                                        <div class="p-3 bg-light rounded-3 text-center text-muted small border">Belum ada data rekening bank.</div>
                                    <?php else: ?>
                                        <?php foreach ($rekening as $r): ?>
                                        <div class="p-2.5 bg-light rounded-3 border border-primary border-opacity-25 shadow-sm position-relative" style="border-style: dashed !important;">
                                            <div class="d-flex align-items-center gap-2 text-primary fw-bold mb-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-check-circle-fill text-accent"></i> <span>BANK <?= strtoupper($r['nama_bank']); ?></span>
                                            </div>
                                            <h5 class="fw-bold text-dark tracking-wide my-1 font-monospace" style="font-size: 1rem;"><?= $r['no_rekening']; ?></h5>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">An: <strong class="text-dark text-uppercase"><?= $r['atas_nama']; ?></strong></small>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="infoQris<?= $t['id']; ?>" class="mt-3 text-center p-3 bg-white rounded-3 border shadow-sm" style="display:none;">
                        <small class="text-muted fw-bold d-block mb-2 style-label" style="font-size: 0.75rem;"><i class="bi bi-qr-code-scan me-1 text-primary"></i> Scan QRIS Resmi</small>
                        <?php $img_view_qris = !empty($pembayaran['qr_image']) ? base_url('assets/Images/' . $pembayaran['qr_image']) : 'https://placehold.co/180x180/ffffff/000000/png?text=QR+CODE'; ?>
                        <img src="<?= $img_view_qris; ?>" class="img-fluid border rounded-3 shadow-sm bg-white p-2" style="max-width:150px">
                    </div>
                </div>
                <div class="modal-footer py-3 bg-white border-top px-4 shadow-lg">
                    <button type="submit" class="btn btn-primary-grad w-100 py-2.5 rounded-2 text-white fw-bold fs-6 btn-submit-invoice" id="btnSubmitInvoice<?= $t['id']; ?>">
                        <i class="bi bi-shield-check me-1"></i> Konfirmasi Pelunasan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Logika Hitung Harga Otomatis Form Tambah Transaksi
    const beratIn = document.getElementById('berat_input');
    const laySelect = document.getElementById('layanan_select');
    const totalTeks = document.getElementById('total_teks');
    const hargaVal = document.getElementById('harga_val');

    function hitung() {
        let b = parseFloat(beratIn.value) || 0;
        let h = parseFloat(laySelect.options[laySelect.selectedIndex]?.dataset.harga) || 0;
        hargaVal.value = h;
        totalTeks.innerText = "Rp " + (b * h).toLocaleString('id-ID');
    }
    if(beratIn) beratIn.addEventListener('input', hitung);
    if(laySelect) laySelect.addEventListener('change', hitung);

    // 2. Logika Toggle Metode Pembayaran & Kalkulator Kembalian
    document.querySelectorAll('.select-metode').forEach(s => {
        s.addEventListener('change', function() {
            const id = this.dataset.id;
            const metode = this.value;
            
            document.getElementById('infoTransfer' + id).style.display = (metode === 'Transfer' || metode === 'Ganda') ? 'block' : 'none';
            document.getElementById('infoQris' + id).style.display = (metode === 'Qris' || metode === 'Ganda') ? 'block' : 'none';
            
            const containerKalkulator = document.getElementById('containerKalkulator' + id);
            const containerSplit = document.getElementById('containerSplit' + id);
            const btnSubmit = document.getElementById('btnSubmitInvoice' + id);

            if (metode === 'Tunai') {
                $(containerSplit).slideUp(150);
                $(containerKalkulator).slideDown(300);
                containerKalkulator.querySelector('.input-cash').value = '';
                $(`#textKembalian${id}`).text('Rp 0').removeClass('text-danger').addClass('text-success');
                $(`#labelStatusKembalian${id}`).text('Sisa Kembalian:').removeClass('text-danger-emphasis').addClass('text-success-emphasis');
                $(`#wrapperDisplay${id}`).css({'background-color': '#f0fdf4', 'border-color': '#bbf7d0'});
                if(btnSubmit) btnSubmit.disabled = false;
            } else if (metode === 'Ganda') {
                $(containerKalkulator).slideUp(150);
                $(containerSplit).slideDown(300);
                document.getElementById(`splitCash${id}`).value = 0;
                document.getElementById(`splitDigital${id}`).value = 0;
                
                const totalHarga = parseInt(this.dataset.total) || 0;
                $(`#textSplitStatus${id}`).text(`Rp ${totalHarga.toLocaleString('id-ID')}`).css('color', '#c2410c');
                $(`#labelSplitStatus${id}`).text('Kekurangan Pembayaran:').removeClass('text-success-emphasis').addClass('text-warning-emphasis');
                $(`#wrapperSplitStatus${id}`).css({'background-color': '#fff7ed', 'border-color': '#ffedd5'});
                if(btnSubmit) btnSubmit.disabled = true;
            } else {
                $(containerKalkulator).slideUp(200);
                $(containerSplit).slideUp(200);
                if(btnSubmit) btnSubmit.disabled = false;
            }
        });
    });

    // 3. Logika Perhitungan Uang Kembalian (Tunai Tunggal)
    function jalankanKalkulatorKembalian(id) {
        const selectMetode = document.querySelector(`.select-metode[data-id="${id}"]`);
        if (!selectMetode || selectMetode.value !== 'Tunai') return;

        const totalHarga = parseInt(selectMetode.dataset.total) || 0;
        const inputCashElement = document.getElementById(`inputCash${id}`);
        const uangBayar = parseInt($(inputCashElement).val()) || 0;
        
        const kembalian = uangBayar - totalHarga;
        const $textVal = $(`#textKembalian${id}`);
        const $labelStatus = $(`#labelStatusKembalian${id}`);
        const $wrapperDisplay = $(`#wrapperDisplay${id}`);
        const btnSubmit = document.getElementById('btnSubmitInvoice' + id);
        
        if (uangBayar === 0) {
            $textVal.text('Rp 0').removeClass('text-danger').addClass('text-success');
            $labelStatus.text('Sisa Kembalian:').removeClass('text-danger-emphasis').addClass('text-success-emphasis');
            $wrapperDisplay.css({'background-color': '#f0fdf4', 'border-color': '#bbf7d0'});
            if(btnSubmit) btnSubmit.disabled = false;
        } else if (kembalian < 0) {
            const kurangnya = Math.abs(kembalian).toLocaleString('id-ID');
            $textVal.text(`Minus Rp ${kurangnya}`).removeClass('text-success').addClass('text-danger');
            $labelStatus.text('Uang Kurang:').removeClass('text-success-emphasis').addClass('text-danger-emphasis');
            $wrapperDisplay.css({'background-color': '#fef2f2', 'border-color': '#fecaca'});
            if(btnSubmit) btnSubmit.disabled = true;
        } else {
            const formatKembalian = kembalian.toLocaleString('id-ID');
            $textVal.text(`Rp ${formatKembalian}`).removeClass('text-danger').addClass('text-success');
            $labelStatus.text('Sisa Kembalian:').removeClass('text-danger-emphasis').addClass('text-success-emphasis');
            $wrapperDisplay.css({'background-color': '#f0fdf4', 'border-color': '#bbf7d0'});
            if(btnSubmit) btnSubmit.disabled = false;
        }
    }

    // 4. Perhitungan Pembayaran Ganda (Split Payment)
    function jalankanKalkulatorSplit(id) {
        const selectMetode = document.querySelector(`.select-metode[data-id="${id}"]`);
        if (!selectMetode || selectMetode.value !== 'Ganda') return;

        const totalHarga = parseInt(selectMetode.dataset.total) || 0;
        const tunai = parseInt(document.getElementById(`splitCash${id}`).value) || 0;
        const digital = parseInt(document.getElementById(`splitDigital${id}`).value) || 0;
        
        const totalDibayar = tunai + digital;
        const sisaKekurangan = totalHarga - totalDibayar;
        
        const $textStatus = $(`#textSplitStatus${id}`);
        const $labelStatus = $(`#labelSplitStatus${id}`);
        const $wrapper = $(`#wrapperSplitStatus${id}`);
        const btnSubmit = document.getElementById('btnSubmitInvoice' + id);

        if (sisaKekurangan === 0) {
            $textStatus.text('Rp 0 (PAS)').css('color', '#166534');
            $labelStatus.text('Status Kombinasi:').removeClass('text-warning-emphasis text-danger-emphasis').addClass('text-success-emphasis');
            $wrapper.css({'background-color': '#f0fdf4', 'border-color': '#bbf7d0'});
            if(btnSubmit) btnSubmit.disabled = false;
        } else if (sisaKekurangan > 0) {
            $textStatus.text(`Rp ${sisaKekurangan.toLocaleString('id-ID')}`).css('color', '#c2410c');
            $labelStatus.text('Kekurangan Pembayaran:').removeClass('text-success-emphasis text-danger-emphasis').addClass('text-warning-emphasis');
            $wrapper.css({'background-color': '#fff7ed', 'border-color': '#ffedd5'});
            if(btnSubmit) btnSubmit.disabled = true;
        } else {
            const lebihnya = Math.abs(sisaKekurangan).toLocaleString('id-ID');
            $textStatus.text(`Kelebihan Rp ${lebihnya}`).css('color', '#991b1b');
            $labelStatus.text('Status Input:').removeClass('text-success-emphasis text-warning-emphasis').addClass('text-danger-emphasis');
            $wrapper.css({'background-color': '#fef2f2', 'border-color': '#fecaca'});
            if(btnSubmit) btnSubmit.disabled = true;
        }
    }

    $(document).on('keyup change', '.input-cash', function() {
        jalankanKalkulatorKembalian(this.dataset.id);
    });

    $(document).on('keyup change', '.input-split-cash, .input-split-digital', function() {
        jalankanKalkulatorSplit(this.dataset.id);
    });

    $(document).on('click', '.btn-quick-cash', function(e) {
        e.preventDefault();
        const id = this.dataset.id;
        const tipeVal = this.dataset.val;
        const inputCashElement = document.getElementById(`inputCash${id}`);
        
        if (tipeVal === 'pas') {
            const selectMetode = document.querySelector(`.select-metode[data-id="${id}"]`);
            inputCashElement.value = parseInt(selectMetode.dataset.total) || 0;
        } else {
            inputCashElement.value = parseInt(tipeVal);
        }
        jalankanKalkulatorKembalian(id);
    });

    // 5. JAVASCRIPT LIVE SEARCH UNTUK TABEL MASTER TUNGGAL
    const inputCari = document.getElementById('inputCariTransaksi');
    if(inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            const masterBody = document.getElementById('tabelTransaksiBodyMaster');
            const semuaBaris = masterBody.querySelectorAll('.baris-transaksi');
            let adaDataCocok = false;
            let counterUrut = 1;

            semuaBaris.forEach(row => {
                const nama = row.querySelector('.nama-pelanggan').innerText.toLowerCase();
                if(nama.includes(keyword)) {
                    row.style.display = '';
                    row.querySelector('.nomor-urut').innerText = counterUrut++;
                    adaDataCocok = true;
                } else {
                    row.style.display = 'none';
                }
            });

            const emptyRow = document.getElementById('rowPencarianKosong');
            emptyRow.style.display = (adaDataCocok || semuaBaris.length === 0) ? 'none' : 'block';
        });
    }

    // 6. SLIDE TOGGLE LISTING REKENING BANK
    $(document).on('click', '.btn-toggle-bank', function(e) {
        e.preventDefault();
        const target = $(this).data('target');
        const $panah = $(this).find('.icon-panah');
        $(target).slideToggle(250, function() {
            $panah.toggleClass('bi-chevron-down bi-chevron-up');
        });
    });
});

// 7. Inisialisasi Select2 & Proteksi Jam Batas Sore
$(document).ready(function() {
    $.fn.modal.Constructor.prototype._enforceFocus = function() {};

    $('#select_pelanggan').select2({
        theme: 'bootstrap-5',
        placeholder: '-- Cari Nama atau No. HP --',
        allowClear: true,
        dropdownParent: $('#modalTambah') 
    });

    $('#layanan_select').on('change', function() {
        const layananSelected = $(this).val().toLowerCase();
        const jamSistem = new Date().getHours();
        const cekEkspres = (layananSelected.includes('ekspres') || layananSelected.includes('express') || layananSelected.includes('exp'));

        if (cekEkspres && jamSistem >= 16) {
            alert('⚠️ Pemberitahuan Sistem:\nLayanan Ekspres tidak tersedia di atas jam 16:00 karena outlet akan segera tutup. Silakan pilih layanan reguler.');
            $(this).val('').trigger('change');
            $('#total_teks').text('Rp 0');
        }
    });

    if (new Date().getHours() >= 16) {
        $('#layanan_select option').each(function() {
            const teksOpsi = $(this).val().toLowerCase();
            if (teksOpsi.includes('ekspres') || teksOpsi.includes('express') || teksOpsi.includes('exp')) {
                $(this).attr('disabled', true);
                if (!$(this).text().includes('Closed')) {
                    $(this).text($(this).text() + ' (⚠️ Closed - Max 16:00)');
                }
            }
        });
    }
});
</script>