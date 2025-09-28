@php
  use App\Helpers\Fungsi;
  use App\Helpers\GetSettings;
@endphp
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/">
      <i class="fas fa-dice"></i> {{ GetSettings::getNamaWeb() }}
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('main.index') ? 'activate' : '' }}"
            href="{{ route('main.index') }}">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('main.gameList') ? 'activate' : '' }}"
            href="{{ route('main.gameList') }}">Game</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('main.promo') ? 'activate' : '' }}"
            href="{{ route('main.promo') }}">Promo</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('main.deposit') ? 'activate' : '' }}"
            href="{{ route('main.deposit') }}">Deposit</a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('main.profile') ? 'activate' : '' }}"
            href="{{ route('main.profile') }}">Profile</a>
        </li>
      </ul>

      @auth
        <div>
          <span style="color: rgb(108, 184, 21)">Saldo:
            <strong>{{ Fungsi::rupiah(Auth::user()->saldo->saldo ?? 0) }}</strong>
          </span><br>
          <span style="color: wheat">Username: {{ Auth::user()->username }}</span>
          <a href="{{ route('main.mainLogout') }}" class="btn-regis"
            style="text-decoration: none; text-align: center;">Keluar</a>
        </div>
      @else
        <form class="d-flex flex-column flex-lg-row gap-2" method="post" action="{{ route('main.loginStore') }}">
          @csrf
          <input class="form-control" type="text" name="username" placeholder="Username">
          <input class="form-control" type="password" name="password" placeholder="Password">
          <button class="btn-login" type="submit">Masuk</button>
          <a href="{{ route('main.register') }}" class="btn-regis"
            style="text-decoration: none; text-align: center;">Daftar</a>
        </form>
      @endauth

    </div>
  </div>
</nav>


<script>
  document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('.navbar-toggler');
    navToggle?.addEventListener('click', () => {
      console.log('Toggled:', navToggle.getAttribute('aria-expanded'));
    });
  });
</script>
