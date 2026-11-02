<?php

namespace App\Http\Requests\Product;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexRequest extends FormRequest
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
            'is_discounts' => 'boolean',
        ];
    }

    public function prepareForValidation(): void{
        $this->merge([
            'is_discounts' => filter_var($this->is_discounts, FILTER_VALIDATE_BOOLEAN),
        ]);
    }
}
