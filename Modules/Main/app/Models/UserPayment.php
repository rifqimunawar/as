<?php

namespace Modules\Main\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

// use Modules\Main\Database\Factories\UserPaymentFactory;

class UserPayment extends Model
{
  use SoftDeletes;
  protected $guarded = [];
}
