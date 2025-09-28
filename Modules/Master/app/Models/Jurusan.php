<?php

namespace Modules\Master\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\JurusanFactory;

class Jurusan extends Model
{
  use HasFactory;

  use SoftDeletes;
  protected $guarded = [];
  protected static function booted()
  {
    static::creating(function ($data) {
      $data->uuid = (string) Str::uuid();
    });
  }
}
