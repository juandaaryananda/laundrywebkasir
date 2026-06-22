<!-- HERO -->
<div class="hero-section">
  <img src="<?= base_url('assets/Images/laundry1.jpg'); ?>" class="hero-img">

  <div class="hero-overlay text-center text-white px-3">
    <h1 class="fw-bold display-3 mb-3 animate-fade">
      Malasmu, Sumber Rezeki Ku
    </h1>

    <p class="lead mb-4 animate-fade delay-1">
      Solusi laundry modern, cepat & terpercaya
    </p>

    <a href="#layanan" class="btn btn-glow animate-fade delay-2">
      Lihat Layanan
    </a>
  </div>
</div>


<!-- LAYANAN -->
<section id="layanan" class="py-5 layanan-section">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold">Layanan Kami</h2>
      <p class="text-muted">Pilihan layanan terbaik untuk kebutuhanmu</p>
    </div>

    <div class="row g-4 text-center">

      <div class="col-md-3">
        <div class="card layanan-card p-4">
          <i class="bi bi-droplet-fill icon-about"></i>
          <h5>Cuci Kering</h5>
          <p>Mulai Rp5.000/kg</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card layanan-card p-4">
          <i class="bi bi-brush icon-about"></i>
          <h5>Cuci Setrika</h5>
          <p>Mulai Rp7.000/kg</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card layanan-card p-4">
          <i class="bi bi-lightning-fill icon-about"></i>
          <h5>Express</h5>
          <p>3-6 Jam</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card layanan-card p-4">
          <i class="bi bi-truck icon-about"></i>
          <h5>Antar Jemput</h5>
          <p>Gratis Area Tertentu</p>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- CTA -->
<section class="cta-section text-center py-5">
  <div class="container">

    <h2 class="fw-bold mb-3">Butuh Laundry Sekarang?</h2>
    <p class="mb-4">Klik tombol di bawah untuk langsung order</p>

    <a href="https://wa.me/6281345349901?text=Halo%20Admin,%20saya%20ingin%20order%20laundry"
       target="_blank"
       class="btn btn-glow-lg">
       <i class="bi bi-whatsapp me-2"></i> Order via WhatsApp
    </a>

  </div>
</section>


<style>

/* HERO MODERN */
.hero-section {
  position: relative;
  height: 100vh;
  overflow: hidden;
}

.hero-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(50%);
}

/* overlay gradient */
.hero-section::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(61,166,166,0.7), rgba(0,0,0,0.6));
}

.hero-overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2;
}


/* BUTTON MODERN */
.btn-glow {
  background: linear-gradient(135deg, #3da2a2, #1f6d6d);
  color: white;
  border: none;
  padding: 12px 28px;
  border-radius: 50px;
  font-weight: 600;
  transition: 0.3s;
}

.btn-glow:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(61,166,166,0.6);
}

.btn-glow-lg {
  background: linear-gradient(135deg, #25D366, #128C7E);
  color: white;
  border-radius: 50px;
  padding: 14px 30px;
  font-weight: 600;
  transition: 0.3s;
}

.btn-glow-lg:hover {
  transform: scale(1.08);
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}


/* LAYANAN SECTION */
.layanan-section {
  background: #f8fafc;
}

/* CARD MODERN */
.layanan-card {
  border: none;
  border-radius: 20px;
  background: white;
  transition: 0.3s;
}

.layanan-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

/* ICON */
.icon-about {
  font-size: 40px;
  margin-bottom: 10px;
  color: #3da2a2;
  transition: 0.3s;
}

.layanan-card:hover .icon-about {
  transform: scale(1.2);
}


/* CTA */
.cta-section {
  background: linear-gradient(135deg, #3da2a2, #1f6d6d);
  color: white;
}


/* ANIMATION */
.animate-fade {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeIn 1s forwards;
}

.animate-fade.delay-1 { animation-delay: 0.3s; }
.animate-fade.delay-2 { animation-delay: 0.6s; }

@keyframes fadeIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

</style>
