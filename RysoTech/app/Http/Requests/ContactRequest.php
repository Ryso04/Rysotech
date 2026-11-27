<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
{
    return true; // formulaire public
}

public function rules(): array
{
    return [
        'name'    => ['required', 'string', 'max:120'],
        'email'   => ['required', 'email', 'max:191'],
        'phone'   => ['nullable', 'string', 'max:30'],
        'subject' => ['required', 'string', 'max:180'],
        'message' => ['required', 'string', 'min:10', 'max:5000'],
        'website' => ['prohibited'], // champ piège anti-robots
    ];
}

public function messages(): array
{
    return [
        'name.required'    => 'Veuillez indiquer votre nom.',
        'email.required'   => 'Veuillez indiquer votre adresse email.',
        'email.email'      => 'Cette adresse email n\'est pas valide.',
        'subject.required' => 'Veuillez indiquer un sujet.',
        'message.required' => 'Veuillez écrire votre message.',
        'message.min'      => 'Votre message est trop court (10 caractères minimum).',
        'website.prohibited' => 'Envoi refusé.',
    ];
}
}