<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAlumniRequest extends FormRequest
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
            'email'       => [
                'required','email',
                Rule::unique('alumni','email')->ignore($this->route('alumni'))
            ],
            'pekerjaan'   => 'nullable|string|max:255',
            'fakultas_id' => 'required|exists:fakultas,id',
        ];
    }
}