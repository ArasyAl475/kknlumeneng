<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            // 'telepon' (nomor HP) atau 'surel' (email). Isinya ada di kolom nilai.
            $table->string('jenis', 10)->index();
            $table->string('nilai', 100);
            $table->unsignedSmallInteger('urutan')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_layanan');
    }
};
