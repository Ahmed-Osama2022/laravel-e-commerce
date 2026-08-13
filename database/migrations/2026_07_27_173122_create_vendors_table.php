<?php

use App\Enums\VendorStatus;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('vendors', function (Blueprint $table) {
      $table->id();
      $table->foreignIdFor(User::class)->constrained();
      $table->string('store_name', 65)->unique();
      $table->string('store_slug', 35)->unique();
      $table->string('phone', 45);
      $table->text('address')->nullable();
      $table->enum('status', array_column(VendorStatus::cases(), 'value'));
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('vendors');
  }
};
