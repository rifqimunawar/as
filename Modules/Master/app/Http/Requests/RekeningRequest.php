<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RekeningRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'rekening' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'rekening.required' => 'Rekening wajib diisi.',
      'rekening.string' => 'Rekening harus berisi kan (/).',
      'rekening.max:255' => 'Rekening maksimal 255 karakter.',
    ];
  }
}
