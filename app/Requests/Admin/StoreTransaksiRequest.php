<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransaksiRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'kategori_transaksi_id' => 'required|exists:kategori_transaksi,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'jumlah' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
            'keterangan' => 'required|string|max:500',
            'metode_bayar' => 'required|in:tunai,transfer,cek',
            'penerima' => 'required_if:jenis,pengeluaran|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'jumlah.min' => 'Jumlah transaksi minimal Rp 1.000',
            'penerima.required_if' => 'Field penerima wajib diisi untuk transaksi pengeluaran',
            'jenis.in' => 'Jenis transaksi harus pemasukan atau pengeluaran',
        ];
    }

    public function attributes()
    {
        return [
            'kategori_transaksi_id' => 'kategori transaksi',
        ];
    }
}