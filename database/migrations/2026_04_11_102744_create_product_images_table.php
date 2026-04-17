<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('product_images', function (Blueprint $table) {
        $table->id();
        $table->unsignedInteger('product_id');
        $table->string('image');
        $table->integer('urutan')->default(0);
        $table->timestamps();

        $table->foreign('product_id')
              ->references('product_id')
              ->on('products')
              ->onDelete('cascade');
    });
}
};