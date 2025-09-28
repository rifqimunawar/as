@extends('main::components.layouts.master')
@section('main-content')
  @php
    use App\Helpers\Fungsi;
    use App\Helpers\GetSettings;
  @endphp
  <section>
    <div class="flex justify-center text-center " style="margin-top: 3rem">
      <h3 class="text-white">&emsp;</h3>
    </div>
    <div class="row text-center mb-5">
      <div class="col-12">
        <h3 class="display-4 mb-1"
          style="color: var(--primary-gold); margin-top: 4rem; font-size: 38px; font-weight: bold;">
          {{ Auth::user()->username }}</h3>
        <p class="lead" style="color: white">Saldo: <Strong>{{ Fungsi::rupiah(Auth::user()->saldo->saldo ?? 0) }}</Strong>
        </p>
      </div>
    </div>

  </section>
@endsection
