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
    Schema::create('deposits', function (Blueprint $table) {
      $table->id();
      $table->string('user_id')->nullable();
      $table->string('bank_penerima')->nullable();
      $table->string('nomor_rekening_penerima')->nullable();
      $table->string('atas_nama_penerima')->nullable();
      $table->decimal('nominal_deposit', 20)->nullable();
      $table->string('nama_pengirim')->nullable();
      $table->string('img')->nullable();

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
    Schema::dropIfExists('deposits');
  }
};
