<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportDosenRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Pastikan user diizinkan untuk import
    }

    public function rules()
    {
        return [
            'file' => 'required|file|mimes:xlsx,csv', // Validasi file Excel/CSV
        ];
    }
}
