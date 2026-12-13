@extends('layouts.admin')
@section('judul', $layanan->exists ? 'Ubah layanan' : 'Tambah layanan')

@php
    $jenisAwal = old('jenis', $layanan->jenis ?: 'telepon');
    $surel = $jenisAwal === 'surel';
@endphp

@section('isi')
    <x-judul-halaman :judul="$layanan->exists ? 'Ubah: '.$layanan->nama : 'Tambah layanan desa'">
        <x-tombol varian="kedua" :href="route('admin.profil.layanan.index')">Kembali ke daftar</x-tombol>
    </x-judul-halaman>

    <x-kartu>
        <form method="POST" action="{{ $layanan->exists ? route('admin.profil.layanan.update', $layanan) : route('admin.profil.layanan.store') }}" class="space-y-4">
            @csrf
            @if ($layanan->exists)
                @method('PUT')
            @endif

            <x-bidang nama="nama" label="Nama layanan" required maxlength="100" :value="old('nama', $layanan->nama)" bantuan="Contoh: Mobil Siaga, Pick Up Desa, Surel Pengaduan." />

            <div>
                <label for="jenis" class="mb-1 block font-bold">Jenis kontak</label>
                <select id="jenis" name="jenis" class="isian" required @error('jenis') aria-invalid="true" aria-describedby="jenis-galat" @enderror>
                    @foreach (\App\Models\Profil\Layanan::JENIS as $kode => $nama)
                        <option value="{{ $kode }}" @selected($jenisAwal === $kode)>{{ $nama }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-redup">Pilih nomor HP atau surel. Kolom di bawahnya menyesuaikan pilihan ini.</p>
                @error('jenis')
                    <p id="jenis-galat" class="mt-1 text-sm font-bold text-awas">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nilai" id="label-nilai" class="mb-1 block font-bold">{{ $surel ? 'Alamat surel (email)' : 'Nomor HP' }}</label>
                <input id="nilai" name="nilai" class="isian" required maxlength="{{ $surel ? 100 : 30 }}"
                    type="{{ $surel ? 'email' : 'text' }}" inputmode="{{ $surel ? 'email' : 'tel' }}"
                    value="{{ old('nilai', $layanan->nilai) }}"
                    @error('nilai') aria-invalid="true" aria-describedby="nilai-galat" @enderror>
                <p id="bantuan-nilai" class="mt-1 text-sm text-redup">{{ $surel ? 'Contoh: pengaduan@desalumeneng.id' : 'Contoh: 0812-3456-7890. Warga bisa langsung menelepon dengan sekali ketuk.' }}</p>
                @error('nilai')
                    <p id="nilai-galat" class="mt-1 text-sm font-bold text-awas">{{ $message }}</p>
                @enderror
            </div>

            <x-bidang nama="urutan" label="Urutan tampil" type="number" min="0" max="999" inputmode="numeric" :value="old('urutan', $layanan->urutan ?? 0)" bantuan="Angka kecil tampil lebih dulu. Bila sama, yang lebih dulu ditambahkan tampil di atas." class="max-w-xs" />

            <x-tombol>{{ $layanan->exists ? 'Simpan perubahan' : 'Tambahkan' }}</x-tombol>
        </form>
    </x-kartu>

    {{-- Skrip sebaris (bukan di resources/js) agar cukup git pull tanpa membangun ulang public/build.
         Tanpa JavaScript formulir tetap bisa dipakai: kolomnya hanya tidak berganti label saat jenis diubah. --}}
    <script>
        (function () {
            var jenis = document.getElementById('jenis');
            var isian = document.getElementById('nilai');
            var label = document.getElementById('label-nilai');
            var bantuan = document.getElementById('bantuan-nilai');
            if (!jenis || !isian) return;
            function sesuaikan() {
                var surel = jenis.value === 'surel';
                label.textContent = surel ? 'Alamat surel (email)' : 'Nomor HP';
                bantuan.textContent = surel ? 'Contoh: pengaduan@desalumeneng.id' : 'Contoh: 0812-3456-7890. Warga bisa langsung menelepon dengan sekali ketuk.';
                isian.type = surel ? 'email' : 'text';
                isian.setAttribute('inputmode', surel ? 'email' : 'tel');
                isian.maxLength = surel ? 100 : 30;
            }
            jenis.addEventListener('change', function () { isian.value = ''; sesuaikan(); });
        })();
    </script>
@endsection
