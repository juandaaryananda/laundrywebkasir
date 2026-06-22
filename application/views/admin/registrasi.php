<div class="register-box d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg" style="width: 400px; border-radius: 20px;">
    <div class="card-body register-card-body p-4">

      <!-- Header -->
      <div class="text-center mb-4">
        <h3 style="font-weight:700; color:#2b8b8b;">Registrasi Akun</h3>
        <p class="text-muted">Silahkan buat akun baru</p>
      </div>

      <!-- Form -->
      <form action="<?= base_url('admin/registrasi') ?>" method="post">

        <!-- NAMA -->
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nama Lengkap" id="nama_lengkap" name="nama_lengkap" required>
          <span class="input-group-text bg-gradient" style="background: linear-gradient(135deg,#76c7c0,#4eb6b6); color:white;">
            <i class="fas fa-user"></i>
          </span>
        </div>
        <?= form_error('nama_lengkap','<small class="text-danger">','</small>'); ?>

        <!-- EMAIL -->
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" id="email" name="email" required>
          <span class="input-group-text bg-gradient" style="background: linear-gradient(135deg,#76c7c0,#4eb6b6); color:white;">
            <i class="fas fa-envelope"></i>
          </span>
        </div>
        <?= form_error('email','<small class="text-danger">','</small>'); ?>

        <!-- PASSWORD -->
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" id="password" name="password" required>
          <span class="input-group-text bg-gradient" style="background: linear-gradient(135deg,#76c7c0,#4eb6b6); color:white;">
            <i class="fas fa-lock"></i>
          </span>
        </div>
        <?= form_error('password','<small class="text-danger">','</small>'); ?>

        <!-- ULANGI PASSWORD -->
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Ulangi Password" id="repassword" name="repassword" required>
          <span class="input-group-text bg-gradient" style="background: linear-gradient(135deg,#76c7c0,#4eb6b6); color:white;">
            <i class="fas fa-lock"></i>
          </span>
        </div>
        <?= form_error('repassword','<small class="text-danger">','</small>'); ?>

        <!-- BUTTON -->
        <div class="text-center mt-4">
          <button type="submit" class="btn btn-gradient w-50" style="border-radius:25px; font-weight:600;">
            <i class="fas fa-user-plus"></i> Register
          </button>
        </div>

      </form>

      <hr>

      <p class="text-center">
        Sudah punya akun? <br>
        <a href="<?= base_url('admin/login') ?>" style="color:#4eb6b6; font-weight:600;">Login Disini</a>
      </p>

    </div>
  </div>
</div>

<style>
body {
  font-family: 'Segoe UI', Tahoma, sans-serif;
  background: linear-gradient(135deg, rgba(118,199,192,0.3), rgba(61,166,166,0.3)), url('<?= base_url("assets/Images/laundry1.jpg"); ?>') no-repeat center center fixed;
  background-size: cover;
  margin: 0;
}

.register-box {
  padding: 20px;
}

.input-group .form-control {
  border-radius: 25px;
  border: 1px solid #ccc;
  padding: 10px 15px;
}

.input-group-text {
  border-radius: 25px;
}



.btn-gradient {
  background: linear-gradient(135deg, #76c7c0, #4eb6b6);
  color: white;
  border: none;
  transition: 0.3s;
}

.btn-gradient:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}
</style>
