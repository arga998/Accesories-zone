<?php
// FILE: database/migrations/xxxx_add_selected_color_to_carts_table.php
// Jalankan: php artisan make:migration add_selected_color_to_carts_table

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->string('selected_color')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('selected_color');
        });
    }
};