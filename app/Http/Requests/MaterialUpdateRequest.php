<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaterialUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
            'price_per_dm2' => ['required', 'numeric', 'between:-999999.99,999999.99'],
            'stock_dm2' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'is_available' => ['required'],
        ];
    }
}
