@extends('base')

@section('title', 'Главная')


@section('content')

<div class="d-flex flex-column">
    <h1 class="mt-3 mb-4">О нас</h1>
    <p>Портал «Конференции.РФ» представляет собой сервис для бронирования помещений для проведения Всероссийских конференций. Данный сервис предназначен для организации процесса выбора помещения для проведения в нем конференции: аудитория, коворкинг, кинозал. Перед началом использования портала пользователю необходимо пройти процедуру регистрации.</p>

    <div id="carouselExampleIndicators" class="carousel slide mt-5" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('assets/img/photo-1.jpg') }}" class="d-block mx-auto" alt="Фото помещения" width="1000px" height="550px">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="m-0">Кинозал</h5>
                    <p class="mt-1">Цена: 3000р</p>
                    <p class="mt-1">Вместимость: 100 чел.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/photo-3.jpg') }}" class="d-block mx-auto" alt="Фото помещения" width="1000px" height="550px">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="m-0">Коворкинг</h5>
                    <p class="mt-1">Цена: 1000р</p>
                    <p class="mt-1">Вместимость: 30 чел.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/photo-2.jpg') }}" class="d-block mx-auto" alt="Фото помещения" width="1000px" height="550px">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="m-0">Кинозал</h5>
                    <p class="mt-1">Цена: 2000р</p>
                    <p class="mt-1">Вместимость: 75 чел.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/photo-4.jpg') }}" class="d-block mx-auto" alt="Фото помещения" width="1000px" height="550px">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="m-0">Аудитория</h5>
                    <p class="mt-1">Цена: 1500р</p>
                    <p class="mt-1">Вместимость: 40 чел.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

@endsection