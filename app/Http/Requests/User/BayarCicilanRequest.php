<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class BayarCicilanRequest extends FormRequest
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
            'angsuran_id' => 'required|exists:angsuran,id',
            'metode_bayar' => 'required|in:tunai,transfer,cek,debit,kredit',
            'keterangan' => 'nullable|string|max:500',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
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
            'angsuran_id.required' => 'Angsuran harus dipilih.',
            'angsuran_id.exists' => 'Angsuran tidak ditemukan.',
            'metode_bayar.required' => 'Metode pembayaran harus dipilih.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
            'bukti_bayar.file' => 'Bukti bayar harus berupa file.',
            'bukti_bayar.mimes' => 'Bukti bayar harus berformat JPG, JPEG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Bukti bayar maksimal 2MB.',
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
            'angsuran_id' => 'angsuran',
            'metode_bayar' => 'metode pembayaran',
            'keterangan' => 'keterangan',
            'bukti_bayar' => 'bukti bayar',
        ];
    }
}
