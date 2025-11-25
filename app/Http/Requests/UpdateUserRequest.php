<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user');

        $generalRule = 'required|string|max:255';
        return [
            'first_name' => $generalRule,
            'last_name' => $generalRule,
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($userId),
            ],
            'street' => $generalRule,
            'city' => $generalRule,
            'post_code' => 'required|string|max:20',
            'country' => $generalRule,
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'first_name.max' => 'The first name may not be greater than 255 characters.',
            'last_name.required' => 'The last name field is required.',
            'last_name.max' => 'The last name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already in use.',
            'street.required' => 'The street address field is required.',
            'city.required' => 'The city field is required.',
            'post_code.required' => 'The post code field is required.',
            'country.required' => 'The country field is required.',
        ];
    }

    public function getUserData(): array
    {
        return $this->only(['first_name', 'last_name', 'email']);
    }

    public function getAddressData(): array
    {
        return $this->only(['street', 'city', 'post_code', 'country']);
    }
}
