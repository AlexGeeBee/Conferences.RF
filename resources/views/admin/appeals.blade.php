@extends('base')

@section('title', 'Обращения')


@section('content')

<h1 class="mt-5">Обращения</h1>

<div class="appeals mt-4 d-flex gap-4">
    @foreach ($appeals as $appeal)
        <div>
            <p class="spec_text"><b>ID заявки: </b>{{ $appeal->id }}</p>
            <p><b>ФИО: </b>{{ $appeal->name }}</p>
            <p><b>Email: </b>{{ $appeal->email }}</p>
            <p><b>Текст: </b>{{ $appeal->text }}</p>
            @if (!is_null($appeal->file_path))
            <p><b>Изображения: </b></p>
            <img src="{{ asset('storage/files/lvYcgAIXSFf43CgJVgTCPbaPGrSL8e2f2Uc0F5nt.png') }}" alt="Фото">
            @endif
        </div>
    @endforeach
</div>

@endsection