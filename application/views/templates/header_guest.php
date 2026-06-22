<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<title><?php echo $judul; ?></title>


<style>
body {
  background: #f4f6f9;
  padding-top: 80px;
}

/* Navbar */
.navbar {
  background: #ffffff !important;
  transition: all 0.3s ease;
  box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}

/* Saat scroll */
.navbar.scrolled {
  background: #ffffff !important;
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

/* Brand */
.navbar-brand {
  color: #3da2a2 !important;
  font-weight: bold;
}

/* Link */
.nav-link {
  color: #333 !important;
  transition: all 0.3s ease;
  display: inline-block;
  position: relative;
}

/* Hover */
.nav-link:hover {
  color: #3da2a2 !important;
  transform: translateY(3px);
}

/* Active (menu aktif) */
.nav-link.active {
  color: #3da2a2 !important;
  font-weight: bold;
  transform: translateY(5px);
}

/* Garis bawah animasi */
.nav-link::after {
  content: "";
  position: absolute;
  width: 0%;
  height: 2px;
  bottom: -5px;
  left: 0;
  background-color: #3da2a2;
  transition: 0.3s;
}

.nav-link:hover::after,
.nav-link.active::after {
  width: 100%;
}

/* Logout */
.nav-link.text-danger {
  color: #dc3545 !important;
}

.nav-link.text-danger:hover {
  color: #a71d2a !important;
}
</style>



</head>

<body>



<script>
window.addEventListener("scroll", function () {
  let navbar = document.querySelector(".navbar");

  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});
</script>


<!-- Content -->
<div class="content">
  <!-- Isi halaman -->
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
