<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Model;

/**
 * Catatan pengunjung unik per hari. Hanya dibaca dan ditulis lewat
 * App\Services\Landing\StatistikKunjungan.
 */
class Kunjungan extends Model
{
    protected $table = 'landing_kunjungan';

    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = ['tanggal', 'kode'];
}
