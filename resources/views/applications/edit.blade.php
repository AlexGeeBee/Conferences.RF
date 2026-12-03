@extends('base')

@section('title', 'Изменение заявки')


@section('content')

<x-bf::form url="/applications/{{ $application->id }}/edit" method="patch" class="d-flex flex-column col-lg-4 mx-auto mt-5 main_form">

    <h1 class="text-center mb-4">Изменение заявки</h1>
    <x-bf::text name="event" label="Название конференции" value="{{ $application->event }}" />
    <x-bf::date name="event_date" label="Дата проведения" :min="date('Y-m-d')" value="{{ $application->event_date }}" />
    <x-bf::select name="room_type" label="Тип помещения" :choices="$room_types" :selected="$application->roomType->id" />
    <x-bf::select name="payment_method" label="Способ оплаты" :choices="$payment_methods" :selected="$application->paymentMethod->id" />

    <x-bf::submit class="btn main_btn mt-4">Изменить</x-bf::submit>

</x-bf::form>



@endsection