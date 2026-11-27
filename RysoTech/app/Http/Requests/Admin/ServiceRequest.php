<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
 use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
public function authorize(): bool
{
    return true; // l'accès est déjà protégé par le middleware auth
}

protected function prepareForValidation(): void
{
    $this->merge([
        // slug généré à partir du titre s'il est laissé vide
        'slug'         => Str::slug($this->input('slug') ?: $this->input('title', '')),
        'is_published' => $this->boolean('is_published'),
    ]);
}

public function rules(): array
{
    return [
        'title'        => ['required', 'string', 'max:150'],
        'slug'         => ['required', 'string', 'max:180',
                           Rule::unique('services', 'slug')->ignore($this->route('service'))],
        'description'  => ['required', 'string', 'max:5000'],
        'icon'         => ['nullable', 'string', 'max:100'],
        'is_published' => ['boolean'],
    ];
}

public function messages(): array
{
    return [
        'title.required'       => 'Le titre est obligatoire.',
        'slug.unique'          => 'Ce slug est déjà utilisé par un autre service.',
        'slug.required'        => 'Le slug ne peut pas être vide.',
        'description.required' => 'La description est obligatoire.',
    ];
}
}
