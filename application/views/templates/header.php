<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <title><?= $judul ?? 'Maju Laundry - Dashboard'; ?></title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

    :root {
        --primary: #2b8b8b;
        --primary-dark: #1e6363;
        --secondary: #4eb6b6;
        --accent: #1abc9c;
        --text-dark: #334155;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      background: #f4f6f9;
      font-family: 'Plus Jakarta Sans', sans-serif;
      padding-top: 100px; 
    }

    .navbar {
      background: rgba(255, 255, 255, 0.95) !important;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      transition: all 0.3s ease;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
      padding: 15px 0;
    }

    .navbar-brand { 
      color: var(--primary) !important; 
      font-weight: 800;
      font-size: 1.25rem;
      letter-spacing: -0.5px;
    }
    
    .nav-link { 
      color: #475569 !important; 
      font-weight: 600;
      font-size: 0.95rem;
      transition: all 0.2s ease; 
      padding: 8px 16px !important;
      border-radius: 8px;
    }
    
    .nav-link:hover { 
      color: var(--primary) !important; 
      background: rgba(43, 139, 139, 0.05);
    }
    
    .nav-link.active { 
      color: var(--primary) !important; 
      background: rgba(43, 139, 139, 0.08);
      font-weight: 700; 
    }

    .nav-link-logout {
      color: #dc3545 !important;
      font-weight: 700;
    }
    .nav-link-logout:hover {
      background: rgba(220, 53, 69, 0.08) !important;
      color: #b02a37 !important;
    }

    .navbar-toggler {
      border: none !important;
      padding: 5px;
    }
    .navbar-toggler:focus {
      box-shadow: none !important;
    }
    .toggler-icon-custom {
      font-size: 1.8rem;
      color: var(--primary);
      transition: 0.3s;
    }

    @media (max-width: 991.98px) {
      .navbar-collapse {
        display: none !important;
        background: #ffffff;
        border-radius: 20px;
        padding: 15px;
        margin-top: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #f1f5f9;
      }

      .navbar-collapse.open {
        display: block !important;
        animation: slideDownMenu 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
      }

      @keyframes slideDownMenu {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .nav-item { margin-bottom: 5px; }
      .nav-item:last-child { margin-bottom: 0; }
      .nav-link { padding: 12px 16px !important; display: flex; align-items: center; gap: 10px; }
      .nav-link:hover { padding-left: 20px !important; }

      .user-profile-section {
        flex-direction: column;
        align-items: flex-start !important;
        background: #f8fafc;
        padding: 14px;
        border-radius: 12px;
        margin: 10px 0 !important;
        width: 100%;
        gap: 8px;
      }
      
      .btn-logout-mobile {
        width: 100%;
        justify-content: center;
        background: rgba(220, 53, 69, 0.05);
        padding: 12px !important;
      }
    }
  </style>

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
</head>

<?php 
  $CI =& get_instance();
  $profil_sistem = $CI->db->get_where('tbl_profil_toko', ['id' => 1])->row_array();
?>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center gap-2" href="#">
      <img src="<?= base_url('assets/Images/logo.jpg'); ?>" style="height:35px; width:35px; border-radius:8px; object-fit:cover;">
      <span><?= $profil_sistem['nama_laundry']; ?></span>
    </a>

    <button class="navbar-toggler" type="button" id="btnHamburgerOpen">
      <i class="bi bi-list toggler-icon-custom"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      
      <div class="d-flex d-lg-none justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <span class="fw-bold text-secondary small">MENU NAVIGASI</span>
        
        <button class="btn btn-light text-danger rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" 
                type="button" 
                id="btnHamburgerClose"
                style="width: 36px; height: 36px;">
          <i class="bi bi-x-lg fw-bold"></i>
        </button>
      </div>

      <ul class="navbar-nav ms-auto align-items-lg-center">
        
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('dashboard'); ?>"><i class="bi bi-speedometer2 d-lg-none"></i> Dashboard</a>
        </li>

        <?php if ($this->session->userdata('role') === 'Superadmin'): ?>
          <li class="nav-item">
              <a class="nav-link" href="<?= base_url('transaksi/laporan'); ?>">
                  <i class="bi bi-graph-up-arrow"></i> Laporan (Owner)
              </a>
          </li>
          <li class="nav-item">
              <a class="nav-link" href="<?= base_url('transaksi/log_aktivitas'); ?>">
                  <i class="bi bi-shield-lock"></i> Log Aktivitas
              </a>
          </li>
          <li class="nav-item">
              <a class="nav-link" href="<?= base_url('transaksi/profil_toko'); ?>">
                  <i class="bi bi-sliders2-vertical"></i> Profil Toko
              </a>
          </li>
        <?php endif; ?>
          
          <?php if ($this->session->userdata('role') == 'kasir' || $this->session->userdata('role') == 'admin') : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= site_url('pelanggan'); ?>"><i class="bi bi-people d-lg-none"></i> Pelanggan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= site_url('transaksi'); ?>"><i class="bi bi-receipt d-lg-none"></i> Transaksi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= site_url('riwayat'); ?>"><i class="bi bi-clock-history d-lg-none"></i> Riwayat</a>
          </li>
        <?php endif; ?>


        <?php if ($this->session->userdata('role') == 'admin') : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= site_url('layanan'); ?>"><i class="bi bi-tags d-lg-none"></i> Layanan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('transaksi/laporan'); ?>"><i class="bi bi-bar-chart-line d-lg-none"></i> Laporan Keuangan</a>
          </li>
        <?php endif; ?>

        <?php if ($this->session->userdata('role') == 'admin' || $this->session->userdata('role') === 'Superadmin') : ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('index.php/admin/user'); ?>"><i class="bi bi-person-workspace d-lg-none"></i> Kelola Akun</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= site_url('pengaturan'); ?>"><i class="bi bi-sliders d-lg-none"></i> Pengaturan Pembayaran</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/utility'); ?>"><i class="bi bi-database-fill-gear d-lg-none"></i> Backup Database</a>
          </li>
        <?php endif; ?>

        <li class="nav-item d-flex align-items-center mx-lg-3 user-profile-section">
          <span class="text-dark fw-bold me-1" style="font-size: 0.9rem;">
            <i class="bi bi-person-circle text-secondary me-1 fs-5 align-middle"></i> 
            <?= $this->session->userdata('nama') ?? 'User Kasir'; ?>
          </span>
          
          <?php if ($this->session->userdata('role') === 'Superadmin') : ?>
            <span class="badge rounded-pill fw-bold px-2.5 py-1" style="background-color: #1abc9c; color: #ffffff; font-size: 0.7rem; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(26, 188, 156, 0.25);">
                SUPERADMIN
            </span>
          <?php elseif ($this->session->userdata('role') == 'admin') : ?>
            <span class="badge rounded-pill fw-bold px-2.5 py-1" style="background-color: #ef4444; color: #ffffff; font-size: 0.7rem; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);">
                ADMIN
            </span>
          <?php else : ?>
            <span class="badge rounded-pill fw-bold px-2.5 py-1" style="background-color: #2b8b8b; color: #ffffff; font-size: 0.7rem; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(43, 139, 139, 0.25);">
              <i class="bi bi-person-workspace me-1"></i> KASIR
            </span>
          <?php endif; ?>
        </li>

        <li class="nav-item">
          <a class="nav-link nav-link-logout btn-logout-mobile" href="<?= site_url('admin/login/logout'); ?>">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </a>
        </li>

      </ul>
    </div>

  </div>
</nav>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#btnHamburgerOpen').on('click', function(e) {
        e.preventDefault();
        $('#navbarNav').addClass('open');
    });

    $('#btnHamburgerClose').on('click', function(e) {
        e.preventDefault();
        $('#navbarNav').removeClass('open');
    });
});
</script>