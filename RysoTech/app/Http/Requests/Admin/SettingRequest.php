<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
   public function authorize(): bool
{
    return true;
}

public function rules(): array
{
    return [
        'site_name'          => ['required', 'string', 'max:100'],
        'site_tagline'       => ['nullable', 'string', 'max:255'],
        'contact_email'      => ['nullable', 'email', 'max:191'],
        'contact_phone'      => ['nullable', 'string', 'max:30'],
        'whatsapp'           => ['nullable', 'string', 'max:30'],
        'address'            => ['nullable', 'string', 'max:255'],
        'facebook_url'       => ['nullable', 'url', 'max:255'],
        'linkedin_url'       => ['nullable', 'url', 'max:255'],
        'about_presentation' => ['nullable', 'string', 'max:5000'],
        'about_approach'     => ['nullable', 'string', 'max:5000'],
        'about_values'       => ['nullable', 'string', 'max:2000'],
        'about_skills'       => ['nullable', 'string', 'max:2000'],
    ];
}

public function messages(): array
{
    return [
        'site_name.required'    => 'Le nom du site est obligatoire.',
        'contact_email.email'   => 'L\'email de contact n\'est pas valide.',
        'facebook_url.url'      => 'Le lien Facebook doit être une adresse valide (https://...).',
        'linkedin_url.url'      => 'Le lien LinkedIn doit être une adresse valide (https://...).',
    ];
}
}
