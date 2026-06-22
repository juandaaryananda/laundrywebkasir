<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root {
    --primary: #2b8b8b;
    --primary-dark: #1e6363;
    --secondary: #4eb6b6;
    --accent: #1abc9c;
    --primary-grad: linear-gradient(135deg, #2b8b8b, #76c7c0);
    --glass-bg: rgba(255, 255, 255, 0.96);
    --text-dark: #1e293b;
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

/* Glassmorphism Card Enhanced */
.card-glass {
    background: var(--glass-bg) !important;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.6);
    border-radius: 28px;
    color: var(--text-dark);
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.card-glass:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
}

/* Stats Styling */
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    background: var(--primary-grad);
    color: white;
    box-shadow: 0 10px 20px rgba(43, 139, 139, 0.25);
}

.stat-value {
    font-size: 2.2rem;
    font-weight: 800;
    margin-bottom: 0;
    color: var(--text-dark);
    letter-spacing: -1px;
}

.stat-label {
    color: #64748b;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.08em;
}

/* BARU: Quick Action Buttons */
.quick-link-btn {
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: white !important;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.quick-link-btn:hover {
    background: white;
    color: var(--primary-dark) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* BARU: Modern Table Inside Dashboard */
.dashboard-table {
    font-size: 0.88rem;
}
.dashboard-table thead th {
    color: #64748b;
    font-size: 0.72rem;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
    padding: 12px 15px;
    border-bottom: 1.5px solid #e2e8f0;
}
.dashboard-table tbody td {
    padding: 12px 15px;
    color: var(--text-dark);
    border-bottom: 1px solid #f1f5f9;
}
.badge-process {
    background: #fff7ed;
    color: #c2410c;
    padding: 5px 12px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.7rem;
}

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">
    
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg text-white p-4 overflow-hidden" 
                 style="background: linear-gradient(135deg, rgba(43, 139, 139, 0.95), rgba(118, 199, 192, 0.95)); border-radius: 24px; backdrop-filter: blur(10px);">
                <div class="row align-items-center g-4">
                    
                    <div class="col-md-7 col-lg-8 text-center text-md-start">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 flex-wrap flex-sm-nowrap">
                            
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                                 style="width: 60px; height: 60px; background-color: rgba(255, 255, 255, 0.2) !important; border: 1px solid rgba(255,255,255,0.15);">
                                <i id="greetingIcon" class="bi bi-cloud-sun-fill" style="font-size: 2rem !important; color: #ffffff !important; display: inline-flex !important; align-items: center; justify-content: center;"></i>
                            </div>

                            <div>
                                <small class="fw-bold tracking-wide text-uppercase mb-1 d-inline-block" style="font-size: 0.75rem; color: #ffe066; letter-spacing: 1px;">
                                    Welcome Back
                                </small>
                                <h2 class="fw-extrabold mb-1 m-0 tracking-tight" style="font-weight: 800;">
                                    <span id="greetingText">Selamat ...</span>, <?= $this->session->userdata('nama') ?? 'Operator'; ?>! 👋
                                </h2>
                                
                                
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-5 col-lg-4 text-center text-md-end border-start-md border-white border-opacity-20">
                        <div class="pe-md-2 ps-md-4">
                            <h1 id="txtClock" class="fw-extrabold m-0 tracking-tight" style="font-weight: 800; font-size: 2.8rem; font-family: monospace; letter-spacing: -1px;">00:00:00</h1>
                            <p id="txtDate" class="m-0 text-white-50 small fw-bold mt-1 text-uppercase tracking-wide" style="font-size: 0.7rem; letter-spacing: 0.5px;">Minggu, 24 Mei 2026</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-xl-3">
            <div class="card card-glass border-0 p-3 shadow-lg h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 small fw-bold">Database</span>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Total Pelanggan</p>
                        <h2 class="stat-value"><?= number_format($jumlahPelanggan ?? 0, 0, ',', '.'); ?> <span class="fs-6 text-muted fw-normal">Orang</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-glass border-0 p-3 shadow-lg h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #34d399); box-shadow: 0 10px 20px rgba(16, 185, 129, 0.25);"><i class="bi bi-cash-stack"></i></div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5 small fw-bold">Omset Lunas</span>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Total Pemasukan</p>
                        <h2 class="stat-value" style="font-size: 1.8rem; padding-top: 8px;">Rp <?= number_format($totalPemasukan ?? 0, 0, ',', '.'); ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-glass border-0 p-3 shadow-lg h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #fbbf24); box-shadow: 0 10px 20px rgba(245, 158, 11, 0.25);"><i class="bi bi-hourglass-split"></i></div>
                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1.5 small fw-bold">Antrean</span>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Sedang Diproses</p>
                        <h2 class="stat-value"><?= $this->db->where(['status' => 'Proses', 'is_deleted' => 0])->count_all_results('transaksi'); ?> <span class="fs-6 text-muted fw-normal">Nota</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card card-glass border-0 p-3 shadow-lg h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #60a5fa); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.25);"><i class="bi bi-box-seam-fill"></i></div>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5 small fw-bold">Di Rak</span>
                    </div>
                    <div>
                        <p class="stat-label mb-1">Siap Diambil</p>
                        <h2 class="stat-value"><?= $this->db->where(['status' => 'Selesai', 'status_ambil' => 'Belum Diambil', 'is_deleted' => 0])->count_all_results('transaksi'); ?> <span class="fs-6 text-muted fw-normal">Nota</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card card-glass p-4 border-0 h-100 shadow-lg">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Grafik Cucian Selesai</h5>
                    <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-3 small fw-semibold">Kondisi Realtime</span>
                </div>
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="chartDashboard"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-glass p-4 border-0 h-100 shadow-lg">
                <div class="mb-4">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-pie-chart-fill me-2 text-warning"></i>Layanan Terlaris</h5>
                </div>
                <?php if(!empty($layanan_terlaris)): ?>
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="chartDonutLayanan"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted my-auto">
                        <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary"></i>
                        <small class="fw-semibold">Belum ada data transaksi paket</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-glass p-4 border-0 shadow-lg">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0 text-dark"><i class="bi bi-activity me-2 text-danger"></i>Antrean Cucian yang Sedang Berjalan</h5>
                   
                </div>
                <div class="table-responsive">
                    <table class="table dashboard-table align-middle m-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Paket Layanan</th>
                                <th>Berat Muatan</th>
                                <th>Status Pengerjaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                // Tarik 3 antrean pengerjaan teratas langsung dari view untuk ringkasan real-time
                                $antrean_kritis = $this->db->select('t.*, p.nama')
                                                           ->from('transaksi t')
                                                           ->join('pelanggan p', 'p.id = t.id_pelanggan')
                                                           ->where(['t.status' => 'Proses', 't.is_deleted' => 0])
                                                           ->order_by('t.id', 'DESC')
                                                           ->limit(3)
                                                           ->get()
                                                           ->result_array();
                                if(empty($antrean_kritis)):
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted fw-medium">Mantap! Semua antrean cucian hari ini telah selesai diproses.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no_dash = 1; foreach($antrean_kritis as $ak): ?>
                                <tr>
                                    <td class="text-muted font-monospace"><?= $no_dash++; ?></td>
                                    <td class="fw-bold text-dark"><?= $ak['nama']; ?></td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1"><?= $ak['layanan']; ?></span></td>
                                    <td class="fw-semibold"><?= $ak['berat']; ?> Kg</td>
                                    <td><span class="badge-process"><i class="bi bi-arrow-repeat spinning me-1"></i> Sedang Dicuci</span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
// ==========================================
// LOGIKA JAVASCRIPT CLOCK & GREETING ENGINE
// ==========================================
function updateClockAndGreeting() {
    const now = new Date();
    
    let hours = now.getHours();
    let minutes = now.getMinutes();
    let seconds = now.getSeconds();
    
    hours = hours < 10 ? '0' + hours : hours;
    minutes = minutes < 10 ? '0' + minutes : minutes;
    seconds = seconds < 10 ? '0' + seconds : seconds;
    
    document.getElementById('txtClock').innerHTML = `${hours}:${minutes}:${seconds}`;
    
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    document.getElementById('txtDate').innerHTML = `${days[now.getDay()]} , ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
    
    let greeting = "Selamat Malam";
    let iconClass = "bi-moon-stars-fill";
    const ch = now.getHours();
    
    if (ch >= 5 && ch < 11) {
        greeting = "Selamat Pagi";
        iconClass = "bi-cloud-sun-fill";
    } else if (ch >= 11 && ch < 15) {
        greeting = "Selamat Siang";
        iconClass = "bi-sun-fill";
    } else if (ch >= 15 && ch < 18) {
        greeting = "Selamat Sore";
        iconClass = "bi-brightness-high-fill";
    }
    
    document.getElementById('greetingText').innerHTML = greeting;
    
    const iconElement = document.getElementById('greetingIcon');
    if(iconElement) {
        iconElement.className = `bi ${iconClass}`;
        iconElement.style.setProperty('font-size', '2rem', 'important');
        iconElement.style.setProperty('color', '#ffffff', 'important');
        iconElement.style.setProperty('display', 'inline-flex', 'important');
    }
}

updateClockAndGreeting();
setInterval(updateClockAndGreeting, 1000);

// ==========================================
// CHART.JS 1. GRAFIK LINE CHART UTAMA
// ==========================================
const ctxLine = document.getElementById('chartDashboard').getContext('2d');
const gradientLine = ctxLine.createLinearGradient(0, 0, 0, 300);
gradientLine.addColorStop(0, 'rgba(43, 139, 139, 0.4)');
gradientLine.addColorStop(1, 'rgba(118, 199, 192, 0.00)');

new Chart(ctxLine, {
    type: 'line',
    data: {
        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Hari Ini'],
        datasets: [{
            label: 'Cucian Selesai',
            data: [5, 12, 8, <?= $this->db->where(['status' => 'Selesai', 'is_deleted' => 0])->count_all_results('transaksi'); ?>],
            fill: true,
            backgroundColor: gradientLine,
            borderColor: '#2b8b8b',
            borderWidth: 3,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#2b8b8b',
            pointBorderWidth: 3,
            pointRadius: 6,
            pointHoverRadius: 8,
            tension: 0.35
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
            legend: { display: false },
            tooltip: {
                padding: 12,
                font: { family: 'Plus Jakarta Sans', weight: '600' },
                cornerRadius: 8
            }
        },
        scales: {
            y: { 
                beginAtZero: true, 
                ticks: { stepSize: 1, color: '#64748b', font: { family: 'Plus Jakarta Sans', weight: '600' } }, 
                grid: { color: 'rgba(226, 232, 240, 0.6)', borderDash: [5, 5] } 
            },
            x: { 
                ticks: { color: '#64748b', font: { family: 'Plus Jakarta Sans', weight: '600' } },
                grid: { display: false } 
            }
        }
    }
});

// ==========================================
// CHART.JS 2. GRAFIK DONUT CHART LAYANAN
// ==========================================
<?php if(!empty($layanan_terlaris)): ?>
const ctxDonut = document.getElementById('chartDonutLayanan').getContext('2d');
new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
        labels: [
            <?php foreach($layanan_terlaris as $lt) { echo "'" . $lt['layanan'] . "',"; } ?>
        ],
        datasets: [{
            data: [
                <?php foreach($layanan_terlaris as $lt) { echo $lt['total'] . ","; } ?>
            ],
            backgroundColor: [
                '#2b8b8b', '#76c7c0', '#f59e0b', '#10b981', '#6366f1'
            ],
            borderWidth: 4,
            borderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#334155',
                    padding: 12,
                    font: { family: 'Plus Jakarta Sans', weight: '700', size: 11 }
                }
            },
            tooltip: {
                padding: 12,
                font: { family: 'Plus Jakarta Sans', weight: '600' },
                cornerRadius: 8
            }
        },
        cutout: '70%'
    }
});
<?php endif; ?>
</script>