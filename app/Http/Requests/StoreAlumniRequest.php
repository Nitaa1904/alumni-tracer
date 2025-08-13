<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlumniRequest extends FormRequest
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
            'nama'        => 'required|string|max:255',
            'angkatan'    => 'required|string|min:4|max:10',
            'email'       => 'required|email|unique:alumni,email',
            'pekerjaan'   => 'nullable|string|max:255',
            'fakultas_id' => 'required|exists:fakultas,id',
        ];
    }
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi',
            'angkatan.min'  => 'Angkatan minimal 4 karakter',
        ];
    }
}