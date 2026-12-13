<?php

namespace Tests\Feature\Profil\Admin;

use App\Models\Profil\Layanan;
use App\Models\Profil\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_menu_layanan_desa_ada_tepat_di_bawah_lembaga_desa(): void
    {
        $this->get(route('admin.profil.layanan.index'))
            ->assertOk()
            ->assertSeeInOrder(['Lembaga desa', 'Layanan desa'])
            ->assertSee('Belum ada layanan');
    }

    public function test_formulir_memberi_pilihan_jenis_nomor_hp_atau_surel(): void
    {
        $this->get(route('admin.profil.layanan.create'))
            ->assertOk()
            ->assertSee('Nama layanan')
            ->assertSee('Jenis kontak')
            ->assertSee('Nomor HP / telepon')
            ->assertSee('Surel (email)')
            ->assertSee('name="nilai"', false);
    }

    public function test_nomor_dan_surel_baru_tampil_tepat_di_bawah_kontak_kantor_desa(): void
    {
        Pengaturan::simpan(['telepon' => '089668079213', 'email' => 'mbaksarapeduli@gmail.com', 'jam_pelayanan' => 'Senin-Kamis: 08.00-15.00 WIB']);

        $this->post(route('admin.profil.layanan.store'), ['nama' => 'Mobil Siaga', 'jenis' => 'telepon', 'nilai' => '0812-3456-7890', 'urutan' => '0'])
            ->assertRedirect(route('admin.profil.layanan.index'))
            ->assertSessionHas('sukses');
        $this->post(route('admin.profil.layanan.store'), ['nama' => 'Surel Pengaduan', 'jenis' => 'surel', 'nilai' => 'pengaduan@desa.id'])
            ->assertRedirect(route('admin.profil.layanan.index'));

        $this->get(route('profil.index'))
            ->assertOk()
            ->assertSeeInOrder(['Telepon kantor desa', '089668079213', 'Mobil Siaga', '0812-3456-7890', 'mbaksarapeduli@gmail.com', 'Surel Pengaduan', 'pengaduan@desa.id', 'Jam pelayanan'], false)
            ->assertSee('href="tel:081234567890"', false)
            ->assertSee('href="mailto:pengaduan@desa.id"', false);
    }

    public function test_beberapa_nomor_tampil_berurutan_sesuai_urutan_lalu_waktu_tambah(): void
    {
        Pengaturan::simpan(['telepon' => '0211111']);
        Layanan::query()->create(['nama' => 'Pick Up Desa', 'jenis' => 'telepon', 'nilai' => '0812000002', 'urutan' => 5]);
        Layanan::query()->create(['nama' => 'Ambulans Desa', 'jenis' => 'telepon', 'nilai' => '0812000001', 'urutan' => 1]);
        Layanan::query()->create(['nama' => 'Mobil Siaga', 'jenis' => 'telepon', 'nilai' => '0812000003', 'urutan' => 1]);

        $this->get(route('profil.index'))->assertSeeInOrder(['Ambulans Desa', 'Mobil Siaga', 'Pick Up Desa'], false);
    }

    public function test_bagian_pelayanan_warga_tampil_walau_kontak_kantor_belum_diisi(): void
    {
        Layanan::query()->create(['nama' => 'Mobil Siaga', 'jenis' => 'telepon', 'nilai' => '0812345678']);

        $this->get(route('profil.index'))->assertOk()->assertSee('Pelayanan warga')->assertSee('Mobil Siaga');
    }

    public function test_isian_ditolak_bila_tidak_cocok_dengan_jenisnya(): void
    {
        $dasar = ['nama' => 'Mobil Siaga'];

        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'telepon', 'nilai' => 'bukan nomor'])->assertSessionHasErrors('nilai');
        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'telepon', 'nilai' => '12'])->assertSessionHasErrors('nilai');
        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'telepon', 'nilai' => 'a@b.id'])->assertSessionHasErrors('nilai');
        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'surel', 'nilai' => '0812345678'])->assertSessionHasErrors('nilai');
        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'surel', 'nilai' => 'tanpa-at.id'])->assertSessionHasErrors('nilai');
        $this->post(route('admin.profil.layanan.store'), $dasar + ['jenis' => 'wa', 'nilai' => '0812345678'])->assertSessionHasErrors('jenis');
        $this->post(route('admin.profil.layanan.store'), ['jenis' => 'telepon', 'nilai' => '0812345678'])->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('profil_layanan', 0);
    }

    public function test_ubah_dan_hapus_layanan(): void
    {
        $layanan = Layanan::query()->create(['nama' => 'Mobil Siaga', 'jenis' => 'telepon', 'nilai' => '0812345678']);

        $this->get(route('admin.profil.layanan.edit', $layanan))->assertOk()->assertSee('value="0812345678"', false);

        $this->put(route('admin.profil.layanan.update', $layanan), ['nama' => 'Mobil Siaga Desa', 'jenis' => 'surel', 'nilai' => 'siaga@desa.id'])
            ->assertRedirect(route('admin.profil.layanan.index'));

        $layanan->refresh();
        $this->assertSame('Mobil Siaga Desa', $layanan->nama);
        $this->assertSame('surel', $layanan->jenis);
        $this->assertSame('siaga@desa.id', $layanan->nilai);
        $this->assertSame(0, $layanan->urutan);

        $this->get(route('admin.profil.layanan.index'))->assertOk()->assertSee('Mobil Siaga Desa')->assertSee('siaga@desa.id');

        $this->delete(route('admin.profil.layanan.destroy', $layanan))->assertRedirect(route('admin.profil.layanan.index'));
        $this->assertDatabaseCount('profil_layanan', 0);
    }

    public function test_isian_surel_aneh_tidak_menjadi_tautan_berbahaya(): void
    {
        Layanan::query()->create(['nama' => 'Aneh', 'jenis' => 'surel', 'nilai' => 'javascript:alert(1)']);

        $this->get(route('profil.index'))->assertOk()->assertDontSee('javascript:alert', false);
    }
}
