@extends('base')

@section('title', 'Обратная связь')


@section('content')

<h1 class="mt-5">Обратная связь</h1>

<x-bf::form url="/contact" method="post" class="contact_form mt-4 d-flex flex-column" files>

    <x-bf::text name="name" label="ФИО"/>
    <x-bf::email name="email" label="Электронная почта"/>
    <x-bf::textarea name="text" label="Текст обращения"/>
    
    <x-bf::file name="files[]" label="Прикрепить изображение" accept=".jpg,.png,.jpeg,.gif" multiple/>
    <p class="spec_text mt-2 ms-1">Допустимые форматы: JPG, PNG, GIF. Максимальный размер: 2 МБ</p>

    <x-bf::submit class="btn main_btn mt-3 align-self-end">Отправить</x-bf::submit>

</x-bf::form>
@endsection