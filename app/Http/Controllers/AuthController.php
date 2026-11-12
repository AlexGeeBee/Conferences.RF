<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\StoreUserRequest;

class AuthController extends Controller {
    // public function showLogin() {
    //     return view('auth.login');
    // }
    // public function showRegister() {
    //     return view('auth.register');
    // }

    public function login(Request $request) {
        $creds = $request->only('login', 'password');

        if (auth()->attempt($creds)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Вы успешно вошли');
        }

        return redirect('/login')->with('error', 'Некорректные данные для входа');
    }

    public function register(StoreUserRequest $request) {
        $validated = $request->validated();
        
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
