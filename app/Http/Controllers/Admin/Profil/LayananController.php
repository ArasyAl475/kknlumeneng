<?php

namespace App\Http\Controllers\Admin\Profil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profil\LayananRequest;
use App\Models\Profil\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        return view('admin.profil.layanan.index', ['layanan' => Layanan::query()->urut()->get()]);
    }

    public function create(): View
    {
        return view('admin.profil.layanan.form', ['layanan' => new Layanan]);
    }

    public function store(LayananRequest $request): RedirectResponse
    {
        $layanan = Layanan::query()->create($request->dataLayanan());

        return to_route('admin.profil.layanan.index')->with('sukses', "Layanan {$layanan->nama} ditambahkan.");
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.profil.layanan.form', ['layanan' => $layanan]);
    }

    public function update(LayananRequest $request, Layanan $layanan): RedirectResponse
    {
        $layanan->update($request->dataLayanan());

        return to_route('admin.profil.layanan.index')->with('sukses', "Layanan {$layanan->nama} diperbarui.");
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();

        return to_route('admin.profil.layanan.index')->with('sukses', "Layanan {$layanan->nama} dihapus.");
    }
}
