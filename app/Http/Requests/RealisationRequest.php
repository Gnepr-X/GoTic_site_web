<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RealisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'completion_date' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'order' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre du projet est obligatoire.',
            'project_url.url' => 'Le lien du projet doit être une URL valide (https://...).',
            'cover_image.image' => 'Le fichier doit être une image.',
            'cover_image.max' => "L'image ne doit pas dépasser 4 Mo.",
        ];
    }
}