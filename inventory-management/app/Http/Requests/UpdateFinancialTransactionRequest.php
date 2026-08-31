<?php

namespace App\Http\Requests;

use App\Models\FinancialTransaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFinancialTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('transaction')) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'finance_category_id' => ['required', 'exists:finance_categories,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', Rule::in([
                FinancialTransaction::PAYMENT_CASH,
                FinancialTransaction::PAYMENT_BANK,
                FinancialTransaction::PAYMENT_MOBILE,
                FinancialTransaction::PAYMENT_OTHER,
            ])],
            'attachment' => ['nullable', 'file', 'max:2048', 'mimes:pdf,jpg,jpeg,png,gif,webp,bmp,svg,avif,tif,tiff,doc,docx,xls,xlsx'],
        ];
    }
}
