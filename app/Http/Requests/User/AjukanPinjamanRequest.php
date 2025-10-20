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
            'anggota_id' => 'required|exists:anggota,id',
            'jumlah_pinjaman' => 'required|numeric|min:100000|max:100000000',
            'bunga' => 'required|numeric|min:0|max:50',
            'tenor' => 'required|integer|min:1|max:120',
            'tujuan_pinjaman' => 'required|string|max:255',
            'penjamin' => 'required|string|max:255',
            'kontak_penjamin' => 'required|string|max:20',
            'catatan_admin' => 'nullable|string|max:1000',
            'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'anggota_id.required' => 'Anggota harus dipilih.',
            'anggota_id.exists' => 'Anggota tidak ditemukan.',
            'jumlah_pinjaman.required' => 'Jumlah pinjaman harus diisi.',
            'jumlah_pinjaman.numeric' => 'Jumlah pinjaman harus berupa angka.',
            'jumlah_pinjaman.min' => 'Jumlah pinjaman minimal Rp 100.000.',
            'jumlah_pinjaman.max' => 'Jumlah pinjaman maksimal Rp 100.000.000.',
            'bunga.required' => 'Bunga harus diisi.',
            'bunga.numeric' => 'Bunga harus berupa angka.',
            'bunga.min' => 'Bunga minimal 0%.',
            'bunga.max' => 'Bunga maksimal 50%.',
            'tenor.required' => 'Tenor harus diisi.',
            'tenor.integer' => 'Tenor harus berupa bilangan bulat.',
            'tenor.min' => 'Tenor minimal 1 bulan.',
            'tenor.max' => 'Tenor maksimal 120 bulan.',
            'tujuan_pinjaman.required' => 'Tujuan pinjaman harus diisi.',
            'tujuan_pinjaman.string' => 'Tujuan pinjaman harus berupa teks.',
            'tujuan_pinjaman.max' => 'Tujuan pinjaman maksimal 255 karakter.',
            'penjamin.required' => 'Penjamin harus diisi.',
            'penjamin.string' => 'Penjamin harus berupa teks.',
            'penjamin.max' => 'Penjamin maksimal 255 karakter.',
            'kontak_penjamin.required' => 'Kontak penjamin harus diisi.',
            'kontak_penjamin.string' => 'Kontak penjamin harus berupa teks.',
            'kontak_penjamin.max' => 'Kontak penjamin maksimal 20 karakter.',
            'catatan_admin.string' => 'Catatan admin harus berupa teks.',
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
            'dokumen_pendukung.file' => 'Dokumen pendukung harus berupa file.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, JPEG, atau PNG.',
            'dokumen_pendukung.max' => 'Dokumen pendukung maksimal 2MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'anggota_id' => 'anggota',
            'jumlah_pinjaman' => 'jumlah pinjaman',
            'tujuan_pinjaman' => 'tujuan pinjaman',
            'penjamin' => 'penjamin',
            'kontak_penjamin' => 'kontak penjamin',
            'catatan_admin' => 'catatan admin',
            'dokumen_pendukung' => 'dokumen pendukung',
        ];
    }
}
