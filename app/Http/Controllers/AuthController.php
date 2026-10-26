<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller {
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $creds = $request->only('login', 'password');

        if (auth()->attempt($creds)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Вы успешно вошли');
        }

        return redirect('/login')->with('error', 'Некорректные данные для входа');
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $validated = $request->validate([
            'login' => 'required|string|min:6|unique:users',
            'password' => 'required|string|min:8',
            'name' => 'required|string|max:50',
            'phone' => 'required|max:20|regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|unique:users'
        ], [
            'login.required' => 'Логин обязателен для заполнения',
            'login.min' => 'Логин должен содержать не менее 6 символов',
            'login.unique' => 'Такой логин уже занят',
            'password.required' => 'Пароль обязателен для заполнения',
            'password.min' => 'Пароль должен содержать не менее 8 символов',
            'name.required' => 'ФИО обязательно для заполнения',
            'name.max' => 'ФИО не может быть длиннее 50 символов',
            'phone.required' => 'Телефон обязателен для заполнения',
            'phone.regex' => 'Телефон должен быть в формате 8(XXX)XXX-XX-XX',
            'phone.max' => 'Телефон не может быть длиннее 20 символов',
            'email.required' => 'Электронная почта обязательна для заполнения',
            'email.email' => 'Некорректный формат электронной почты',
            'email.unique' => 'Такой email уже зарегистрирован'
        ]);
        
        User::create([
            'login' => $validated['login'],
            'password' => password_hash($validated['password'], PASSWORD_DEFAULT),
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email']
        ]);

        return redirect('/login')->with('success', 'Вы успешно зарегистрированы. Войдите, чтобы продолжить');
    }

    public function logout(Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Вы успешно вышли из аккаунта');
    }
}
