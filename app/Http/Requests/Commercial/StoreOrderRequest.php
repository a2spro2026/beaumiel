<?php

namespace App\Http\Requests\Commercial;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === User::ROLE_COMMERCIAL
            && $this->user()->isActive();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $commercialId = $this->user()->id;

        return [
            'client_mode' => ['required', Rule::in(['existing', 'new'])],
            'client_id' => [
                'nullable',
                'required_if:client_mode,existing',
                Rule::exists('clients', 'id')->where(fn ($query) => $query
                    ->where('commercial_id', $commercialId)
                    ->where('status', 'actif')
                    ->whereNull('deleted_at')),
            ],
            'new_client_name' => ['nullable', 'required_if:client_mode,new', 'string', 'max:255'],
            'new_client_phone' => ['nullable', 'required_if:client_mode,new', 'string', 'max:30'],
            'new_client_email' => ['nullable', 'email', 'max:255'],
            'new_client_city' => ['nullable', 'string', 'max:255'],
            'new_client_address' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_format_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('product_formats', 'id')->where(fn ($query) => $query
                    ->where('status', 'actif')
                    ->where('is_available', true)
                    ->whereNull('deleted_at')),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'discount_total' => ['nullable', 'numeric', 'min:0'],
            'delivery_name' => ['nullable', 'string', 'max:255'],
            'delivery_phone' => ['nullable', 'string', 'max:30'],
            'delivery_city' => ['nullable', 'string', 'max:255'],
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'delivery_notes' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'client_id.required_if' => 'Sélectionnez un client.',
            'client_id.exists' => 'Ce client ne vous est pas accessible.',
            'new_client_name.required_if' => 'Le nom du nouveau client est obligatoire.',
            'new_client_phone.required_if' => 'Le téléphone du nouveau client est obligatoire.',
            'items.required' => 'Ajoutez au moins un produit.',
            'items.min' => 'Ajoutez au moins un produit.',
            'items.*.product_format_id.exists' => 'Un format sélectionné est indisponible.',
            'items.*.product_format_id.distinct' => 'Un format ne peut apparaître qu’une seule fois.',
            'items.*.quantity.min' => 'La quantité doit être supérieure à zéro.',
        ];
    }
}
