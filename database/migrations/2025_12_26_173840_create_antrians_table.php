<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrian', 10);

            $table->foreignId('layanan_id')
                ->constrained('layanans')
                ->cascadeOnDelete();

            $table->foreignId('loket_id')
                ->nullable()
                ->constrained('lokets')
                ->nullOnDelete();

            $table->foreignId('dilayani_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'Menunggu',
                'Dipanggil',
                'Dilayani',
                'Selesai',
                'Dilewati'
            ])->default('Menunggu');

            $table->timestamp('waktu_dipanggil')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
