<?php

namespace Modules\Main\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Modules\Main\Models\SaldoUser;
use Modules\Main\Models\UserPayment;
use RealRashid\SweetAlert\Facades\Alert;

class MainController extends Controller
{
  public function index()
  {
    return view('main::pages/home/index');
  }
  public function gameList()
  {
    return view('main::pages/game/index');
  }
  public function promo()
  {
    return view('main::pages/promo/index');
  }
  public function deposit()
  {
    return view('main::pages/deposito/form');
  }
  public function profile()
  {
    return view('main::pages/profile/index');
  }

  public function startGame()
  {
    $userLogin = Auth::user();
    $saldoUser = $userLogin->saldo->saldo ?? 0;

    if ($saldoUser < 10000) {
      Alert::info('Maaf', 'Saldo anda kurang dari Rp. 10.000');
      return view('main::pages.deposito.form');
    }

    // ganti ke view game sesuai kebutuhan
    return view('main::pages.game.start');
  }


}
