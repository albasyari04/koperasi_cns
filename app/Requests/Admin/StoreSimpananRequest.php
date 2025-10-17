<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSimpananRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'anggota_id' => 'required|exists:anggota,id',
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:5000',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
            'metode_bayar' => 'required|in:tunai,transfer,langsung',
        ];
    }

    public function messages()
    {
        return [
            'jumlah.min' => 'Jumlah simpanan minimal Rp 5.000',
            'jenis_simpanan.in' => 'Jenis simpanan harus pokok, wajib, atau sukarela',
        ];
    }

    public function attributes()
    {
        return [
            'anggota_id' => 'anggota',
            'jenis_simpanan' => 'jenis simpanan',
        ];
    }
}