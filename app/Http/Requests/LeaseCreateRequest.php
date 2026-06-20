<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeaseCreateRequest extends FormRequest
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
            'expected_lease_date' => ['required', 'date', 'after_or_equal:today'],
            'expected_lease_end_date' => ['required', 'date', 'after:expected_lease_date'],
            'reference_one_name' => ['required', 'string', 'max:255'],
            'reference_one_contact' => ['required', 'string', 'regex:/^\+?[0-9]{10,14}$/'],
            'reference_two_name' => ['required', 'string', 'max:255'],
            'reference_two_contact' => ['required', 'string', 'regex:/^\+?[0-9]{10,14}$/'],
            'income_proof' => ['required'],
        ];
    }
}
