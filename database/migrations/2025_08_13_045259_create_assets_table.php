<?php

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
        Schema::create('assets', function (Blueprint $table) {
            $table->uuid('id')->primary(true);
            $table->string('name');
            $table->decimal('price');
            $table->unsignedInteger('stock')->default(0);
            $table->foreignUuid('brand_id')->references('id')->on('brands');
            $table->foreignUuid('unit_id')->references('id')->on('units');
            $table->foreignUuid('category_id')->references('id')->on('categories');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
