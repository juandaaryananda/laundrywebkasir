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

/* Header & Title */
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
    padding: 10px 24px;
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

/* Avatar Circle */
.avatar-circle-sm {
    width: 36px;
    height: 36px;
    background: var(--accent-soft);
    color: var(--primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1rem;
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

.fade-in { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="container py-5 fade-in">

    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <div>
            <h3 class="header-title m-0 tracking-tight">
                <i class="bi bi-people-fill me-2 text-accent"></i> Data Pelanggan
            </h3>
            <p class="text-white-50 mb-0">Kelola database informasi pelanggan Maju Laundry</p>
        </div>
        <button class="btn btn-light fw-bold rounded-pill px-4 py-2 shadow-sm text-primary transition-all" data-bs-toggle="modal" data-bs-target="#exampleModal" style="transition: 0.3s;">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah Pelanggan
        </button>
    </div>

    <div class="card card-glass shadow-xl border-0">
        <div class="card-body p-4">

            <div class="row mb-4">
                <div class="col-md-5">
                    <form method="post" onsubmit="return false;">
                        <div class="input-group">
                            <input type="text" id="inputCariPelanggan" class="form-control search-input" placeholder="Ketik nama atau nomor untuk menyaring..." name="keyword" autocomplete="off">
                            <button class="btn btn-primary-grad btn-search-radius" type="button" disabled>
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table modern-table table-borderless align-middle m-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-start">Nama Lengkap</th>
                            <th>No. WhatsApp</th>
                            <th>Alamat Lengkap</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelPelangganBody">
                        <?php $no = 1; if(!empty($pelanggan)) : foreach ($pelanggan as $plg): ?>
                        <tr class="baris-pelanggan">
                            <td class="text-center fw-semibold text-muted small nomor-urut"><?= $no++; ?></td>
                            <td class="fw-bold text-dark nama-pelanggan">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle-sm"><?= strtoupper(substr(trim($plg['nama']), 0, 1)); ?></div>
                                    <?= $plg['nama']; ?>
                                </div>
                            </td>
                            <td class="hp-pelanggan">
                                <a href="https://wa.me/<?= $plg['nohp']; ?>" target="_blank" class="text-decoration-none fw-semibold text-success d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-whatsapp"></i> <?= $plg['nohp']; ?>
                                </a>
                            </td>
                            <td class="text-secondary fw-medium small" style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;"><?= $plg['alamat']; ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="https://wa.me/<?= $plg['nohp']; ?>?text=Halo%20Kak%20*<?= urlencode($plg['nama']); ?>*,%20terima%20kasih%20banyak%20ya%20sudah%20mempercayakan%20pakaiannya%20di%20*Maju%20Laundry*%20🙏%20Ditunggu%20kedatangan%20orderan%20selanjutnya%20ya%20Kak!%20✨" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-success rounded-pill px-3.5" 
                                       title="Kirim Pesan Sapaan">
                                        <i class="bi bi-chat-heart-fill"></i> Sapa
                                    </a>

                                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editModal<?= $plg['id']; ?>">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </button>
                                    <a href="<?= base_url('pelanggan/hapus/'.$plg['id']); ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus data pelanggan ini?');">
                                        <i class="bi bi-trash-fill me-1"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr id="barisKosong">
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/teal/searching.svg" style="width: 140px;" class="mb-4 opacity-75">
                                <h5 class="fw-bold text-dark mb-1">Data Tidak Ditemukan</h5>
                                <p class="text-muted small mb-0">Belum ada data pelanggan yang terdaftar di sistem database.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                        
                        <tr id="rowPencarianKosong" style="display: none;">
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/teal/searching.svg" style="width: 140px;" class="mb-4 opacity-75">
                                <h5 class="fw-bold text-dark mb-1">Hasil Pencarian Kosong</h5>
                                <p class="text-muted small mb-0">Nama atau nomor yang Anda ketik tidak cocok dengan data mana pun.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="<?= base_url('pelanggan'); ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Tambah Pelanggan Baru</h5>
          <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-dark">
          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Lengkap Pelanggan</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pelanggan..." required autocomplete="off">
          </div>
          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">No. WhatsApp</label>
            <input type="text" name="nohp" class="form-control input-whatsapp" placeholder="Contoh: 08123456789" required autocomplete="off">
            <small class="text-muted mt-1 d-block" style="font-size: 0.72rem;"><i class="bi bi-info-circle-fill"></i> Otomatis dikonversi ke kode negara (628...)</small>
          </div>
          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Alamat Rumah</label>
            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap pelanggan..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-grad px-4">Simpan Pelanggan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if(!empty($pelanggan)) : foreach ($pelanggan as $plg): ?>
<div class="modal fade" id="editModal<?= $plg['id']; ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content"> 
      <form action="<?= base_url('pelanggan/ubah'); ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Pelanggan</h5>
          <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body text-dark"> 
          <input type="hidden" name="id" value="<?= $plg['id']; ?>">

          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Nama Lengkap Pelanggan</label>
            <input type="text" name="nama" class="form-control" value="<?= $plg['nama']; ?>" required autocomplete="off">
          </div>

          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">No. WhatsApp</label>
            <input type="text" name="nohp" class="form-control input-whatsapp" value="<?= $plg['nohp']; ?>" required autocomplete="off">
          </div>

          <div class="mb-3">
            <label class="fw-bold mb-2 text-secondary small text-uppercase tracking-wide">Alamat Rumah</label>
            <textarea name="alamat" class="form-control" rows="3"><?= $plg['alamat']; ?></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary-grad px-4">Update Pelanggan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. JAVASCRIPT LIVE FILTER PENYARING TABEL DATA
    const inputCari = document.getElementById('inputCariPelanggan');
    const semuaBaris = document.querySelectorAll('.baris-pelanggan');
    const rowPencarianKosong = document.getElementById('rowPencarianKosong');

    if (inputCari) {
        inputCari.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            let adaDataCocok = false;
            let counterUrut = 1;

            semuaBaris.forEach(row => {
                const nama = row.querySelector('.nama-pelanggan').innerText.toLowerCase();
                const hp = row.querySelector('.hp-pelanggan').innerText.toLowerCase();

                if (nama.includes(keyword) || hp.includes(keyword)) {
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
        });
    }

    // BARU: AUTOMATION ENGINE SANITASI NO WHATSAPP REALTIME (ANTI-BROKEN LINK API)
    document.querySelectorAll('.input-whatsapp').forEach(input => {
        input.addEventListener('blur', function() {
            let value = this.value.trim();
            
            // Hilangkan spasi, tanda minus, atau tanda kurung jika kasir tidak sengaja mengetiknya
            value = value.replace(/[\s\-()]/g, "");
            
            if (value.startsWith('+')) {
                value = value.substring(1); // Potong karakter '+' di depan
            }
            
            if (value.startsWith('0')) {
                value = '62' + value.substring(1); // Ubah '08...' menjadi '628...'
            }
            
            this.value = value;
        });
        
        // Proteksi input: Hanya izinkan admin mengetik angka dan simbol plus
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });
    });
});
</script>