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
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_bayar' => 'required|in:transfer,cash,cek',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'keterangan' => 'nullable|string|max:500',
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
            'angsuran_id.required' => 'ID angsuran wajib diisi.',
            'angsuran_id.exists' => 'Angsuran tidak ditemukan.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.numeric' => 'Jumlah bayar harus berupa angka.',
            'jumlah_bayar.min' => 'Jumlah bayar minimal 0.',
            'metode_bayar.required' => 'Metode bayar wajib diisi.',
            'metode_bayar.in' => 'Metode bayar harus transfer, cash, atau cek.',
            'bukti_bayar.file' => 'Bukti bayar harus berupa file.',
            'bukti_bayar.mimes' => 'Bukti bayar harus berformat JPG, JPEG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Bukti bayar maksimal 2MB.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 500 karakter.',
        ];
    }
}
