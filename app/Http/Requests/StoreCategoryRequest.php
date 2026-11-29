<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $unique = Rule::unique('categories');
        if ($category = $this->route('category')) {
            $unique->ignore($category);
        }

       return [
    'name' => ['required', 'string', 'max:150', $unique],
    'description' => 'nullable|string|max:500',
];
    }
}
