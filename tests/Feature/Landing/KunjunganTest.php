<?php

namespace Tests\Feature\Landing;

use App\Models\User;
use App\Services\Landing\StatistikKunjungan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 Chrome/120 Mobile Safari/537.36';

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function buka(string $ip, string $url = '/', string $browser = self::BROWSER)
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])->withHeader('User-Agent', $browser)->get($url);
    }

    public function test_satu_pengunjung_yang_membuka_banyak_halaman_terhitung_satu(): void
    {
        $this->buka('10.0.0.1', '/')->assertOk();
        $this->buka('10.0.0.1', '/profil')->assertOk();
        $this->buka('10.0.0.2', '/')->assertOk();

        $this->assertDatabaseCount('landing_kunjungan', 2);
    }

    public function test_alamat_ip_tidak_disimpan(): void
    {
        $this->buka('10.9.8.7')->assertOk();

        $kode = DB::table('landing_kunjungan')->value('kode');
        $this->assertSame(64, strlen($kode));
        $this->assertStringNotContainsString('10.9.8.7', $kode);
        $this->assertSame(StatistikKunjungan::kode('10.9.8.7', self::BROWSER), $kode);
    }

    public function test_robot_admin_halaman_galat_dan_halaman_masuk_tidak_dihitung(): void
    {
        $this->buka('10.0.0.1', '/', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')->assertOk();
        $this->buka('10.0.0.2', '/tidak-ada')->assertNotFound();
        $this->buka('10.0.0.3', '/masuk')->assertOk();
        $this->assertDatabaseCount('landing_kunjungan', 0);

        $this->actingAs(User::factory()->admin()->create());
        $this->buka('10.0.0.4', '/')->assertOk();
        $this->buka('10.0.0.4', '/admin');
        $this->assertDatabaseCount('landing_kunjungan', 0);
    }

    public function test_ringkasan_hari_ini_7_hari_dan_30_hari_menghitung_orang_unik(): void
    {
        Carbon::setTestNow('2026-12-13 10:00:00');
        $tanggal = fn (int $hariLalu) => Carbon::now()->subDays($hariLalu)->toDateString();

        DB::table('landing_kunjungan')->insert([
            ['tanggal' => $tanggal(0), 'kode' => 'A'],
            ['tanggal' => $tanggal(0), 'kode' => 'B'],
            ['tanggal' => $tanggal(3), 'kode' => 'B'], // B sama dengan hari ini: tetap satu orang
            ['tanggal' => $tanggal(3), 'kode' => 'C'],
            ['tanggal' => $tanggal(7), 'kode' => 'G'], // di luar 7 hari, masih dalam 30 hari
            ['tanggal' => $tanggal(29), 'kode' => 'H'], // batas terakhir 30 hari
            ['tanggal' => $tanggal(30), 'kode' => 'I'], // di luar 30 hari
        ]);
        StatistikKunjungan::lupakan();

        $this->assertSame(['hari' => 2, 'minggu' => 3, 'bulan' => 5], StatistikKunjungan::ringkasan());
    }

    public function test_footer_menampilkan_tiga_hitungan_pengunjung(): void
    {
        DB::table('landing_kunjungan')->insert(['tanggal' => now()->toDateString(), 'kode' => 'A']);
        StatistikKunjungan::lupakan();

        $this->buka('10.0.0.1')
            ->assertOk()
            ->assertSeeInOrder(['Pengunjung:', 'hari ini', '7 hari', '30 hari'], false);
    }
}
