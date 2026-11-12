@extends('base')

@section('title', 'Вход')


@section('content')

    <x-bf::form class="d-flex flex-column col-lg-4 mx-auto mt-5 main_form" url="/login" method="post">
        <h1 class="text-center">Вход</h1>

        <x-bf::text name="login" label="Логин"/>
        <x-bf::password name="password" label="Пароль"/>

        <x-bf::submit class="btn main_btn align-self-center mt-3 px-5">Войти</x-bf::submit>
    </x-bf::form>

<!-- <form class="d-flex flex-column align-items-center col-lg-4 mx-auto mt-5 main_form" action="/login" method="post">
    @csrf
    <h1>Вход</h1>

    <input type="text" class="form-control mt-4" name="login" placeholder="Логин">
    <input type="password" class="form-control mt-4" name="password" placeholder="Пароль">

    <button type="submit" class="btn main_btn mt-4">Войти</button>

    <div class="mt-3 fw-bold">
        <span>Ещё нет аккаунта? <a href="/register">Создать</a></span>
    </div>
</form> -->

@endsection