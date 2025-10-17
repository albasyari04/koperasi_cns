<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnggotaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'nik' => 'required|string|size:16|unique:anggota,nik',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'status_perkawinan' => 'required|in:belum_menikah,menikah,cerai',
            'pekerjaan' => 'required|string|max:100',
            'alamat_ktp' => 'required|string',
            'alamat_domisili' => 'nullable|string',
            'nama_ibu_kandung' => 'required|string|max:255',
            'referensi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'nik.unique' => 'NIK sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ];
    }
}