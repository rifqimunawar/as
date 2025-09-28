<?php

namespace Modules\Master\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\KelasFactory;

class Kelas extends Model
{
  use SoftDeletes;
  protected $guarded = [];
  protected static function booted()
  {
    static::creating(function ($data) {
      $data->uuid = (string) Str::uuid();
    });
  }

  public function jurusan()
  {
    return $this->belongsTo(Jurusan::class, 'jurusan_id');
  }
  public function jenjang()
  {
    return $this->belongsTo(Jenjang::class, 'jenjang_id');
  }
}
