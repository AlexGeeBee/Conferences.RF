@extends('base')

@section('title', 'Личный кабинет')


@section('content')

<h1 class="mt-5">Мои заявки</h1>

@if ($applications->isNotEmpty())
<div class="apps d-flex column-gap-5 row-gap-4 mt-5 flex-wrap">
    @foreach ($applications as $app)

    <div class="app_card d-flex flex-column justify-content-between">
        <div>
            <span class="spec_text">Заявка №{{ $loop->iteration }}</span>
            <h2>{{ $app->event }}</h2>
            <p><span class="fw-bold">Статус:</span> {{ $app->status->name }}</p>
            <p><span class="fw-bold">Дата проведения:</span> {{ $app->event_date }}</p>
            <p><span class="fw-bold">Тип помещения:</span> {{ $app->roomType->name }}</p>
            <p><span class="fw-bold">Способ оплаты:</span> {{ $app->paymentMethod->name }}</p>
        </div>

        @if (!is_null($app->rejection_reason))
            <p><span class="fw-bold">Причина отклонения:</span> {{ $app->rejection_reason }}</p>
        @endif

        @if ($app->status->name == 'Завершено')
        @if (!$app->review)
            <button type="button" class="btn main_btn mt-3 align-self-end" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $app->id }}">Оставить отзыв</button>

            @push('modal')
                <div class="modal fade" id="exampleModal{{ $app->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Оставить отзыв</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <x-bf::form url="/applications/{{ $app->id }}/review" method="post" class="d-flex flex-column mt-1 gap-3">
                                    <x-bf::textarea name="review" rows="2" label="Текст отзыва:" />

                                    <div class="d-flex justify-content-end gap-2">
                                        <x-bf::submit class="btn main_btn">Оставить</x-bf::submit>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                    </div>
                                </x-bf::form>
                            </div>

                        </div>
                    </div>
                </div>
            @endpush

        @else
            <div class="d-flex justify-content-between mt-2">
                <p><b>Ваш отзыв:</b> <span>{{ $app->review->text }}</span></p>
                <p class="edit_link align-self-end" data-bs-toggle="modal" data-bs-target="#editModal{{ $app->id }}">Изменить отзыв</p>
            </div>
            @push('modalEdit')
            <div class="modal fade" id="editModal{{ $app->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Редактирование отзыва</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <x-bf::form url="/applications/{{ $app->id }}/editReview" method="post" class="d-flex flex-column mt-1 gap-3">
                                <x-bf::textarea name="review" rows="2" label="Текст отзыва:" value="{{ $app->review->text }}" />

                                <div class="d-flex justify-content-end gap-2">
                                    <x-bf::submit class="btn main_btn">Отправить</x-bf::submit>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                </div>
                            </x-bf::form>
                        </div>

                    </div>
                </div>
            </div>
        @endpush
        @endif

        @endif
        <div class="d-flex align-self-end gap-2 mt-3">
            @if ($app->status->name == 'Новая')
            <a class="text-dark" href="/applications/{{ $app->id }}/edit">
                <button class="btn yellow_btn">Редактировать</button>
            </a>
            @endif
            <x-bf::form class="mb-0" url="/applications/{{ $app->id }}/delete" method="post">
                <x-bf::submit class="btn danger_btn">Отменить</x-bf::submit>
            </x-bf::form>
        </div>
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
@stack('modal')
@stack('modalEdit')