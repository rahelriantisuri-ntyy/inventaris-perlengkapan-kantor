<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('locations', 'code')->ignore($this->route('location')),
            ],
            'name' => ['required', 'string', 'max:100'],
            'building' => ['required', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'kode lokasi',
            'name' => 'nama lokasi',
            'building' => 'gedung',
            'floor' => 'lantai',
            'description' => 'deskripsi',
        ];
    }
}
