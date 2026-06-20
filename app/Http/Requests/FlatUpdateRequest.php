<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FlatUpdateRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'flat_no' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'floor' => ['required', 'integer', 'min:0', 'max:100'],
            'no_of_bedroom' => ['required', 'integer', 'min:1', 'max:100'],
            'no_of_bathroom' => ['required', 'integer', 'min:1', 'max:100'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'contact_no' => ['required', 'string', 'regex:/^\+?[0-9]{10,14}$/'],
            'flat_type_id' => ['required'],
            'flat_images' => ['nullable', 'array', 'max:4'],
            'flat_images.*' => ['image'],
        ];
    }
}
