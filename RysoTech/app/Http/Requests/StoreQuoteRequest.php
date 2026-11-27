<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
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
        'name'        => ['required', 'string', 'max:120'],
        'email'       => ['required', 'email', 'max:191'],
        'phone'       => ['required', 'string', 'max:30'],
        'company'     => ['nullable', 'string', 'max:150'],
        'service'     => ['nullable', 'string', 'max:150'],
        'description' => ['required', 'string', 'min:20', 'max:5000'],
        'budget'      => ['nullable', 'numeric', 'min:0', 'max:999999999'],
        'deadline'    => ['nullable', 'string', 'max:100'],
        'website'     => ['prohibited'],
    ];
}

public function messages(): array
{
    return [
        'name.required'        => 'Veuillez indiquer votre nom.',
        'email.required'       => 'Veuillez indiquer votre adresse email.',
        'email.email'          => 'Cette adresse email n\'est pas valide.',
        'phone.required'       => 'Veuillez indiquer un numéro de téléphone.',
        'description.required' => 'Veuillez décrire votre besoin.',
        'description.min'      => 'Décrivez votre besoin en quelques phrases (20 caractères minimum).',
        'budget.numeric'       => 'Le budget doit être un nombre (en FCFA).',
        'website.prohibited'   => 'Envoi refusé.',
    ];
}
}
