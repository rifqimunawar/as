<?php

namespace Modules\Master\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenjangRequest extends FormRequest
{
  public function rules() : array
  {
    return [
      'nama_jenjang' => 'required|string|max:255',
    ];
  }

  public function messages() : array
  {
    return [
      'nama_jenjang.required' => 'Nama Jenjang wajib diisi.',
    ];
  }
}
