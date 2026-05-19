<?php

use App\RequestStatus;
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
        Schema::create('requests', function (Blueprint $table) {
            $table->uuid('id')->primary(true);
            $table->foreignUuid('requester_id')->references('id')->on('users');
            $table->foreignUuid('current_approver_id')->references('id')->on('users');
            $table->string(
                'code',
                1 // Huruf P, untuk *P*ermintaan
                    + 3 // 3 huruf kode departemen
                    + 2 // 2 digit belakang tahun
                    + 2 // 2 digit bulan
                    + 3 // 3 digit angka urutan diajukan
            );
            $table->enum('status', RequestStatus::dbNames());
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('level');
            $table->unsignedTinyInteger('approvals_left');
            $table->decimal('price');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
