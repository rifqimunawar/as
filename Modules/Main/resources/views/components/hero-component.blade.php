<div>
  <div>
    <!-- Full Width Carousel -->
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      <!-- Carousel Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
      </div>

      <!-- Carousel Slides -->
      <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active slide-1">
          <img src="https://cdn.globalcontentcloud.com/promotions/promotion_banner_398_.webp"
            class="d-block h-100 w-auto img-fluid mt-4" alt="Banner 1">
          <div class="carousel-overlay">
            <div class="carousel-content">
              <h1 class="carousel-title">Selamat Datang!</h1>
              <p class="carousel-subtitle">Gabung sekarang dan nikmati fitur terbaik kami.</p>
              <button class="carousel-btn">Mulai</button>
              <button class="carousel-btn carousel-btn-secondary">Pelajari Lebih Lanjut</button>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item slide-2">
          <img src="https://cdn.globalcontentcloud.com/promotions/promotion_banner_402_.webp"
            class="d-block h-100 w-auto img-fluid mt-4" alt="Banner 2">
          <div class="carousel-overlay">
            <div class="carousel-content">
              <h1 class="carousel-title">Depo 10K untun 1.000K</h1>
              <p class="carousel-subtitle">Deposit kecil, energi besar untuk naik level lebih cepat.</p>
              <button class="carousel-btn">Lihat Promo</button>
              <button class="carousel-btn carousel-btn-secondary">Info Lengkap</button>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item slide-3">
          <img src="https://cdn.globalcontentcloud.com/content/3491_6357ad6fceb999.00058179.jpg"
            class="d-block h-100 w-auto img-fluid mt-4" alt="Banner 3">
          <div class="carousel-overlay">
            <div class="carousel-content">
              <h1 class="carousel-title">Transaksi Mudah</h1>
              <p class="carousel-subtitle">Pembayaran cepat dan aman hanya di sini.</p>
              <button class="carousel-btn">Daftar Sekarang</button>
              <button class="carousel-btn carousel-btn-secondary">Detail</button>
            </div>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item slide-4">
          <img src="https://cdn.globalcontentcloud.com/content/3506_671ce46f2f4585.74701820.png"
            class="d-block h-100 w-auto img-fluid mt-4" alt="Banner 4">
          <div class="carousel-overlay">
            <div class="carousel-content">
              <h1 class="carousel-title">Main Lebih Lama, Untung Lebih Besar</h1>
              <p class="carousel-subtitle">Semakin lama anda bermain, untung semakin besar.</p>
              <button class="carousel-btn">Hubungi Kami</button>
              <button class="carousel-btn carousel-btn-secondary">Support</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Carousel Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>


</div>

<style>
  :root {
    --primary-gold: #FFD700;
    --primary-purple: #8A2BE2;
    --dark-bg: #1a1a2e;
    --darker-bg: #16213e;
    --accent-red: #ff6b6b;
    --accent-green: #4ecdc4;
  }

  body {
    background: linear-gradient(135deg, var(--dark-bg) 0%, var(--darker-bg) 100%);
    color: white;
    font-family: 'Arial', sans-serif;
  }

  /* Full Width Carousel */
  .carousel {
    width: 100%;
  }

  .carousel-item {
    height: 90vh;
    min-height: 400px;
    position: relative;
  }

  /* Slide Backgrounds */
  .slide-1 {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--accent-red) 100%);
  }

  .slide-2 {
    background: linear-gradient(135deg, var(--accent-red) 0%, var(--primary-gold) 100%);
  }

  .slide-3 {
    background: linear-gradient(135deg, var(--accent-green) 0%, var(--primary-purple) 100%);
  }

  .slide-4 {
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--accent-green) 100%);
  }

  /* Slide Content Overlay */
  .carousel-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .carousel-content {
    text-align: center;
    padding: 2rem;
    max-width: 800px;
  }

  .carousel-title {
    font-size: 3.5rem;
    font-weight: bold;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    animation: fadeInUp 1s ease-out;
  }

  .carousel-subtitle {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
    animation: fadeInUp 1s ease-out 0.2s both;
  }

  .carousel-btn {
    background: linear-gradient(45deg, var(--primary-gold), #ffed4e);
    color: var(--dark-bg);
    font-weight: bold;
    font-size: 1.1rem;
    padding: 12px 30px;
    border: none;
    border-radius: 50px;
    margin: 0 10px;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    animation: fadeInUp 1s ease-out 0.4s both;
  }

  .carousel-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.5);
    color: var(--dark-bg);
  }

  .carousel-btn-secondary {
    background: transparent;
    color: white;
    border: 2px solid white;
  }

  .carousel-btn-secondary:hover {
    background: white;
    color: var(--dark-bg);
    transform: translateY(-2px);
  }

  /* Custom Carousel Controls */
  .carousel-control-prev,
  .carousel-control-next {
    width: 5%;
    opacity: 0.8;
  }

  .carousel-control-prev:hover,
  .carousel-control-next:hover {
    opacity: 1;
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    width: 2rem;
    height: 2rem;
    background-color: rgba(255, 215, 0, 0.8);
    border-radius: 50%;
    backdrop-filter: blur(10px);
  }

  /* Custom Indicators */
  .carousel-indicators [data-bs-target] {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    border: 2px solid var(--primary-gold);
    margin: 0 5px;
  }

  .carousel-indicators [data-bs-target].active {
    background-color: var(--primary-gold);
    transform: scale(1.2);
  }

  /* Slide Icon Decorations */
  .slide-icon {
    position: absolute;
    font-size: 8rem;
    opacity: 0.1;
    pointer-events: none;
  }

  .slide-icon-1 {
    top: 20%;
    right: 10%;
    animation: float 6s ease-in-out infinite;
  }

  .slide-icon-2 {
    bottom: 20%;
    left: 10%;
    animation: float 6s ease-in-out infinite 2s;
  }

  .slide-icon-3 {
    top: 30%;
    left: 15%;
    animation: float 6s ease-in-out infinite 1s;
  }

  .slide-icon-4 {
    bottom: 30%;
    right: 15%;
    animation: float 6s ease-in-out infinite 3s;
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0px) rotate(0deg);
    }

    25% {
      transform: translateY(-20px) rotate(5deg);
    }

    75% {
      transform: translateY(20px) rotate(-5deg);
    }
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(30px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .carousel-item {
      height: 60vh;
      min-height: 350px;
    }

    .carousel-title {
      font-size: 2.5rem;
    }

    .carousel-subtitle {
      font-size: 1.1rem;
    }

    .carousel-btn {
      font-size: 1rem;
      padding: 10px 25px;
      margin: 5px;
    }

    .slide-icon {
      font-size: 4rem;
    }
  }

  @media (max-width: 576px) {
    .carousel-title {
      font-size: 2rem;
    }

    .carousel-subtitle {
      font-size: 1rem;
    }
  }
</style>

<!-- Bootstrap JavaScript -->
<script>
  // Initialize carousel with custom options
  const carousel = new bootstrap.Carousel('#heroCarousel', {
    interval: 5000,
    wrap: true,
    pause: 'hover'
  });

  // Add smooth transition effects
  document.addEventListener('DOMContentLoaded', function() {
    const carouselElement = document.querySelector('#heroCarousel');

    carouselElement.addEventListener('slide.bs.carousel', function(event) {
      const activeSlide = event.relatedTarget;
      const content = activeSlide.querySelector('.carousel-content');

      // Reset animation
      content.style.animation = 'none';
      content.offsetHeight; // Trigger reflow

      // Restart animation
      setTimeout(() => {
        content.querySelectorAll('.carousel-title, .carousel-subtitle, .carousel-btn').forEach((el,
          index) => {
          el.style.animation = `fadeInUp 1s ease-out ${index * 0.2}s both`;
        });
      }, 100);
    });
  });

  // Button click handlers
  document.querySelectorAll('.carousel-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      // Add ripple effect
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;

      ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    left: ${x}px;
                    top: ${y}px;
                    background: rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    pointer-events: none;
                `;

      this.appendChild(ripple);

      setTimeout(() => ripple.remove(), 600);
    });
  });

  // Add ripple animation CSS
  const style = document.createElement('style');
  style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
            .carousel-btn, .carousel-btn-secondary {
                position: relative;
                overflow: hidden;
            }
        `;
  document.head.appendChild(style);

  // Pause carousel on button hover
  document.querySelectorAll('.carousel-btn, .carousel-btn-secondary').forEach(btn => {
    btn.addEventListener('mouseenter', () => carousel.pause());
    btn.addEventListener('mouseleave', () => carousel.cycle());
  });

  // Auto-play control
  let isPlaying = true;

  // Add play/pause functionality (optional)
  document.addEventListener('keydown', function(e) {
    if (e.code === 'Space') {
      e.preventDefault();
      if (isPlaying) {
        carousel.pause();
        isPlaying = false;
      } else {
        carousel.cycle();
        isPlaying = true;
      }
    }
  });

  // Touch/swipe support for mobile
  let startX = 0;
  let endX = 0;

  carouselElement.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
  });

  carouselElement.addEventListener('touchend', function(e) {
    endX = e.changedTouches[0].clientX;
    handleSwipe();
  });

  function handleSwipe() {
    const threshold = 50;
    const diff = startX - endX;

    if (Math.abs(diff) > threshold) {
      if (diff > 0) {
        carousel.next();
      } else {
        carousel.prev();
      }
    }
  }
</script>
