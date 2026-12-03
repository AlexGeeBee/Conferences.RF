<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid d-flex aling-items-center">
            <a class="navbar-brand ms-lg-5" href="/">
                <h2 class="nav_logo">Конференции.РФ</h2>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul class="d-flex justify-content-between align-items-center navbar-nav mb-lg-0 w-100">
                    <div class="d-flex align-items-center column-gap-2 row-gap-2 flex-column flex-lg-row">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Главная</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contact">Обратная связь</a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link" href="/applications">Мои заявки</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/applications/create">Новая заявка</a>
                        </li>
                        @if (auth()->user()->role_id == 2)
                            <li class="nav-item">
                                <a class="nav-link" href="/admin">Все заявки</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/users">Все пользователи</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/appeals">Обращения</a>
                            </li>
                        @endif
                        @endauth
                    </div>

                    <div class="d-flex align-items-center me-lg-5 column-gap-2 row-gap-2 flex-column flex-lg-row">
                        @guest
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Вход</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">Регистрация</a>
                        </li>
                        @else
                        <span class="fs-5 me-2">{{ auth()->user()->name }}</span>
                        <form class="mb-0" action="/logout" method="post">
                            @csrf
                            <input type="submit" class="btn second_btn" value="Выход">
                        </form>
                        @endguest
                    </div>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
        @endif

        @if ($errors->any())
            <x-alert type="danger">
                <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            </x-alert>
        @endif

        @yield('content')
    </div>

    <script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
</body>

</html>