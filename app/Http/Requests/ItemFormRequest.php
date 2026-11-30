<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('items', 'code')->ignore($this->route('item')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:20'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'location_id' => 'lokasi',
            'code' => 'kode barang',
            'name' => 'nama barang',
            'unit' => 'satuan',
            'min_stock' => 'stok minimum',
            'price' => 'harga',
            'description' => 'deskripsi',
            'is_active' => 'status aktif',
        ];
    }
}
