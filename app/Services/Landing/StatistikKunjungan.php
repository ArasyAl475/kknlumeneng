<?php

namespace App\Services\Landing;

use App\Models\Landing\Kunjungan;
use Illuminate\Support\Facades\Cache;

/**
 * Hitungan pengunjung unik untuk footer situs: hari ini, 7 hari terakhir, dan 30 hari terakhir.
 *
 * Privasi: yang disimpan hanya tanggal dan sidik acak (HMAC dengan kunci aplikasi) dari alamat IP
 * dan jenis browser. Alamat IP tidak pernah disimpan. Catatan lebih dari 40 hari dihapus otomatis.
 */
final class StatistikKunjungan
{
    private const MASA_SIMPAN_HARI = 40;

    // Cache singkat: footer tampil di hampir semua halaman, jangan sampai tiap halaman menghitung ulang.
    private const DETIK_CACHE = 120;

    /**
     * Sidik pengunjung. Tanpa garam tanggal, supaya orang yang sama di hari berbeda tetap
     * terhitung satu orang pada hitungan 7 dan 30 hari.
     */
    public static function kode(string $ip, string $browser): string
    {
        return hash_hmac('sha256', $ip.'|'.$browser, (string) config('app.key'));
    }

    public static function catat(string $kode): void
    {
        Kunjungan::query()->insertOrIgnore(['tanggal' => now()->toDateString(), 'kode' => $kode]);

        // Pembersihan tanpa penjadwal: sesekali saja, agar tabel tidak membesar tanpa batas.
        if (random_int(1, 200) === 1) {
            Kunjungan::query()->where('tanggal', '<', now()->subDays(self::MASA_SIMPAN_HARI)->toDateString())->delete();
        }
    }

    /**
     * @return array{hari: int, minggu: int, bulan: int}
     */
    public static function ringkasan(): array
    {
        $hariIni = now()->toDateString();

        return Cache::remember('landing.kunjungan.'.$hariIni, self::DETIK_CACHE, function () use ($hariIni): array {
            return [
                'hari' => self::hitung($hariIni),
                'minggu' => self::hitung(now()->subDays(6)->toDateString()),
                'bulan' => self::hitung(now()->subDays(29)->toDateString()),
            ];
        });
    }

    public static function lupakan(): void
    {
        Cache::forget('landing.kunjungan.'.now()->toDateString());
    }

    // Pengunjung unik sejak tanggal tertentu sampai hari ini.
    private static function hitung(string $sejak): int
    {
        return Kunjungan::query()->where('tanggal', '>=', $sejak)->distinct()->count('kode');
    }
}
