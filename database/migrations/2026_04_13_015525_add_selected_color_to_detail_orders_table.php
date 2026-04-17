<?php
// FILE: database/migrations/xxxx_add_selected_color_to_detail_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_orders', function (Blueprint $table) {
            $table->string('selected_color')->nullable()->after('jumlah');
        });
    }

    public function down(): void
    {
        Schema::table('detail_orders', function (Blueprint $table) {
            $table->dropColumn('selected_color');
        });
    }
};