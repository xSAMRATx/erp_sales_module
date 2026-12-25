<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'distinct', 'exists:products,id'],
            'quantity' => ['required', 'array'],
            'quantity.*' => ['required', 'integer', 'min:1'],
            'discount' => ['nullable', 'array'],
            'discount.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sale_date' => ['required', 'date', ...($this->isMethod('post') ? ['after_or_equal:today'] : [])],
        ];
    }

    public function attributes(): array
    {
        return ['customer_id' => 'customer', 'product_id' => 'product'];
    }
}
