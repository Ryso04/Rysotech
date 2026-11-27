<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
public function authorize(): bool
{
    return true;
}

protected function prepareForValidation(): void
{
    $this->merge([
        'slug' => Str::slug($this->input('slug') ?: $this->input('name', '')),
    ]);
}

public function rules(): array
{
    return [
        'name'        => ['required', 'string', 'max:100'],
        'slug'        => ['required', 'string', 'max:120',
                          Rule::unique('categories', 'slug')->ignore($this->route('category'))],
        'description' => ['nullable', 'string', 'max:1000'],
    ];
}

public function messages(): array
{
    return [
        'name.required' => 'Le nom est obligatoire.',
        'slug.unique'   => 'Ce slug est déjà utilisé par une autre catégorie.',
    ];
}
}
