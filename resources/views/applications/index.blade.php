@extends('base')

@section('title', 'Личный кабинет')


@section('content')

    <h1 class="mt-5">Мои заявки</h1>

    @if ($applications->isNotEmpty())
    <div class="apps d-flex column-gap-5 row-gap-4 mt-5 flex-wrap">
        @foreach ($applications as $app)

            <div class="app_card">
                <span class="spec_text">Заявка №{{ $loop->iteration }}</span>
                <h2>{{ $app->event }}</h2>
                <p><span class="fw-bold">Статус:</span> {{ $app->status->name }}</p>
                <p><span class="fw-bold">Дата проведения:</span> {{ $app->event_date }}</p>
                <p><span class="fw-bold">Тип помещения:</span> {{ $app->roomType->name }}</p>
                <p><span class="fw-bold">Способ оплаты:</span> {{ $app->paymentMethod->name }}</p>

                @if ($app->status->name == 'Завершено')
                    @if (!$app->review)

                        <x-bf::form url="/applications/{{ $app->id }}/review" method="post" class="d-flex mt-1 align-items-end gap-3">
                            <x-bf::textarea name="review" rows="2" label="Отзыв:" />
                            <x-bf::submit class="btn main_btn">Оставить</x-bf::submit>
                        </x-bf::form>

                    @else
                    <p class="mt-3"><b>Ваш отзыв:</b> <span>{{ $app->review->text }}</span></p>
                    @endif
                @endif
            </div>

        @endforeach
    </div>

    @else
    <div class="text-center">
        <p class="fs-5">У вас пока нет заявок!</p>
        <a class="fs-6" href="/applications/create">Создать</a>
    </div>
    @endif
    
@endsection