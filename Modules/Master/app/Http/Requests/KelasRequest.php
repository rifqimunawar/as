<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'kelas' => 'required|string|max:255',
      'jurusan_id' => 'nullable',
      'jenjang_id' => 'nullable',
    ];
  }

  public function messages() : array
  {
    return [
      'kelas.required' => 'Kelas wajib diisi.',
      'kelas.string' => 'Kelas harus berisi kan huruf.',
      'kelas.max:255' => 'Kelas maksimal 255 karakter.',
    ];
  }
}
