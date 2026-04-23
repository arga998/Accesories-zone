<?php
// FILE: database/migrations/xxxx_create_vouchers_table.php
// Jalankan: php artisan make:migration create_vouchers_table

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();                      // kode voucher, misal: HEMAT10
            $table->string('description')->nullable();             // deskripsi voucher
            $table->enum('type', ['fixed', 'percent']);            // fixed = nominal, percent = persen
            $table->decimal('value', 12, 2);                       // nilai diskon
            $table->decimal('min_purchase', 12, 2)->default(0);    // minimum pembelian
            $table->decimal('max_discount', 12, 2)->nullable();    // maksimum diskon (untuk persen)
            $table->integer('max_uses')->nullable();               // max total pemakaian (null = unlimited)
            $table->integer('used_count')->default(0);             // sudah dipakai berapa kali
            $table->integer('max_uses_per_user')->default(1);      // max pemakaian per user
            $table->boolean('is_active')->default(true);
            $table->timestamp('started_at')->nullable();           // mulai berlaku
            $table->timestamp('expired_at')->nullable();           // kadaluarsa
            $table->timestamps();
        });

        // Tabel untuk tracking siapa saja yang sudah pakai voucher
        Schema::create('voucher_uses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('set null');
            $table->decimal('discount_amount', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_uses');
        Schema::dropIfExists('vouchers');
    }
};