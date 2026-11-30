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
        return [
            'category_id' => 'required|exists:categories,id',
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('products', 'code'),
            ],
            'name' => 'required|string|max:150',
            'unit' => 'required|string|max:20',
            'price' => 'required|integer|min:1|max:1000000000',
            'stock' => 'required|integer|min:0|max:1000000000',
            'image' => 'nullable|url:http,https|max:500',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'code.required' => 'Kode produk wajib diisi.',
            'code.unique' => 'Kode produk sudah digunakan, gunakan kode lain.',
            'name.required' => 'Nama produk wajib diisi.',
            'unit.required' => 'Satuan produk wajib diisi.',
            'price.min' => 'Harga harus lebih dari Rp0.',
            'stock.min' => 'Stok tidak boleh negatif.',
        ];
    }
}