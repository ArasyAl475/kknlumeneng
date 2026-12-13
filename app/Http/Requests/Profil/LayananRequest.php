<?php

namespace App\Http\Requests\Profil;

use App\Models\Profil\Layanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LayananRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(array_keys(Layanan::JENIS))],
            // Aturan isian mengikuti jenisnya: nomor HP berbeda dengan surel.
            'nilai' => $this->input('jenis') === Layanan::SUREL
                ? ['required', 'email', 'max:100']
                : ['required', 'string', 'max:30', 'regex:/^(?=(?:\D*\d){5,})[0-9+()\-\s]+$/'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.regex' => 'Nomor hanya boleh berisi angka, spasi, tanda +, -, dan tanda kurung, dengan minimal 5 angka.',
            'nilai.email' => 'Alamat surel belum benar. Contoh: layanan@desa.id.',
            'jenis.in' => 'Pilih salah satu: nomor HP atau surel.',
            '*.integer' => ':Attribute harus berupa angka bulat, tanpa huruf.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama layanan',
            'jenis' => 'jenis kontak',
            'nilai' => $this->input('jenis') === Layanan::SUREL ? 'alamat surel' : 'nomor HP',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function dataLayanan(): array
    {
        $data = $this->validated();
        $data['nilai'] = trim($data['nilai']);
        $data['urutan'] = (int) ($data['urutan'] ?? 0);

        return $data;
    }
}
