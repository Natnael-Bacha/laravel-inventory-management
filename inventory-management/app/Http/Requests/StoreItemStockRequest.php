<?php

namespace App\Http\Requests;

use App\Models\ItemStock;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemStockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', ItemStock::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'qr_code' => ['required', 'string', 'max:255', 'unique:item_stock,qr_code'],
            'amount' => ['required', 'numeric', 'min:1'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'received_date' => ['nullable', 'date'],
            'received_by' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['in_stock', 'sold_out', 'damaged'])],
        ];
    }
}
