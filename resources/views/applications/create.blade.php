@extends('base')

@section('title', 'Новая заявка')


@section('content')

<x-bf::form url="/applications/create" method="post" class="d-flex flex-column col-lg-4 mx-auto mt-5 main_form">

    <h1 class="text-center mb-4">Новая заявка</h1>
    <x-bf::text name="event" label="Название конференции" />
    <x-bf::date name="event_date" label="Дата проведения" :min="date('Y-m-d')" />
    <x-bf::select name="room_type" label="Тип помещения" :choices="$room_types" placeholder="Выберите тип" />
    <x-bf::select name="payment_method" label="Способ оплаты" :choices="$payment_methods" placeholder="Выберите способ" />

    <x-bf::submit class="btn main_btn mt-4">Создать</x-bf::submit>

</x-bf::form>



@endsection