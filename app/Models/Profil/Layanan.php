<?php

namespace App\Models\Profil;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Kontak tambahan desa di luar telepon dan surel kantor desa, misalnya Mobil Siaga atau
 * surel khusus layanan. Telepon dan surel kantor tetap diatur di menu Kontak kantor desa.
 */
class Layanan extends Model
{
    public const TELEPON = 'telepon';

    public const SUREL = 'surel';

    /** @var array<string, string> */
    public const JENIS = [
        self::TELEPON => 'Nomor HP / telepon',
        self::SUREL => 'Surel (email)',
    ];

    protected $table = 'profil_layanan';

    protected $fillable = ['nama', 'jenis', 'nilai', 'urutan'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    public function scopeUrut(Builder $query): void
    {
        $query->orderBy('urutan')->orderBy('id');
    }

    public function labelJenis(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    /**
     * Tautan yang bisa diketuk warga: tel: untuk nomor, mailto: untuk surel.
     * Nomor hanya boleh berisi angka dan plus; surel harus lolos pemeriksaan, supaya isian aneh
     * tidak menjadi tautan berbahaya.
     */
    public function tautan(): ?string
    {
        if ($this->jenis === self::TELEPON) {
            $nomor = preg_replace('/[^\d+]/', '', (string) $this->nilai) ?? '';

            return $nomor !== '' ? 'tel:'.$nomor : null;
        }

        if ($this->jenis === self::SUREL && filter_var($this->nilai, FILTER_VALIDATE_EMAIL)) {
            return 'mailto:'.$this->nilai;
        }

        return null;
    }
}
