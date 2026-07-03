<?php

namespace App\Http\Requests\MaterialTransaction;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterialTransactionRequest extends FormRequest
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
            'material_id' => ['integer','exists:materials,id'],
            'quantity' => ['numeric', 'decimal:0,2'],
            'transaction_date' => ['date', 'before_or_equal:today', 'date_format:Y-m-d'],
        ];
    }
}
