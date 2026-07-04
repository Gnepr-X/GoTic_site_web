<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:150'],
            'service_id' => ['nullable', 'exists:services,id'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Le nom complet est obligatoire.',
            'email.required' => "L'email est obligatoire.",
            'email.email' => "Le format de l'email est invalide.",
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'message.required' => 'Veuillez décrire votre besoin.',
        ];
    }
}