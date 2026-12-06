<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TechFix')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('service-orders.index') }}">TechFix</a>
            @auth
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3 text-white">
                    <div class="navbar-nav flex-row flex-wrap gap-3">
                        <a class="nav-link text-white p-0" href="{{ route('service-orders.index') }}">Dashboard</a>
                        @if (auth()->user()->isAdmin())
                            <a class="nav-link text-white p-0" href="{{ route('clients.index') }}">Clientes</a>
                            <a class="nav-link text-white p-0" href="{{ route('equipments.index') }}">Equipamentos</a>
                        @endif
                        <a class="nav-link text-white p-0" href="{{ route('service-orders.index') }}">Ordens de serviço</a>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span>{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Sair</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4">
        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
