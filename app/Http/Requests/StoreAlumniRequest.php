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
            'nama'             => 'required|string|max:255',
            'angkatan'         => 'required|digits:4|integer|min:1900|max:2100',
            'email'            => 'required|email|unique:alumni,email',
            'pekerjaan'        => 'nullable|string|max:255',
            'fakultas_id'      => 'required|exists:fakultas,id',

            'status'           => 'required|in:Bekerja,Wirausaha,Melanjutkan Studi,Belum Bekerja',
            'perusahaan'       => 'nullable|string|max:255',
            'jabatan'          => 'nullable|string|max:255',
            'bidang_pekerjaan' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'   => 'Nama wajib diisi',
            'angkatan.digits' => 'Angkatan harus terdiri dari 4 digit angka',
'angkatan.integer' => 'Angkatan harus berupa angka',
'angkatan.min' => 'Angkatan tidak boleh kurang dari 1900',
'angkatan.max' => 'Angkatan tidak boleh lebih dari 2100',
            'status.required' => 'Status setelah lulus wajib dipilih',
            'status.in'       => 'Status alumni tidak valid',
        ];
    }
}