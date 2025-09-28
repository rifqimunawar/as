  <!-- Partners Section -->
  <div class="partners-section">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h4 class="partners-title text-center mb-4">Top Up Melalui</h4>
          <div class="partners-slider">
            <div class="container my-4">
              <div class="row justify-content-center align-items-center g-3">
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/BRI.svg" alt="BRI"
                    class="img-fluid" style="height: 4rem;">
                </div>
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/Mandiri.svg" alt="Mandiri"
                    class="img-fluid" style="height: 4rem;">
                </div>
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/BCA.svg" alt="BCA"
                    class="img-fluid" style="height: 4rem;">
                </div>
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/BNI.svg" alt="BNI"
                    class="img-fluid" style="height: 4rem;">
                </div>
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/QRIS.svg" alt="QRIS"
                    class="img-fluid" style="height: 4rem;">
                </div>
                <div class="col-auto">
                  <img src="https://cdn-proxy.globalcontentcloud.com/common/dark/payment/VIRTUAL.svg"
                    alt="Virtual Account" class="img-fluid" style="height: 4rem;">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="footer-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="copyright-text">
            &copy; 2025 RestuGacor. All rights reserved.
          </p>
        </div>
        <div class="col-md-6">
          <ul class="footer-bottom-links">
            <li><a href="#">Kebijakan Privasi</a></li>
            <li><a href="#">Syarat & Ketentuan</a></li>
            <li><a href="#">Bantuan</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <style>
    /* Footer Styles */
    .footer-section {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      position: relative;
    }

    .footer-main {
      padding: 60px 0 40px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-widget h5.widget-title {
      color: #fff;
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 25px;
      position: relative;
    }

    .footer-widget h5.widget-title::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -8px;
      width: 40px;
      height: 2px;
      background: linear-gradient(90deg, #667eea, #764ba2);
    }

    .footer-desc {
      color: #b8b8b8;
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .footer-contact .contact-item {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
      color: #b8b8b8;
    }

    .footer-contact .contact-item i {
      width: 20px;
      margin-right: 10px;
      color: #667eea;
    }

    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-links li {
      margin-bottom: 8px;
    }

    .footer-links li a {
      color: #b8b8b8;
      text-decoration: none;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
    }

    .footer-links li a i {
      margin-right: 8px;
      font-size: 12px;
      transition: all 0.3s ease;
    }

    .footer-links li a:hover {
      color: #667eea;
      padding-left: 5px;
    }

    .newsletter-desc {
      color: #b8b8b8;
      margin-bottom: 20px;
    }

    .newsletter-form .input-group {
      border-radius: 25px;
      overflow: hidden;
    }

    .newsletter-form .form-control {
      border: none;
      padding: 12px 20px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      border-radius: 25px 0 0 25px;
    }

    .newsletter-form .form-control::placeholder {
      color: #b8b8b8;
    }

    .newsletter-form .btn {
      border: none;
      padding: 12px 20px;
      background: linear-gradient(45deg, #667eea, #764ba2);
      border-radius: 0 25px 25px 0;
    }

    .social-links {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
    }

    .social-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      text-decoration: none;
      border-radius: 50%;
      transition: all 0.3s ease;
    }

    .social-link:hover {
      background: linear-gradient(45deg, #667eea, #764ba2);
      color: #fff;
      transform: translateY(-2px);
    }

    /* Partners Section */
    .partners-section {
      padding: 40px 0;
      background: rgba(255, 255, 255, 0.05);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .partners-title {
      color: #fff;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .partners-slider {
      overflow: hidden;
      position: relative;
    }

    .partners-track {
      display: flex;
      animation: scroll 20s linear infinite;
      gap: 40px;
    }

    .partner-item {
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    .partner-item:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-5px);
    }

    .partner-item img {
      max-width: 150px;
      max-height: 80px;
      object-fit: contain;
      filter: brightness(0.8);
      transition: all 0.3s ease;
    }

    .partner-item:hover img {
      filter: brightness(1);
    }

    @keyframes scroll {
      0% {
        transform: translateX(0);
      }

      100% {
        transform: translateX(-50%);
      }
    }

    /* Footer Bottom */
    .footer-bottom {
      padding: 25px 0;
      background: rgba(0, 0, 0, 0.2);
    }

    .copyright-text {
      color: #b8b8b8;
      margin: 0;
      font-size: 14px;
    }

    .footer-bottom-links {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      justify-content: flex-end;
      gap: 20px;
    }

    .footer-bottom-links li a {
      color: #b8b8b8;
      text-decoration: none;
      font-size: 14px;
      transition: color 0.3s ease;
    }

    .footer-bottom-links li a:hover {
      color: #667eea;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .footer-main {
        padding: 40px 0 30px;
      }

      .footer-bottom-links {
        justify-content: center;
        margin-top: 15px;
      }

      .partners-track {
        gap: 20px;
      }

      .partner-item {
        padding: 15px;
      }

      .social-links {
        justify-content: center;
      }
    }

    @media (max-width: 576px) {
      .partners-section {
        padding: 30px 0;
      }

      .partners-title {
        font-size: 1.2rem;
      }

      .footer-widget h5.widget-title {
        font-size: 16px;
      }
    }
  </style>

  </html>
