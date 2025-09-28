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
use Modules\User\Models\LogActvities;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
  public function register()
  {
    return view('main::pages/register/index');
  }
  public function registerStore(Request $request)
  {
    $validatedData = $request->validate([
      'name' => 'required|min:5',
      'username' => 'required|string|min:5|unique:users,username',
      'email' => 'required|email|unique:users,email',
      'password' => 'required|string|min:6|confirmed',
      'phone' => [
        'required',
        'string',
        'min:9',
        'regex:/^(08|\+62)[0-9]{8,}$/',
      ],
      'payment_method' => 'required',
      'bank_name' => 'nullable',
      'emoney_name' => 'nullable',
      'nama_rekening' => 'required|min:3',
      'nomor_rekening' => 'required|min:5',
    ], [
      'name.required' => 'Nama harus diisi',
      'name.min' => 'Nama minimal 5 karakter',
      'username.required' => 'Username harus diisi',
      'username.min' => 'Username minimal 5 karakter',
      'username.unique' => 'Username sudah digunakan',
      'email.required' => 'Email harus diisi',
      'email.email' => 'Format email tidak valid',
      'email.unique' => 'Email sudah terdaftar',
      'password.required' => 'Password harus diisi',
      'password.min' => 'Password minimal 6 karakter',
      'password.confirmed' => 'Konfirmasi password tidak cocok',
      'phone.required' => 'Nomor telepon harus diisi',
      'phone.min' => 'Nomor telepon minimal 9 digit',
      'phone.regex' => 'Format nomor telepon tidak valid. Harus diawali 08 atau +62',
      'payment_method.required' => 'Metode pembayaran harus dipilih',
      'nama_rekening.required' => 'Nama pemilik rekening/e-money harus diisi',
      'nama_rekening.min' => 'Nama pemilik minimal 3 karakter',
      'nomor_rekening.required' => 'Nomor rekening/e-money harus diisi',
      'nomor_rekening.min' => 'Nomor rekening/e-money minimal 5 karakter',
    ]);

    try {
      $validatedData['password'] = Hash::make($validatedData['password']);

      $user = User::create([
        'name' => $validatedData['name'],
        'username' => $validatedData['username'],
        'email' => $validatedData['email'],
        'password' => $validatedData['password'],
        'phone' => $validatedData['phone'],
        'role_id' => 3,
      ]);

      $saldoUser = SaldoUser::create([
        'user_id' => $user->id,
        'saldo' => 0,
      ]);

      $user->update([
        'saldo_id' => $saldoUser->id,
      ]);

      $paymentData = [
        'user_id' => $user->id,
        'payment_method' => $validatedData['payment_method'],
        'nama_rekening' => $validatedData['nama_rekening'],
        'nomor_rekening' => $validatedData['nomor_rekening'],
      ];

      if ($validatedData['payment_method'] === 'bank') {
        $paymentData['bank_name'] = $validatedData['bank_name'];
      } else {
        $paymentData['emoney_name'] = $validatedData['emoney_name'];
      }

      UserPayment::create($paymentData);

      Auth::login($user);

      Alert::success('success', 'Registrasi berhasil! Selamat datang, ' . $user->username);
      return redirect()->route('main.index');

    } catch (\Exception $e) {
      Log::error('Registration failed: ' . $e->getMessage());

      Alert::error('Oops....', 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.');
      return redirect()->back()->withInput();
    }
  }

  public function loginStore(Request $request)
  {
    $credentials = $request->only('username', 'password');
    if (Auth::attempt($credentials)) {
      $userLogin = Auth::user();
      LogActvities::create([
        'user_id' => $userLogin->id,
        'username' => $userLogin->username,
        'activity' => 'login',
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
      ]);

      Alert::success('Success', 'Selamat datang!!');
      return redirect()->route('main.index');
    } else {
      Alert::error('error', 'Username atau Password Salah');
      return redirect()->back();
    }
  }

  public function mainLogout(Request $request)
  {
    if (Auth::check()) {
      $userLogin = Auth::user();
      LogActvities::create([
        'user_id' => $userLogin->id,
        'username' => $userLogin->username,
        'activity' => 'logout',
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
      ]);
    }

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    Alert::success('Success', 'Terima Kasih Sudah Berkunjung!!');
    return redirect()->route('main.index');
  }
}
