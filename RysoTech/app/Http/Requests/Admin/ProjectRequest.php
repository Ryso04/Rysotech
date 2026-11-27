<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
public function authorize(): bool
{
    return true;
}

protected function prepareForValidation(): void
{
    $this->merge([
        'slug'         => Str::slug($this->input('slug') ?: $this->input('title', '')),
        'is_published' => $this->boolean('is_published'),
        'category_id'  => $this->input('category_id') ?: null,
    ]);
}

public function rules(): array
{
    return [
        'category_id'  => ['nullable', 'exists:categories,id'],
        'title'        => ['required', 'string', 'max:150'],
        'slug'         => ['required', 'string', 'max:180',
                           Rule::unique('projects', 'slug')->ignore($this->route('project'))],
        'summary'      => ['nullable', 'string', 'max:255'],
        'description'  => ['required', 'string', 'max:10000'],
        'project_url'  => ['nullable', 'url', 'max:255'],
        'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'is_published' => ['boolean'],
    ];
}

public function messages(): array
{
    return [
        'title.required'       => 'Le titre est obligatoire.',
        'slug.unique'          => 'Ce slug est déjà utilisé par un autre projet.',
        'description.required' => 'La description est obligatoire.',
        'project_url.url'      => 'Le lien doit être une adresse valide (https://...).',
        'image.image'          => 'Le fichier doit être une image.',
        'image.mimes'          => 'Formats acceptés : jpg, png, webp.',
        'image.max'            => 'L\'image ne doit pas dépasser 2 Mo.',
    ];
}
}
