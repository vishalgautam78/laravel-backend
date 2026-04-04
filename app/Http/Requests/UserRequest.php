<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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

    protected $stopOnFirstFailure = true;
    
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|min:3|max:150',
            'email' => 'required|string|email|min:3|max:255|unique:users,email',
            'phone' => 'required|min:10|max:15',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
             // This is an update request
             $userId = $this->route('user');
             $rules['email'] = 'required|string|email|max:255|unique:users,email,' . $userId;
        }
    
        return $rules;
    }
}
