<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JurusanRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'jurusan' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'jurusan.required' => 'Jurusan wajib diisi.',
      'jurusan.string' => 'Jurusan harus berisi kan huruf.',
      'jurusan.max:255' => 'Jurusan maksimal 255 karakter.',
    ];
  }
}
