<?php

namespace App\Http\Requests\Public;

use App\Services\CartService;
use Illuminate\Foundation\Http\FormRequest;

class AddCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'min:1'],
            'product_format_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.CartService::MAX_QUANTITY],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_format_id.required' => 'Veuillez sélectionner un format.',
            'quantity.required' => 'Veuillez indiquer une quantité.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité minimale est de 1.',
            'quantity.max' => 'La quantité maximale autorisée est de '.CartService::MAX_QUANTITY.'.',
        ];
    }
}
