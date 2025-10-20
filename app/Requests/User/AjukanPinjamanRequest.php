<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class AjukanPinjamanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jumlah_pinjaman' => 'required|numeric|min:100000|max:50000000',
            'bunga' => 'required|numeric|min:1|max:10',
            'tenor' => 'required|integer|min:6|max:60',
            'tujuan_pinjaman' => 'required|string|max:500',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'penjamin' => 'nullable|string|max:255',
            'kontak_penjamin' => 'nullable|string|max:20',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jumlah_pinjaman.required' => 'Jumlah pinjaman wajib diisi.',
            'jumlah_pinjaman.numeric' => 'Jumlah pinjaman harus berupa angka.',
            'jumlah_pinjaman.min' => 'Jumlah pinjaman minimal Rp 100.000.',
            'jumlah_pinjaman.max' => 'Jumlah pinjaman maksimal Rp 50.000.000.',
            'bunga.required' => 'Bunga wajib diisi.',
            'bunga.numeric' => 'Bunga harus berupa angka.',
            'bunga.min' => 'Bunga minimal 1%.',
            'bunga.max' => 'Bunga maksimal 10%.',
            'tenor.required' => 'Tenor wajib diisi.',
            'tenor.integer' => 'Tenor harus berupa bilangan bulat.',
            'tenor.min' => 'Tenor minimal 6 bulan.',
            'tenor.max' => 'Tenor maksimal 60 bulan.',
            'tujuan_pinjaman.required' => 'Tujuan pinjaman wajib diisi.',
            'tujuan_pinjaman.string' => 'Tujuan pinjaman harus berupa teks.',
            'tujuan_pinjaman.max' => 'Tujuan pinjaman maksimal 500 karakter.',
            'dokumen_pendukung.file' => 'Dokumen pendukung harus berupa file.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, JPEG, atau PNG.',
            'dokumen_pendukung.max' => 'Dokumen pendukung maksimal 2MB.',
            'penjamin.string' => 'Nama penjamin harus berupa teks.',
            'penjamin.max' => 'Nama penjamin maksimal 255 karakter.',
            'kontak_penjamin.string' => 'Kontak penjamin harus berupa teks.',
            'kontak_penjamin.max' => 'Kontak penjamin maksimal 20 karakter.',
        ];
    }
}
