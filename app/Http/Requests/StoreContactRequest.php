<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'email' => 'required|string|email',
            'text' => 'required|string',
            'files' => 'nullable|array|max:3',
            'files.*' => 'image|mimes:jpeg,png,gif|max:2048'
        ];
    }

    public function attributes() {
        return ['email' => 'эл. почта'];
    }
}
