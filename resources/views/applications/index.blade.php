@extends('base')

@section('title', 'Личный кабинет')


@section('content')

    <h1 class="mt-5">Мои заявки</h1>

    @if ($applications->isNotEmpty())
    <div class="apps d-flex flex-column row-gap-4 mt-5">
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
                        <p class="mt-2 fw-bold">Отзыв:</p>
                        <form class="d-flex mt-1 align-items-end gap-3" action="/applications/{{ $app->id }}/review" method="post">
                            @csrf
                            <textarea name="review" class="form-control" id="exampleFormControlTextarea1" rows="2"></textarea>
                            <input type="submit" class="btn main_btn" value="Оставить">
                        </form>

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