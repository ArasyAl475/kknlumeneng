@extends('layouts.admin')
@section('judul', 'Layanan desa')
@push('skrip')
    @vite('resources/js/profil/admin.js')
@endpush

@section('isi')
    <x-judul-halaman judul="Layanan desa" keterangan="Nomor HP dan surel tambahan, misalnya Mobil Siaga atau Pick Up. Tampil di bagian Pelayanan warga pada halaman Profil Desa.">
        <x-tombol varian="kedua" :href="route('profil.index').'#judul-kontak'" target="_blank" rel="noopener">Lihat di situs</x-tombol>
        <x-tombol :href="route('admin.profil.layanan.create')">Tambah layanan</x-tombol>
    </x-judul-halaman>

    <x-kartu>
        <p class="mb-4 text-sm text-redup">Nomor HP baru tampil tepat di bawah telepon kantor desa, dan surel baru tepat di bawah surel kantor desa. Telepon dan surel kantor desa sendiri diganti di menu <a href="{{ route('admin.profil.kontak.edit') }}" class="font-bold underline">Kontak kantor desa</a>.</p>

        @if ($layanan->isEmpty())
            <p class="text-redup">Belum ada layanan. Tekan <span class="font-bold">Tambah layanan</span> untuk menambahkan.</p>
        @endif
        <ul class="divide-y divide-garis-halus" data-paginasi="10">
            @foreach ($layanan as $l)
                <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                    <div class="flex min-w-0 flex-1 basis-56 items-center gap-3">
                        <span class="flex min-w-12 shrink-0 items-center justify-center rounded-xl bg-kopi/10 px-2 py-2.5 text-sm font-bold text-kopi" aria-hidden="true">{{ $l->jenis === 'surel' ? 'Surel' : 'HP' }}</span>
                        <div class="min-w-0">
                            <p class="font-bold">{{ $l->nama }}</p>
                            <p class="text-sm text-redup break-all">{{ $l->nilai }} · {{ $l->labelJenis() }} · urutan {{ $l->urutan }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-tombol varian="kedua" :href="route('admin.profil.layanan.edit', $l)" aria-label="Ubah {{ $l->nama }}">Ubah</x-tombol>
                        <form method="POST" action="{{ route('admin.profil.layanan.destroy', $l) }}" data-konfirmasi="Hapus layanan {{ $l->nama }}? Ini tidak bisa dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <x-tombol varian="kedua" aria-label="Hapus {{ $l->nama }}">Hapus</x-tombol>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </x-kartu>
@endsection
