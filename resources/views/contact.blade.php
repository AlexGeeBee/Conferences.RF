@extends('base')

@section('title', 'Обратная связь')


@section('content')

<h1 class="mt-5">Обратная связь</h1>

<form class="contact_form mt-4 d-flex flex-column" action="/contact" method="post">
    @csrf

    <label for="name" class="form-label fw-bold">ФИО</label>
    <input type="text" name="name" id="name" class="form-control">

    <label for="email" class="form-label mt-3 fw-bold">Электронная почта</label>
    <input type="text" name="email" id="email" class="form-control">

    <label for="text" class="form-label mt-3 fw-bold">Текст обращения</label>
    <textarea name="text" id="text" class="form-control" rows="4"></textarea>

    <label for="file" class="form-label mt-4 fw-bold">Прикрепить изображение</label>
    <input type="file" name="file" id="file" class="form-control">
    <p class="spec_text mt-2 ms-1">Допустимые форматы: JPG, PNG, GIF. Максимальный размер: 2 МБ</p>

    <input type="submit" class="btn main_btn mt-3 align-self-end">
</form>

@endsection