<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:subjects,name,' . $this->subject?->id,
            'sks' => 'required|integer|min:1|max:6',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama mata pelajaran harus diisi',
            'name.unique' => 'Nama mata pelajaran sudah terdaftar',
            'sks.required' => 'SKS harus diisi',
            'sks.integer' => 'SKS harus berupa angka',
            'sks.min' => 'SKS minimal 1',
            'sks.max' => 'SKS maksimal 6',
        ];
    }
}
