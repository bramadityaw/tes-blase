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
        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('asset_id')->references('id')->on('assets');
            $table->foreignUuid('from_id')->references('id')->on('units');
            $table->foreignUuid('to_id')->references('id')->on('units');
            $table->decimal('factor', 10, 4);
            $table->boolean('is_whole');
            $table->unique(['asset_id', 'from_id', 'to_id']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_conversions');
    }
};
