<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends StoreProductRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['code'] = [
            'required',
            'string',
            'max:20',
            Rule::unique('products', 'code')
                ->ignore($this->route('product')),
        ];

        return $rules;
    }
}