<?php
// FILE: database/migrations/xxxx_create_banners_table.php
// Jalankan: php artisan make:migration create_banners_table

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();       // judul/keterangan slide
            $table->string('image');                   // path gambar
            $table->integer('urutan')->default(0);     // urutan tampil
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};