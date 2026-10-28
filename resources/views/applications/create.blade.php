@extends('base')

@section('title', 'Новая заявка')


@section('content')

<form class="d-flex flex-column align-items-center col-lg-4 mx-auto mt-5 main_form" action="/applications/create" method="post">
    @csrf
    <h1>Новая заявка</h1>

    <label for="event" class="form-label mt-4 fw-bold">Название конференции</label>
    <input type="text" class="form-control @error('event') is-invalid @enderror" name="event" id="event" value="{{ old('event') }}">
    @error('event')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="event_date" class="form-label mt-3 fw-bold">Дата проведения</label>
    <input type="date" class="form-control @error('event_date') is-invalid @enderror" name="event_date" id="event_date" value="{{ old('event_date') }}">
    @error('event_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="room_type" class="form-label mt-3 fw-bold">Тип помещения</label>
    <select class="form-select @error('room_type') is-invalid @enderror" name="room_type" id="room_type" aria-label="Default select example">
        @foreach ($room_types as $room)
            <option value="{{ $room->id }}" {{ old('room_type') == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
        @endforeach
    </select>
    @error('room_type')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <label for="payment_method" class="form-label mt-3 fw-bold">Способ оплаты</label>
    <select class="form-select @error('payment_method') is-invalid @enderror" name="payment_method" id="payment_method" aria-label="Default select example">
        @foreach ($payment_methods as $pm)
            <option value="{{ $pm->id }}" {{ old('payment_method') == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
        @endforeach
    </select>
    @error('payment_method')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror


    <button type="submit" class="btn main_btn mt-4">Создать</button>

</form>

@endsection