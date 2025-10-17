<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePinjamanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'anggota_id' => 'required|exists:anggota,id',
            'jumlah_pinjaman' => 'required|numeric|min:100000|max:100000000',
            'bunga' => 'required|numeric|min:0.5|max:20',
            'tenor' => 'required|integer|min:1|max:36',
            'tujuan_pinjaman' => 'required|string|max:500',
            'catatan_admin' => 'nullable|string',
            'penjamin' => 'required|string|max:255',
            'kontak_penjamin' => 'required|string|max:20',
        ];
    }

    public function messages()
    {
        return [
            'jumlah_pinjaman.min' => 'Jumlah pinjaman minimal Rp 100.000',
            'jumlah_pinjaman.max' => 'Jumlah pinjaman maksimal Rp 100.000.000',
            'bunga.min' => 'Bunga minimal 0.5%',
            'bunga.max' => 'Bunga maksimal 20%',
            'tenor.min' => 'Tenor minimal 1 bulan',
            'tenor.max' => 'Tenor maksimal 36 bulan',
        ];
    }

    public function attributes()
    {
        return [
            'anggota_id' => 'anggota',
            'jumlah_pinjaman' => 'jumlah pinjaman',
        ];
    }
}