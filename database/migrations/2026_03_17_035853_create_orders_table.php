<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
    $table->increments('order_id');
    $table->unsignedBigInteger('user_id');
    $table->decimal('total_price', 12, 2);
    $table->string('payment_method')->nullable();  // ← diubah ini
    $table->enum('payment_status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');
    $table->text('snap_token')->nullable();         // ← tambah ini
    $table->datetime('order_date')->useCurrent();
    $table->datetime('payment_date')->nullable();
    $table->timestamps();

    $table->foreign('user_id')
          ->references('id')
          ->on('users')
          ->onDelete('cascade');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};