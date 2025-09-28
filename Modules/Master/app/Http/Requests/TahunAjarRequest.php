<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TahunAjarRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'tahun' => 'required|string|max:255|min:5',
    ];
  }

  public function messages() : array
  {
    return [
      'tahun.required' => 'Tahun ajaran wajib diisi.',
      'tahun.string' => 'Tahun ajaran harus berisi kan (/).',
      'tahun.min:5' => 'Tahun ajaran minimal 5 karakter ',
      'tahun.max:255' => 'Tahun ajaran maksimal 255 karakter.',
    ];
  }
}
