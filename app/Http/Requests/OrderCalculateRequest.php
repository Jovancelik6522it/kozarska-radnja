<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderCalculateRequest extends FormRequest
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
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'length_cm' => ['required', 'numeric', 'between:-9999.99,9999.99'],
            'width_cm' => ['required', 'numeric', 'between:-9999.99,9999.99'],
            'note' => ['nullable', 'string'],
        ];
    }
}
