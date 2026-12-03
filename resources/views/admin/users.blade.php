@extends('base')

@section('title', 'Все пользователи')


@section('content')

<h1 class="mt-5">Все пользователи</h1>

<table class="table table-striped table-hover mt-4">
    <thead>
        <tr class="table-info">
            <th scope="col">ID</th>
            <th scope="col">Логин</th>
            <th scope="col">ФИО</th>
            <th scope="col">Email</th>
            <th scope="col">Телефон</th>
            <th scope="col">Роль</th>
            <th scope="col">Дата удаления</th>
            <th scope="col">Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr class="align-middle">
                <th scope="row">{{ $user->id }}</th>
                <td>{{ $user->login }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->role->name }}</td>
                <td>{{ is_null($user->deleted_at) ? 'Не удален' : $user->deleted_at }}</td>
                <td>
                    @if (is_null($user->deleted_at))
                    <x-bf::form url="/users/{{ $user->id }}/delete" method="delete">
                        <x-bf::submit class="btn danger_btn py-1">Удалить</x-bf::submit>
                    </x-bf::form>
                    @else
                    <x-bf::form url="/users/{{ $user->id }}/restore" method="patch">
                        <x-bf::submit class="btn yellow_btn py-1">Вернуть</x-bf::submit>
                    </x-bf::form>
                    @endif
                </td>
            </tr>
        @endforeach
        
    </tbody>
</table>

@endsection