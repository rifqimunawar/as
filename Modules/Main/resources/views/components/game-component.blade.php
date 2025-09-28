<section id="games" class="games-section">
  <div class="container">
    <div class="row text-center mb-5">
      <div class="col-12">
        <h3 class="display-4 mb-1"
          style="color: var(--primary-gold); margin-top: 4rem; font-size: 38px; font-weight: bold;">Game Slot
          Terpopuler</h3>
        <p class="lead" style="color: white">Pilih dari ratusan game slot terbaik dengan berbagai tema menarik</p>
      </div>
    </div>
    <div class="row">

      @foreach (range(1, 102) as $item)
        <a href="{{ route('main.startGame') }}" class="col-6 col-sm-4 col-md-2 col-lg-2"
          style="text-decoration:none; display:block; margin-bottom:1rem;">
          <div class="game-card"
            style="background:#1f2937; border-radius:12px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.3);">
            <div class="game-image" style="position:relative;">
              <img src="{{ asset('img/olimpus.webp') }}" alt="" style="width:100%; height:auto; display:block;">
              <div class="overlay"
                style="position:absolute; top:0; left:0; right:0; bottom:0; display:flex; justify-content:center; align-items:center; background:rgba(0,0,0,0.5); opacity:0; transition:opacity 0.3s;">
                <button class="btn btn-mainkan"
                  style="background:#a53bf6; color:white; padding:0.2rem 3rem; border:none; border-radius:20px;">
                  Main
                </button>
              </div>
            </div>
            <div class="game-info" style="padding:0.5rem; text-align:center; color:white;">
              <p style="margin:0;">RTP: 96.9% • Max Win: 10000x</p>
            </div>
          </div>
        </a>
      @endforeach

      <script>
        document.querySelectorAll('.game-card').forEach(card => {
          const overlay = card.querySelector('.overlay');
          card.addEventListener('mouseenter', () => overlay.style.opacity = '1');
          card.addEventListener('mouseleave', () => overlay.style.opacity = '0');
        });
      </script>




    </div>
  </div>
</section>
