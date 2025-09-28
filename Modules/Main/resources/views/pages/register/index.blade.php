@extends('main::components.layouts.master')
@section('main-content')
  <!-- Register Section -->
  <section id="games" class="games-section mt-4">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="text-center mb-0">Registrasi Akun</h3>
            </div>
            <div class="card-body" style="background: #161642;">
              <form action="{{ route('main.registerStore') }}" method="POST" class="row" id="registrationForm"
                novalidate>
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-group mb-3 col-md-6">
                  <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    name="name" value="{{ old('name') }}" minlength="5" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Username -->
                <div class="form-group mb-3 col-md-6">
                  <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ old('username') }}" minlength="5" required>
                  @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Email -->
                <div class="form-group mb-3 col-md-6">
                  <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" value="{{ old('email') }}" required>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Password -->
                <div class="form-group mb-3 col-md-6">
                  <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                  <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" required>
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group mb-3 col-md-6">
                  <label for="password_confirmation" class="form-label">Konfirmasi Password <span
                      class="text-danger">*</span></label>
                  <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                    id="password_confirmation" name="password_confirmation" required>
                  @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- No Telepon -->
                <div class="form-group mb-3 col-md-6">
                  <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                    name="phone" value="{{ old('phone') }}" pattern="^(08|\+62)[0-9]{8,}$" minlength="9" required>
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Metode Pembayaran -->
                <div class="form-group mb-3 col-md-6">
                  <label for="payment_method" class="form-label">Metode Pembayaran <span
                      class="text-danger">*</span></label>
                  <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method"
                    name="payment_method" required>
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                    <option value="emoney" {{ old('payment_method') == 'emoney' ? 'selected' : '' }}>E-Money</option>
                  </select>
                  @error('payment_method')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Pilihan Bank -->
                <div class="form-group mb-3 col-md-6" id="bank_selection" style="display: none;">
                  <label for="bank_name" class="form-label">Nama Bank <span class="text-danger">*</span></label>
                  <select class="form-control @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name">
                    <option value="">-- Pilih Bank --</option>
                    <option value="bca" {{ old('bank_name') == 'bca' ? 'selected' : '' }}>BCA</option>
                    <option value="mandiri" {{ old('bank_name') == 'mandiri' ? 'selected' : '' }}>Bank Mandiri</option>
                    <option value="bni" {{ old('bank_name') == 'bni' ? 'selected' : '' }}>BNI</option>
                    <option value="bri" {{ old('bank_name') == 'bri' ? 'selected' : '' }}>BRI</option>
                    <option value="cimb" {{ old('bank_name') == 'cimb' ? 'selected' : '' }}>CIMB Niaga</option>
                    <option value="danamon" {{ old('bank_name') == 'danamon' ? 'selected' : '' }}>Bank Danamon</option>
                    <option value="permata" {{ old('bank_name') == 'permata' ? 'selected' : '' }}>Bank Permata</option>
                  </select>
                  @error('bank_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Pilihan E-Money -->
                <div class="form-group mb-3 col-md-6" id="emoney_selection" style="display: none;">
                  <label for="emoney_name" class="form-label">E-Money <span class="text-danger">*</span></label>
                  <select class="form-control @error('emoney_name') is-invalid @enderror" id="emoney_name"
                    name="emoney_name">
                    <option value="">-- Pilih E-Money --</option>
                    <option value="gopay" {{ old('emoney_name') == 'gopay' ? 'selected' : '' }}>GoPay</option>
                    <option value="ovo" {{ old('emoney_name') == 'ovo' ? 'selected' : '' }}>OVO</option>
                    <option value="dana" {{ old('emoney_name') == 'dana' ? 'selected' : '' }}>DANA</option>
                    <option value="shopeepay" {{ old('emoney_name') == 'shopeepay' ? 'selected' : '' }}>ShopeePay
                    </option>
                    <option value="linkaja" {{ old('emoney_name') == 'linkaja' ? 'selected' : '' }}>LinkAja</option>
                  </select>
                  @error('emoney_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Atas Nama -->
                <div class="form-group mb-3 col-md-6" id="nama_rekening" style="display: none;">
                  <label for="nama_rekening_input" class="form-label">Atas Nama <span id="nama_label">Rekening</span>
                    <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('nama_rekening') is-invalid @enderror"
                    id="nama_rekening_input" name="nama_rekening" value="{{ old('nama_rekening') }}">
                  @error('nama_rekening')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Nomor Rekening / E-Money -->
                <div class="form-group mb-3 col-md-6" id="nomor_rekening" style="display: none;">
                  <label for="nomor_rekening_input" class="form-label">Nomor <span id="nomor_label">Rekening</span>
                    <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('nomor_rekening') is-invalid @enderror"
                    id="nomor_rekening_input" name="nomor_rekening" value="{{ old('nomor_rekening') }}">
                  @error('nomor_rekening')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Tombol Daftar -->
                <div class="col-12 d-grid">
                  <button type="submit" class="btn btn-primary btn-lg">Daftar</button>
                </div>

                <!-- Link Login -->
                <div class="col-12 text-center mt-3" style="color: wheat;">
                  <small>Sudah punya akun? <a href="{{ route('login') }}" style="color: white; font-size: 13px;">Login
                      di sini</a></small>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Script JavaScript -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const paymentMethod = document.getElementById('payment_method');
      const bankSelection = document.getElementById('bank_selection');
      const emoneySelection = document.getElementById('emoney_selection');
      const namaRekeningDiv = document.getElementById('nama_rekening');
      const nomorRekeningDiv = document.getElementById('nomor_rekening');

      const bankName = document.getElementById('bank_name');
      const emoneyName = document.getElementById('emoney_name');
      const namaRekeningInput = document.getElementById('nama_rekening_input');
      const nomorRekeningInput = document.getElementById('nomor_rekening_input');

      const namaLabel = document.getElementById('nama_label');
      const nomorLabel = document.getElementById('nomor_label');

      function togglePaymentFields() {
        const selectedMethod = paymentMethod.value;

        if (selectedMethod === 'bank') {
          bankSelection.style.display = 'block';
          namaRekeningDiv.style.display = 'block';
          nomorRekeningDiv.style.display = 'block';
          emoneySelection.style.display = 'none';

          // Label
          namaLabel.textContent = 'Rekening';
          nomorLabel.textContent = 'Rekening';

          // Required
          bankName.required = true;
          namaRekeningInput.required = true;
          nomorRekeningInput.required = true;
          emoneyName.required = false;

          // Clear e-money
          emoneyName.value = '';

        } else if (selectedMethod === 'emoney') {
          bankSelection.style.display = 'none';
          emoneySelection.style.display = 'block';
          namaRekeningDiv.style.display = 'block';
          nomorRekeningDiv.style.display = 'block';

          // Label
          namaLabel.textContent = 'E-Money';
          nomorLabel.textContent = 'E-Money';

          // Required
          emoneyName.required = true;
          namaRekeningInput.required = true;
          nomorRekeningInput.required = true;
          bankName.required = false;

          // Clear bank
          bankName.value = '';

        } else {
          bankSelection.style.display = 'none';
          emoneySelection.style.display = 'none';
          namaRekeningDiv.style.display = 'none';
          nomorRekeningDiv.style.display = 'none';

          // Clear required & values
          bankName.required = false;
          emoneyName.required = false;
          namaRekeningInput.required = false;
          nomorRekeningInput.required = false;

          bankName.value = '';
          emoneyName.value = '';
          namaRekeningInput.value = '';
          nomorRekeningInput.value = '';
        }
      }

      // Inisialisasi saat halaman dimuat
      togglePaymentFields();

      // Jika ada data lama, otomatis tampilkan sesuai
      // (Ini sudah ditangani oleh togglePaymentFields() saat load)

      // Event change
      document.getElementById('payment_method').addEventListener('change', togglePaymentFields);

      // Hilangkan validasi frontend
      document.getElementById('registrationForm').addEventListener('submit', function(e) {
        // Tidak perlu validasi client-side, backend yang tangani
      });
    });
  </script>

  <!-- Styling -->
  <style>
    .games-section {
      padding: 60px 0;
      background-color: #1a1a2e;
    }

    .card {
      border: none;
      border-radius: 15px;
    }

    .card-header {
      background: #37378a;
      color: white;
      border-radius: 15px 15px 0 0 !important;
      padding: 20px;
    }

    .form-label {
      color: white;
    }

    .form-control {
      color: white;
      background: #010107;
      border-radius: 8px;
      border: 2px solid #072d52;
      padding: 5px 15px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-weight: 600;
      transition: transform 0.2s ease;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .text-danger {
      color: #dc3545 !important;
    }

    .form-text {
      font-size: 0.875rem;
      color: #6c757d;
    }

    small {
      color: white;
    }
  </style>
@endsection
