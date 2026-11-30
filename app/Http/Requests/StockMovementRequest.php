<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id', 'prohibited_if:type,out'],
            'note' => ['nullable', 'string', 'max:255'],
            'moved_at' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'item_id' => 'barang',
            'type' => 'jenis mutasi',
            'quantity' => 'jumlah',
            'supplier_id' => 'pemasok',
            'note' => 'catatan',
            'moved_at' => 'tanggal mutasi',
        ];
    }
}
