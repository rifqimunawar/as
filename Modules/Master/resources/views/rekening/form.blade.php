@extends('settings::layouts.master')
@php
  use App\Helpers\Fungsi;
  use app\Helpers\GetSettings;
@endphp
@section('breadcrumb')
  <a href="" class="text-blue-600 no-underline">Master</a>
  <span>/</span>
  <span>Rekening</span>
@endsection

@section('content-module')
  <!-- BEGIN row -->
  <div class="row justify-content-center">
    <div class="row col-md-6 card rounded">
      <div class="mb-3 text-center card-header rounded">
        <h4>{{ $title ?? '-' }}</h4>
      </div>

      <form action="{{ route('rekening.store') }}" method="POST" enctype="multipart/form-data" class="card-body">
        @csrf

        <div class="mb-3">
          <label for="rekening" class="form-label">Jurusan</label>
          <input type="text" name="rekening" id="rekening"
            class="form-control @error('rekening') is-invalid @enderror"
            value="{{ old('rekening', $data->rekening ?? '') }}" required placeholder=" . . .">
          @error('rekening')
            <div class="invalid-feedback text-danger">{{ $message }}</div>
          @enderror
        </div>

        <div class="text-center">
          <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
          <a href="{{ route('rekening.index') }}" class="btn btn-sm btn-warning">Kembali</a>
          <button type="submit" class="btn btn-sm btn-primary">Simpan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- END row -->
@endsection
