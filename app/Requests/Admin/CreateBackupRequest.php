<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateBackupRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'backup_type' => 'required|in:database,files',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'backup_type.in' => 'Tipe backup harus database atau files',
        ];
    }
}