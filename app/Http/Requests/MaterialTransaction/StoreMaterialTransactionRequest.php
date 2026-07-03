<?php

namespace App\Http\Requests\MaterialTransaction;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialTransactionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'material_id' => ['required', 'integer','exists:materials,id'],
            'quantity' => ['required', 'numeric', 'decimal:0,2'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today', 'date_format:Y-m-d'],
        ];
    }
}
