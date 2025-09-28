<footer class="mobile-footer fixed-bottom d-md-none">
  <div class="container-fluid p-0">
    <div class="row g-0">
      <div class="col">
        <a href="{{ route('main.index') }}" class="footer-btn {{ request()->routeIs('main.index') ? 'active' : '' }}"
          data-page="home">
          <i class="fas fa-home"></i>
          <span>Home</span>
        </a>
      </div>
      <div class="col">
        <a href="{{ route('main.gameList') }}"
          class="footer-btn {{ request()->routeIs('main.gameList') ? 'active' : '' }}" data-page="games">
          <i class="fas fa-gamepad"></i>
          <span>Games</span>
        </a>
      </div>
      <div class="col">
        <a href="{{ route('main.promo') }}" class="footer-btn {{ request()->routeIs('main.promo') ? 'active' : '' }}"
          data-page="promo">
          <i class="fas fa-gift"></i>
          <span>Promo</span>
        </a>
      </div>
      <div class="col">
        <a href="{{ route('main.deposit') }}"
          class="footer-btn {{ request()->routeIs('main.deposit') ? 'active' : '' }}" data-page="deposit">
          <i class="fas fa-wallet"></i>
          <span>Deposit</span>
        </a>
      </div>
      <div class="col">
        <a href="{{ route('main.profile') }}"
          class="footer-btn {{ request()->routeIs('main.profile') ? 'active' : '' }}" data-page="profile">
          <i class="fas fa-user"></i>
          <span>Profile</span>
        </a>
      </div>
    </div>
  </div>
</footer>
