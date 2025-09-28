<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up() : void
  {
    Schema::create('user_payments', function (Blueprint $table) {
      $table->id();
      // $table->uuid('uuid')->unique()->index();
      $table->string('user_id')->nullable();
      $table->string('payment_method')->nullable();
      $table->string('bank_name')->nullable();
      $table->string('emoney_name')->nullable();
      $table->string('nama_rekening')->nullable();
      $table->string('nomor_rekening')->nullable();

      $table->string('created_by')->default('unknown');
      $table->string('updated_by')->default('unknown');
      $table->string('deleted_by')->nullable();
      $table->softDeletes();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down() : void
  {
    Schema::dropIfExists('user_payments');
  }
};
