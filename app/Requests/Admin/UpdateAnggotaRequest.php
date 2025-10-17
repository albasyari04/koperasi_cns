<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnggotaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $anggotaId = $this->route('anggota')->id;

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($this->route('anggota')->user_id)
            ],
            'password' => 'nullable|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'nik' => [
                'required',
                'string',
                'size:16',
                Rule::unique('anggota')->ignore($anggotaId)
            ],
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'status_perkawinan' => 'required|in:belum_menikah,menikah,cerai',
            'pekerjaan' => 'required|string|max:100',
            'alamat_ktp' => 'required|string',
            'alamat_domisili' => 'nullable|string',
            'nama_ibu_kandung' => 'required|string|max:255',
            'referensi' => 'nullable|string|max:255',
            'status_anggota' => 'required|in:aktif,non-aktif,ditangguhkan',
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