<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu baris = satu pengunjung dalam satu hari. Kunci utama gabungan membuat pengunjung
        // yang membuka banyak halaman di hari yang sama tetap terhitung satu.
        // Kolom kode berisi sidik acak (bukan alamat IP), jadi data ini tidak bisa dilacak ke orangnya.
        Schema::create('landing_kunjungan', function (Blueprint $table) {
            $table->date('tanggal');
            $table->char('kode', 64);
            $table->primary(['tanggal', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_kunjungan');
    }
};
