<?php

namespace Modules\Main\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

// use Modules\Main\Database\Factories\SaldoUserFactory;

class SaldoUser extends Model
{
  use SoftDeletes;
  protected $guarded = [];
  public function user()
  {
    return $this->belongsTo(User::class);
  }

}
