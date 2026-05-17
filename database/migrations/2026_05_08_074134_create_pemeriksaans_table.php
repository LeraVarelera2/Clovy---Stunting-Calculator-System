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
        Schema::create('pemeriksaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('balita_id')
                ->constrained()
                ->onDelete('cascade');

            $table->date('tanggal_pemeriksaan');

            $table->integer('umur_bulan');

            $table->decimal('tinggi_badan', 5, 2);

            $table->decimal('berat_badan', 5, 2)
                ->nullable();

            $table->string('status_pertumbuhan');

            $table->string('sd_result')
                ->nullable();

            $table->text('rekomendasi')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
