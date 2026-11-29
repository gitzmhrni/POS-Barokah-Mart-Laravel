<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $unique = Rule::unique('products');
        if ($product = $this->route('product')) {
            $unique->ignore($product);
        }

        return [
            'code' => ['required', 'string', 'max:40', $unique],
            'name' => 'required|string|max:150',
            'category_id' => 'required|integer|exists:categories,id',
            'price' => 'required|integer|min:1|max:1000000000',
            'stock' => $this->isMethod('POST') ? 'required|integer|min:0|max:1000000000' : 'prohibited',
            'image' => 'nullable|url:http,https|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'unit' => 'sometimes|required|string|max:30',
        ];
    }

    public function messages(): array
    {
        return ['code.unique' => 'Kode produk sudah digunakan.', 'price.min' => 'Harga harus lebih dari Rp0.'];
    }
}
