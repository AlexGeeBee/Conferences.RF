@extends('base')

@section('title', 'Все заявки пользователей')


@section('content')

<h1 class="mt-5">Все заявки</h1>

<form action="/admin" method="get" class="d-flex flex-column gap-3 col-10 mt-4">
    @csrf
    <div class="d-flex justify-content-between row">
        <div class="col-3">
            <label for="search" class="form-label">Название конференции</label>
            <input type="text" class="form-control" name="search" id="search" value="{{ request('search') }}">
        </div>

        <div class="col-3">
            <label for="status" class="form-label">Статус обработки</label>
            <select class="form-select" aria-label="Default select example" name="status" id="status">
                <option value="">Все статусы</option>
                @foreach ($statuses_all as $status)
                <option value="{{ $status->id }}" {{ request('status') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-3">
            <label for="room_type" class="form-label">Тип помещения</label>
            <select class="form-select" aria-label="Default select example" name="room_type" id="room_type">
                <option value="">Все типы</option>
                @foreach ($roomTypes as $room)
                <option value="{{ $room->id }}" {{ request('room_type') == $room->id ? 'selected' : '' }}>{{ $room->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-3">
            <label for="payment" class="form-label">Способ оплаты</label>
            <select class="form-select" aria-label="Default select example" name="payment" id="payment">
                <option value="">Все способы</option>
                @foreach ($paymentMethods as $pay)
                <option value="{{ $pay->id }}" {{ request('payment') == $pay->id ? 'selected' : '' }}>{{ $pay->name }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="d-flex align-items-end row">
        <div class="col-3">
            <label for="sort" class="form-label">Сортировка по дате</label>
            <select class="form-select" aria-label="Default select example" name="sort" id="sort">
                <option value="date_desc">Сначала новые</option>
                <option value="date_asc">Сначала старые</option>
            </select>
        </div>

        <div class="d-flex col-3 gap-2">
            <input type="submit" value="Найти" class="btn main_btn">
            <input type="reset" value="Сбросить" class="btn btn-secondary">
        </div>
    </div>
</form>


<div class="admin_list d-flex mt-4 flex-wrap gap-4 justify-content-center justify-content-lg-start">

    @foreach ($applications as $app)
    <div class="d-flex flex-column justify-content-between">
        <div>
            <span class="spec_text">Заявка №{{ $loop->iteration }}</span>
            <p><b>ID заявки:</b> {{ $app->id }}</p>
            <p><b>Название:</b> {{ $app->event }}</p>
        </div>

        <div>
            <p><b>Дата:</b> {{ $app->event_date }}</p>
            <p><b>Статус:</b> {{ $app->status->name }}</p>
            <p><b>Помещение:</b> {{ $app->roomType->name }}</p>
            <p><b>Оплата:</b> {{ $app->paymentMethod->name }}</p>

            <x-bf::form url="/applications/{{ $app->id }}" method="patch" class="d-flex flex-column gap-3 mt-3">
                <x-bf::select name="status" label="Изменить статус: " :choices="$statuses" :selected="$app->status_id"/>
                <x-bf::submit class="btn main_btn">Изменить</x-bf::submit>
            </x-bf::form>
        </div>
    </div>
    @endforeach
</div>
<div class="d-flex justify-content-center mt-5">
    {{ $applications->links() }}
</div>

@endsection