@extends('base')

@section('title', 'Регистрация')


@section('content')

    <x-bf::form class="d-flex flex-column col-lg-4 mx-auto mt-5 main_form" url="/register" method="post">
        <h1 class="text-center">Регистрация</h1>

        <x-bf::text name="login" label="Логин"/>
        <x-bf::password name="password" label="Пароль"/>
        <x-bf::text name="name" label="ФИО"/>
        <x-bf::text name="phone" label="Телефон"/>
        <x-bf::text name="email" label="Эл. почта"/>

        <x-bf::submit class="btn main_btn align-self-center mt-3">Зарегистрироваться</x-bf::submit>
    </x-bf::form>

    <!-- <form class="d-flex flex-column align-items-center col-lg-4 mx-auto mt-5 main_form" action="/register" method="post">
        @csrf
        <h1>Регистрация</h1>

        <input type="text" class="form-control @error('login') is-invalid @enderror mt-4" name="login" placeholder="Логин" value="{{ old('login') }}">
        @error('login')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <input type="password" class="form-control @error('password') is-invalid @enderror mt-4" name="password" placeholder="Пароль">
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <input type="text" class="form-control @error('name') is-invalid @enderror mt-4" name="name" placeholder="ФИО" value="{{ old('name') }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <input type="tel" class="form-control @error('phone') is-invalid @enderror mt-4" name="phone" placeholder="Телефон" value="{{ old('phone') }}">
        @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <input type="email" class="form-control @error('email') is-invalid @enderror mt-4" name="email" placeholder="Электронная почта" value="{{ old('email') }}">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror


        <input type="submit" class="btn main_btn mt-4" value="Зарегистрироваться">

        <div class="mt-3 fw-bold">
            <span>Уже есть аккаунт? <a href="/login">Войти</a></span>
        </div>
    </form> -->
    
@endsection