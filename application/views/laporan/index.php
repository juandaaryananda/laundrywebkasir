<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// TRIK SULTAN: Panggil data profil toko langsung di view
$CI =& get_instance();
$profil_sistem = $CI->db->get_where('tbl_profil_toko', ['id' => 1])->row_array();
$nama_laundry_dinamis = !empty($profil_sistem['nama_laundry']) ? strtoupper($profil_sistem['nama_laundry']) : 'MAJU LAUNDRY';
?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

<div class="container py-5 fade-in">

    <div class="print-header-section">
        <h4>LAPORAN PENDAPATAN OPERASIONAL <?= $nama_laundry_dinamis; ?></h4>
        <p>Palangkaraya, Kalimantan Tengah</p>
        <p>Periode Tanggal: <?= (!empty($tanggal)) ? date('d F Y', strtotime($tanggal)) : date('d F Y'); ?></p>
    </div>

    <div class="mb-5 no-print-section">
        <h3 class="header-title m-0 text-white tracking-tight">
            <i class="bi bi-calendar-check-fill me-2 text-accent"></i> Laporan Pendapatan (Owner Panel)
        </h3>
        <p class="text-white-50 mb-0">Analisis pembukuan omset pemasukan harian dan rekapitulasi berkala</p>
    </div>

    <div class="row g-4 mb-4 no-print-section">
        <div class="col-md-5">
            <div class="card card-glass shadow-sm h-100">
                <div class="card-body p-4">
                    <small class="text-muted fw-bold text-uppercase tracking-wider d-block mb-2" style="font-size:0.7rem;"><i class="bi bi-filter-left me-1"></i> Filter Monitor Harian</small>
                    
                    <?= form_open('transaksi/laporan', ['class' => 'd-flex align-items-end gap-2 m-0']); ?>
                        <div class="flex-grow-1">
                            <input type="date" name="tanggal" class="form-control border bg-light py-2" value="<?= $tanggal ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary-grad px-4 py-2.5 rounded-2">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card card-glass shadow-sm h-100">
                <div class="card-body p-4">
                    <small class="text-muted fw-bold text-uppercase tracking-wider d-block mb-2" style="font-size:0.7rem;"><i class="bi bi-file-earmark-pdf text-danger me-1"></i> Cetak PDF Rekapitulasi Periode Berjalan</small>
                    
                    <?= form_open('transaksi/cetak_periode', ['method' => 'get', 'target' => '_blank', 'class' => 'd-flex align-items-end gap-2 m-0']); ?>
                        <div class="w-100">
                            <input type="date" name="tgl_mulai" class="form-control bg-light py-2" required>
                        </div>
                        <span class="text-dark fw-bold mb-2">s/d</span>
                        <div class="w-100">
                            <input type="date" name="tgl_sampai" class="form-control bg-light py-2" required>
                        </div>
                        <button type="submit" class="btn btn-pdf-premium py-2.5 px-4 text-nowrap">
                            <i class="bi bi-printer-fill me-1"></i> Rekap PDF
                        </button>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4 p-md-5">

            <div class="row align-items-center g-4">
                <div class="col-12">
                    <div class="income-banner">
                        <div class="d-flex align-items-center ps-2">
                            <div>
                                <small class="text-white-50 d-block fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Pemasukan Dana (Tanggal Terpilih)</small>
                                <h2 class="m-0 fw-extrabold tracking-tight text-white mt-1" style="font-size: 2rem;">Rp <?= number_format($total['total_harga'] ?? 0, 0, ',', '.'); ?></h2>
                            </div>
                        </div>
                        <div class="text-end bg-black bg-opacity-10 px-4 py-2 rounded-3 border border-white border-opacity-10 shadow-sm my-auto me-2">
                            <small class="text-white-50 d-block small fw-bold text-uppercase tracking-wide" style="font-size: 0.65rem;">Jumlah Nota</small>
                            <span class="fw-bold fs-5 text-white"><?= !empty($laporan) ? count($laporan) : 0; ?> Transaksi</span>
                        </div>
                    </div>
                </div>
            </div>

            <?php 
                $lunas = 0; $belum_lunas = 0;
                if(!empty($laporan)) {
                    foreach($laporan as $row) {
                        if($row['status_bayar'] == 'Lunas') { $lunas++; } else { $belum_lunas++; }
                    }
                }
            ?>
            
            <?php if(isset($chart_labels) && isset($chart_values)): ?>
            <div class="row mt-4 g-4 chart-box-wrapper">
                <div class="col-md-8">
                    <div class="p-4 bg-white rounded-3 border shadow-sm h-100">
                        <small class="text-muted fw-bold text-uppercase d-block mb-3" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                            <i class="bi bi-graph-up text-primary me-1"></i> Grafik Analitik Tren Pendapatan (7 Hari Terakhir)
                        </small>
                        <div style="position: relative; height: 180px; width: 100%;">
                            <canvas id="weeklyOmsetChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="p-4 bg-white rounded-3 border shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block mb-3 text-center" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                <i class="bi bi-pie-chart-fill text-accent me-1"></i> Rasio Invoice Harian
                            </small>
                            <div class="mx-auto" style="width: 130px; height: 130px;">
                                <canvas id="miniReportChart"></canvas>
                            </div>
                        </div>
                        <div class="text-center mt-3 pt-3 border-top">
                            <span class="small fw-bold text-dark"><span class="text-success"><?= $lunas; ?> Lunas</span> &bull; <span class="text-danger"><?= $belum_lunas; ?> Belum</span></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="d-flex align-items-center justify-content-between my-4">
                <hr class="flex-grow-1 m-0 opacity-25 text-secondary">
                <?php if(!empty($laporan)): ?>
                    <button onclick="window.print()" class="btn btn-sm btn-light border text-dark fw-bold rounded-2 px-4 py-2 ms-3 shadow-sm no-print-section">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak Rekap Hari Terpilih
                    </button>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle m-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 60px;">No</th>
                            <th class="text-start">Nama Pelanggan</th>
                            <th>Layanan Paket</th>
                            <th>Berat Muatan</th>
                            <th>Total Bayar</th>
                            <th>Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php if(!empty($laporan)) : ?>
                            <?php foreach($laporan as $l): ?>
                            <tr class="text-center">
                                <td class="text-muted small fw-semibold"><?= $no++; ?></td>
                                <td class="text-start fw-bold text-dark"><?= !empty($l['nama']) ? $l['nama'] : '<span class="text-danger">Pelanggan Tanpa Nama</span>'; ?></td>
                                <td><span class="badge bg-white text-dark border px-2.5 py-1.5 rounded-2 small fw-semibold"><?= $l['layanan']; ?></span></td>
                                <td class="fw-semibold text-dark"><?= $l['berat']; ?> kg</td>
                                <td class="fw-bold text-nowrap nominal-harga">Rp <?= number_format($l['total_harga'], 0, ',', '.'); ?></td>
                                
                                <td>
                                    <span class="custom-badge <?= ($l['status_bayar'] == 'Lunas') ? 'bg-soft-success' : 'bg-soft-danger'; ?> mb-1">
                                        <?= ($l['status_bayar'] == 'Lunas') ? '<i class="bi bi-check-circle-fill"></i> Lunas' : '<i class="bi bi-x-circle-fill"></i> Belum Lunas'; ?>
                                    </span>
                                    
                                    <?php if($l['status_bayar'] == 'Lunas' && !empty($l['metode_bayar'])): ?>
                                        <div class="mt-1 d-block">
                                            <?php if($l['metode_bayar'] === 'Tunai'): ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-focus rounded-2 px-2 py-0.5" style="font-size: 0.65rem;">
                                                    <i class="bi bi-cash me-1"></i> Cash
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-focus rounded-2 px-2 py-0.5" style="font-size: 0.65rem;">
                                                    <?php if($l['metode_bayar'] === 'Ganda'): ?>
                                                        <i class="bi bi-arrow-left-right me-1"></i> Split (Ganda)
                                                    <?php elseif($l['metode_bayar'] === 'Qris'): ?>
                                                        <i class="bi bi-qr-code-scan me-1"></i> QRIS
                                                    <?php else: ?>
                                                        <i class="bi bi-bank me-1"></i> <?= $l['metode_bayar']; ?>
                                                    <?php endif; ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/teal/data-analysis.svg" style="width: 160px;" class="mb-4 opacity-75">
                                    <h5 class="fw-bold text-dark mb-1">Data Pembukuan Kosong</h5>
                                    <p class="text-muted small mb-0">Tidak ada arsip rekaman transaksi masuk pada tanggal yang Anda pilih.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if(isset($sql_terakhir)): ?>
            <div class="mt-5 p-3 rounded-3 border bg-light text-dark no-print-section" style="border-style: dashed !important; font-size: 0.8rem;">
                <h6 class="fw-bold text-danger m-0 mb-2"><i class="bi bi-bug-fill"></i> Panel Monitor Debugging (Hanya Terlihat di Layarmu)</h6>
                <span class="d-block mb-1"><strong>Tanggal Aktif Terbaca:</strong> <code class="bg-white px-2 py-0.5 border rounded text-primary fw-bold"><?= $tanggal; ?></code></span>
                <span class="d-block"><strong>Query SQL Terakhir ke MySQL:</strong></span>
                <pre class="bg-white p-2 border rounded mt-1 m-0 text-muted font-monospace" style="white-space: pre-wrap; font-size: 0.75rem;"><?= $sql_terakhir; ?></pre>
            </div>
            <?php endif; ?>

            <div class="print-footer-signature">
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4 text-center">
                        <p class="mb-1">Palangkaraya, <?= date('d F Y'); ?></p>
                        <p class="fw-bold text-uppercase">Penanggung Jawab,</p>
                        <div style="height: 70px;"></div> 
                        <p class="fw-bold text-decoration-underline m-0">JUANDA ARYA NANDA</p>
                        <small class="text-muted d-block" style="font-size: 9pt;">Admin Utama / Owner</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. GRAFIK PIE CHART (RASIO PEMBAYARAN)
    const ctxPie = document.getElementById('miniReportChart');
    if(ctxPie) {
        new Chart(ctxPie, {
            type: 'doughnut', // Menggunakan doughnut agar terlihat lebih modern
            data: {
                labels: ['Lunas', 'Belum Lunas'],
                datasets: [{
                    data: [<?= $lunas; ?>, <?= $belum_lunas; ?>],
                    backgroundColor: ['#2b8b8b', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                cutout: '65%' // Membuat lubang di tengah donat
            }
        });
    }

    // 2. GRAFIK LINE CHART LUXURY (TREN OMSET MINGGUAN)
    <?php if(isset($chart_labels) && isset($chart_values)): ?>
    const ctxLine = document.getElementById('weeklyOmsetChart');
    if(ctxLine) {
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: <?= $chart_labels; ?>,
                datasets: [{
                    label: 'Omset Masuk (Rp)',
                    data: <?= $chart_values; ?>,
                    borderColor: '#2b8b8b',
                    backgroundColor: 'rgba(43, 139, 139, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4, // Garis melengkung halus yang disukai dosen
                    pointBackgroundColor: '#1abc9c',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5] },
                        ticks: {
                            callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); },
                            font: { size: 10, weight: '600', family: "'Plus Jakarta Sans', sans-serif" }
                        }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { font: { size: 10, weight: 'bold', family: "'Plus Jakarta Sans', sans-serif" } } 
                    }
                }
            }
        });
    }
    <?php endif; ?>
});
</script>