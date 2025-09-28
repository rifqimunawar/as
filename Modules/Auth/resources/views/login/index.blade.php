<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login </title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #0f0f23 0%, #161642 50%, #1a1a3e 100%);
      min-height: 100vh;
      font-family: 'Arial', sans-serif;
      position: relative;
      overflow-x: hidden;
    }

    /* Animated Background Elements */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 69, 0, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(138, 43, 226, 0.1) 0%, transparent 50%);
      animation: backgroundPulse 8s ease-in-out infinite;
      z-index: -1;
    }

    @keyframes backgroundPulse {

      0%,
      100% {
        opacity: 0.5;
      }

      50% {
        opacity: 0.8;
      }
    }

    /* Floating particles */
    .particle {
      position: fixed;
      border-radius: 50%;
      pointer-events: none;
      z-index: 1;
    }

    .particle:nth-child(1) {
      width: 4px;
      height: 4px;
      background: rgba(255, 215, 0, 0.6);
      top: 20%;
      left: 10%;
      animation: float1 6s ease-in-out infinite;
    }

    .particle:nth-child(2) {
      width: 6px;
      height: 6px;
      background: rgba(255, 69, 0, 0.5);
      top: 60%;
      right: 15%;
      animation: float2 8s ease-in-out infinite;
    }

    .particle:nth-child(3) {
      width: 3px;
      height: 3px;
      background: rgba(138, 43, 226, 0.7);
      top: 80%;
      left: 20%;
      animation: float3 7s ease-in-out infinite;
    }

    @keyframes float1 {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      33% {
        transform: translateY(-20px) translateX(10px);
      }

      66% {
        transform: translateY(10px) translateX(-5px);
      }
    }

    @keyframes float2 {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      50% {
        transform: translateY(-30px) translateX(-15px);
      }
    }

    @keyframes float3 {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      25% {
        transform: translateY(-15px) translateX(8px);
      }

      75% {
        transform: translateY(5px) translateX(-10px);
      }
    }

    .games-section {
      padding: 4rem 0;
      position: relative;
      z-index: 2;
    }

    .container {
      max-width: 500px;
    }

    .card {
      background: rgba(22, 22, 66, 0.95);
      border: 1px solid rgba(255, 215, 0, 0.3);
      border-radius: 20px;
      box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.4),
        0 0 50px rgba(255, 215, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      overflow: hidden;
      position: relative;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg,
          transparent,
          rgba(255, 215, 0, 0.8),
          rgba(255, 69, 0, 0.8),
          rgba(138, 43, 226, 0.8),
          transparent);
      animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
      0% {
        transform: translateX(-100%);
      }

      100% {
        transform: translateX(100%);
      }
    }

    .card-header {
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.2), rgba(255, 69, 0, 0.2));
      border-bottom: 1px solid rgba(255, 215, 0, 0.3);
      padding: 1.5rem;
      text-align: center;
    }

    .card-header h3 {
      color: #FFD700;
      font-size: 2rem;
      font-weight: bold;
      text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
      margin: 0;
    }

    .card-body {
      background: rgba(22, 22, 66, 0.9);
      padding: 2rem;
    }

    .form-label {
      color: #FFD700;
      font-weight: 600;
      margin-bottom: 0.5rem;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
    }

    .form-control {
      background: rgba(255, 255, 255, 0.1);
      border: 2px solid rgba(255, 215, 0, 0.3);
      border-radius: 10px;
      color: white;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.15);
      border-color: #FFD700;
      box-shadow:
        0 0 0 0.2rem rgba(255, 215, 0, 0.25),
        0 0 20px rgba(255, 215, 0, 0.3);
      color: white;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }

    .btn-primary {
      background: linear-gradient(135deg, #FFD700, #FF4500);
      border: none;
      border-radius: 10px;
      padding: 1rem;
      font-size: 1.1rem;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #FF4500, #8A2BE2);
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(255, 69, 0, 0.4);
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .text-danger {
      color: #FF6B6B !important;
    }

    .invalid-feedback {
      color: #FF6B6B;
      font-size: 0.875rem;
    }

    .form-control.is-invalid {
      border-color: #FF6B6B;
    }

    /* Additional decorative elements */
    .login-icon {
      position: absolute;
      top: -10px;
      right: 20px;
      color: rgba(255, 215, 0, 0.2);
      font-size: 3rem;
      z-index: 1;
    }

    .form-group {
      position: relative;
      margin-bottom: 1.5rem;
    }

    /* Responsive design */
    @media (max-width: 768px) {
      .games-section {
        padding: 2rem 0;
      }

      .card-body {
        padding: 1.5rem;
      }

      .container {
        margin: 0 1rem;
      }
    }

    /* Input icons */
    .input-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 215, 0, 0.6);
      z-index: 10;
    }
  </style>
</head>

<body>
  <!-- Floating particles -->
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>

  <section id="games" class="games-section mt-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <i class="fas fa-dice login-icon"></i>
              <h3 class="mb-0">
                <i class="fas fa-crown me-2"></i>
                LOGIN
                <i class="fas fa-crown ms-2"></i>
              </h3>
            </div>
            <div class="card-body">
              <form action="{{ route('authenticate') }}" method="POST" class="row" id="loginForm">
                @csrf
                <!-- Username -->
                <div class="form-group mb-3 col-md-12">
                  <label for="username" class="form-label">
                    <i class="fas fa-user me-2"></i>
                    Username <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="username" name="username"
                      placeholder="Masukkan username Anda" minlength="5" required value="{{ old('username') }}">
                    <i class="fas fa-user-circle input-icon"></i>
                  </div>
                  <div class="invalid-feedback">Username harus minimal 5 karakter</div>
                </div>

                <!-- Password -->
                <div class="form-group mb-4 col-md-12">
                  <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>
                    Password <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password"
                      placeholder="Masukkan password Anda" required value="{{ old('password') }}">
                    <i class="fas fa-key input-icon"></i>
                  </div>
                  <div class="invalid-feedback">Password wajib diisi</div>
                </div>

                <!-- Remember Me -->
                <div class="col-12 mb-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label text-light" for="remember">
                      Ingat saya
                    </label>
                  </div>
                </div>

                <!-- Login Button -->
                <div class="col-12 d-grid mb-3">
                  <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    MASUK SEKARANG
                    <i class="fas fa-arrow-right ms-2"></i>
                  </button>
                </div>

                <!-- Additional Links -->
                <div class="col-12 text-center">
                  <a href="#" class="text-light text-decoration-none me-3">
                    <i class="fas fa-question-circle me-1"></i>
                    Lupa Password?
                  </a>
                  <a href="{{ route('main.register') }}" class="text-warning text-decoration-none">
                    <i class="fas fa-user-plus me-1"></i>
                    Daftar Baru
                  </a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @include('sweetalert::alert')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
  <script>
    // Form validation
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const username = document.getElementById('username');
      const password = document.getElementById('password');
      const button = document.querySelector('.btn-primary');
      let isValid = true;

      // reset error
      username.classList.remove('is-invalid');
      password.classList.remove('is-invalid');

      if (username.value.length < 5) {
        username.classList.add('is-invalid');
        isValid = false;
      }

      if (password.value.trim() === '') {
        password.classList.add('is-invalid');
        isValid = false;
      }

      if (!isValid) {
        e.preventDefault(); // cegah kirim hanya kalau tidak valid
        return;
      }

      // tampilkan spinner lalu biarkan form submit normal
      button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>MEMPROSES...';
      button.disabled = true;
    });

    // Add focus effects
    document.querySelectorAll('.form-control').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
        this.parentElement.style.transition = 'transform 0.2s ease';
      });

      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
      });
    });

    // Add more floating particles dynamically
    function createParticle() {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.cssText = `
                position: fixed;
                width: ${Math.random() * 6 + 2}px;
                height: ${Math.random() * 6 + 2}px;
                background: rgba(${Math.random() * 255}, ${Math.random() * 255}, ${Math.random() * 255}, 0.5);
                border-radius: 50%;
                top: ${Math.random() * 100}vh;
                left: ${Math.random() * 100}vw;
                pointer-events: none;
                z-index: 1;
                animation: float${Math.floor(Math.random() * 3) + 1} ${Math.random() * 5 + 5}s ease-in-out infinite;
            `;
      document.body.appendChild(particle);

      // Remove particle after animation
      setTimeout(() => {
        if (particle.parentNode) {
          particle.parentNode.removeChild(particle);
        }
      }, 10000);
    }

    // Create particles periodically
    setInterval(createParticle, 3000);
  </script>
</body>

</html>
