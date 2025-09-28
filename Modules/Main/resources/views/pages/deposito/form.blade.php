@extends('main::components.layouts.master')
@section('main-content')
  <section>
    <div class="flex justify-center text-center " style="margin-top: 3rem">
      <h3 class="text-white">&emsp;</h3>
    </div>
    <div class="row text-center mb-5">
      <div class="col-12">
        <h3 class="display-4 mb-1"
          style="color: var(--primary-gold); margin-top: 4rem; font-size: 38px; font-weight: bold;">Deposit</h3>
        <p class="lead" style="color: white">Deposit Rp. 10.000, untung 10.000.000</p>
      </div>
    </div>
    <div class="container p-4 col-12">
      <form action="{{ route('main.depositStore') }}" class="row" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Bank Penerima --}}
        <div class="mb-3 col-6">
          <label for="bank_penerima" class="form-label">Bank Penerima</label>
          <select name="bank_penerima" id="bank_penerima" class="form-select" required>
            <option value="">-- Pilih Bank --</option>
            <option value="BRI">BANK BRI</option>
            <option value="MANDIRI">Bank Mandiri</option>
          </select>
        </div>


        {{-- Nama Pengirim --}}
        <div class="mb-3 col-6">
          <label for="nama_pengirim" class="form-label">Nama Pengirim</label>
          <input type="text" id="nama_pengirim" name="nama_pengirim" class="form-control" required>
        </div>

        {{-- Info Rekening --}}
        <div id="info_rekening" class="row" style="display:none;">
          <div class="mb-3 col-6">
            <label for="nomor_rekening_penerima" class="form-label">Nomor Rekening</label>
            <input type="text" id="nomor_rekening_penerima" name="nomor_rekening_penerima" class="form-control"
              readonly>
          </div>
          <div class="mb-3 col-6">
            <label for="atas_nama_penerima" class="form-label">Atas Nama</label>
            <input type="text" id="atas_nama_penerima" name="atas_nama_penerima" class="form-control" readonly>
          </div>
        </div>

        {{-- Nominal Deposit --}}
        <div class="mb-3 col-6">
          <label for="nominal_deposit" class="form-label">Nominal Deposit</label>
          <input type="text" id="nominal_deposit" name="nominal_deposit" class="form-control" placeholder="Rp. 0"
            required>
        </div>

        {{-- Bukti Deposit --}}
        <div class="mb-3 col-6">
          <label for="img" class="form-label">Bukti Transaksi</label>
          <input type="file" id="img" name="img" class="form-control" accept="image/*,.pdf" required>
        </div>

        <button type="submit" class="btn-regis text-white">Kirim</button>
      </form>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const selectBank = document.getElementById('bank_penerima');
      const infoDiv = document.getElementById('info_rekening');
      const noRek = document.getElementById('nomor_rekening_penerima');
      const atasNama = document.getElementById('atas_nama_penerima');
      const inputNom = document.getElementById('nominal_deposit');

      const dataBank = {
        BRI: {
          norek: '4073 0101 2966 508',
          nama: 'RIFQI MUNAWAR RIDWAN'
        },
        MANDIRI: {
          norek: '1300025584122',
          nama: 'RIFQI MUNAWAR RIDWAN'
        }
      };

      selectBank.addEventListener('change', () => {
        const val = selectBank.value;
        if (dataBank[val]) {
          noRek.value = dataBank[val].norek;
          atasNama.value = dataBank[val].nama;
          infoDiv.style.display = 'flex';
        } else {
          infoDiv.style.display = 'none';
          noRek.value = '';
          atasNama.value = '';
        }
      });

      inputNom.addEventListener('input', e => {
        let value = e.target.value.replace(/\D/g, '');
        e.target.value = value ? 'Rp. ' + Number(value).toLocaleString('id-ID') : '';
      });

      document.querySelector('form').addEventListener('submit', () => {
        inputNom.value = inputNom.value.replace(/\D/g, '');
      });
    });
  </script>

  <style>
    .form-label {
      color: white;
    }
  </style>
@endsection
