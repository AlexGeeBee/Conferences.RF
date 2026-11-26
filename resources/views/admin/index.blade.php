@extends('base')

@section('title', 'Все заявки пользователей')


@section('content')

<h1 class="mt-5">Все заявки</h1>

<livewire:admin-filtration />

<div class="d-flex justify-content-center mt-5">
    {{ $applications->links() }}
</div>
@endsection