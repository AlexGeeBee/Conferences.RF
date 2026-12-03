<?php

use Livewire\Component;
use Livewire\Attributes\Validate;

use App\Models\User;

new class extends Component {
    #[Validate('required|string|min:6|unique:users')]
    public string $login = "";

    #[Validate('required|string|min:8')]
    public string $password = "";

    #[Validate('required|string|max:50')]
    public string $name = "";

    #[Validate('required|max:20|regex:/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/')]
    public string $phone = "";

    #[Validate('required|email|unique:users')]
    public string $email = "";

    public function register() {
        $validated = $this->validate();
        
        User::create([
            'login' => $validated['login'],
            'password' => password_hash($validated['password'], PASSWORD_DEFAULT),
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email']
        ]);

        return redirect('/login')->with('success', 'Вы успешно зарегистрированы. Войдите, чтобы продолжить');
    }
};
?>

<div>
    <x-bf::form class="d-flex flex-column col-lg-4 mx-auto mt-5 main_form" wire:submit="register">
        <h1 class="text-center">Регистрация</h1>

        <x-bf::text name="login" label="Логин"
        wire:model.live.blur="login"
        :class="$errors->has('login') ? 'is-invalid' : ''" />
        @error('login')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        <x-bf::password name="password" label="Пароль"
        wire:model.live.blur="password"
        :class="$errors->has('password') ? 'is-invalid' : ''" />
        @error('password')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
        
        <x-bf::text name="name" label="ФИО"
        wire:model.live.blur="name"
        :class="$errors->has('name') ? 'is-invalid' : ''" />
        @error('name')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        <x-bf::text name="phone" label="Телефон"
        wire:model.live.blur="phone"
        :class="$errors->has('phone') ? 'is-invalid' : ''" />
        @error('phone')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        <x-bf::email name="email" label="Эл. почта"
        wire:model.live.blur="email"
        :class="$errors->has('email') ? 'is-invalid' : ''" />
        @error('email')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

        <x-bf::submit class="btn main_btn align-self-center mt-3">Зарегистрироваться</x-bf::submit>
    </x-bf::form>
</div>