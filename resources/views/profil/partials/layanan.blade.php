{{-- Kontak tambahan dari menu admin "Layanan desa" (mobil siaga, pick up, surel layanan, dst.).
     Variabel: $daftar (kumpulan Layanan), $ikon ('telepon' atau 'surel').
     Tampilannya sama dengan telepon dan surel kantor desa di atasnya; judul kecilnya memakai nama layanan. --}}
@foreach ($daftar as $l)
    @continue(! $l->tautan())
    <li>
        <a href="{{ $l->tautan() }}" @class(['flex min-h-14 items-center gap-3 rounded-xl bg-white/10 px-4 py-2 font-bold transition-colors duration-200 hover:bg-white/20 focus-visible:outline-white', 'break-all' => $ikon === 'surel'])>
            <x-ikon :nama="$ikon" class="size-5 shrink-0" />
            <span><span class="block text-xs font-normal text-white/70">{{ $l->nama }}</span>{{ $l->nilai }}</span>
        </a>
    </li>
@endforeach
