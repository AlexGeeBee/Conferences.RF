<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreUserRequest extends FormRequest {

    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'login' => 'required|string|min:6|unique:users',
            'password' => 'required|string|min:8',
            'name' => 'required|string|max:50',
            'phone' => 'required|max:20|regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|unique:users'
        ];
    }

    public function attributes() {
        return [
            'login' => 'логин',
            'password' => 'пароль',
            'name' => 'имя',
            'phone' => 'номер телефона',
            'email' => 'адрес эл. почты'
        ];
    }
}
