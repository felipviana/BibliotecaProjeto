<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="url-base" content="{{ url('') }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/adminlte.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/toastr.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fa-solid fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                        <img src="{{ auth()->user()->foto_url }}"
                            class="user-image img-circle elevation-2"
                            alt="Foto de perfil">
                        <span class="d-none d-md-inline">
                            {{ auth()->user()->name }}
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <li class="user-header bg-primary">
                            <img src="{{ auth()->user()->foto_url }}"
                                class="img-circle elevation-2"
                                style="width:90px;height:90px;object-fit:cover;"
                                alt="Foto de perfil">

                            <p class="mb-0">
                                {{ auth()->user()->name }}
                                <small>{{ auth()->user()->email }}</small>
                            </p>
                        </li>

                        <li class="user-body">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <a href="{{ route('perfil.edit') }}">Meu perfil</a>
                                </div>
                            </div>
                        </li>

                        <li class="user-footer">
                            <a href="{{ route('perfil.edit') }}" class="btn btn-default btn-flat">
                                Configurações
                            </a>

                            <a class="btn btn-default btn-flat float-right" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Sair
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="{{ route('home') }}" class="brand-link" style="text-align: center">
                <i class="fa-solid fa-house"></i>
                <span class="brand-text font-weight-light">Home</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="{{ route('livros.index') }}" class="nav-link">
                                <i class="fa-solid fa-book"></i>
                                <p>
                                    Livros
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('autores.index') }}" class="nav-link">
                                <i class="fa-solid fa-feather"></i>
                                <p>
                                    Autores
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('emprestimos.index') }}" class="nav-link">
                                <i class="fa-solid fa-clock"></i>
                                <p>
                                    Emprestimos
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('funcionarios.index') }}" class="nav-link">
                                <i class="fa-solid fa-user"></i>
                                <p>
                                    Funcionarios
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('relatorios.movimentacao') }}" class="nav-link">
                                <i class="fa-solid fa-chart-column"></i>
                                <p>
                                    Relatorio Movimentação
                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper" style="padding: 40px">
            @yield("content")
        </div>
    </div>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/adminlte.min.js') }}"></script>
    <script src="{{ asset('js/toastr.min.js') }}"></script>
    <script>
        var csrfToken = $("meta[name='csrf-token']").attr("content");
        var urlBase = $("meta[name='url-base']").attr("content");
    </script>
    @stack("js")
    {{-- {!! Toastr::message() !!} --}}
</body>
</html>
