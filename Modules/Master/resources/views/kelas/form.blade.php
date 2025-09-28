@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Master</a>
  <span>/</span>
  <span>Kelas</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row justify-content-center">
    <div class="row col-md-6 card rounded">
      <div class="mb-3 text-center card-header rounded">
        <h4>{{ $title ?? '-' }}</h4>
      </div>

      <form action="{{ route('kelas.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf

        <div class="mb-3">
          <label for="kelas" class="form-label">Kelas</label>
          <input type="text" name="kelas" id="kelas" class="form-control @error('kelas') is-invalid @enderror"
            value="{{ old('kelas', $data->kelas ?? '') }}" required placeholder=" . . .">
          @error('kelas')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="jenjang_id" class="form-label">Jenjang</label>
          <select name="jenjang_id" id="jenjang_id" class="form-select @error('jenjang_id') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach ($dataJenjang as $item)
              <option value="{{ $item->id }}"
                {{ old('jenjang_id', $data->jenjang_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_jenjang }}
              </option>
            @endforeach
          </select>
          @error('jenjang_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="jurusan_id" class="form-label">Jurusan</label>
          <select name="jurusan_id" id="jurusan_id" class="form-select @error('jurusan_id') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach ($dataJurusan as $item)
              <option value="{{ $item->id }}"
                {{ old('jurusan_id', $data->jurusan_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->jurusan }}
              </option>
            @endforeach
          </select>
          @error('jurusan_id')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <a href="{{ route('kelas.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- END row -->
@endsection
