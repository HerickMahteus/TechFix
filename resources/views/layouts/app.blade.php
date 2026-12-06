<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TechFix')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/techfix.css') }}" rel="stylesheet">
</head>
<body class="tf-body">
    <div class="tf-app-shell">
        <aside class="tf-sidebar">
            <a class="tf-brand" href="{{ route('dashboard') }}" aria-label="TechFix">
                <span class="tf-brand-mark" aria-hidden="true">&gt;_</span>
                <span>TechFix</span>
            </a>

            <div class="tf-nav-caption">PRINCIPAL</div>
            <nav class="tf-nav" aria-label="Navegação principal">
                <a class="tf-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
                @if (auth()->user()->isAdmin())
                    <a class="tf-nav-link {{ request()->routeIs('clients.*') ? 'is-active' : '' }}" href="{{ route('clients.index') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M17 14a5 5 0 0 1 3.5 5"/></svg>
                        <span>Clientes</span>
                    </a>
                    <a class="tf-nav-link {{ request()->routeIs('equipments.*') ? 'is-active' : '' }}" href="{{ route('equipments.index') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/></svg>
                        <span>Equipamentos</span>
                    </a>
                @endif
                <a class="tf-nav-link {{ request()->routeIs('service-orders.*') ? 'is-active' : '' }}" href="{{ route('service-orders.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2m-6 6h6m-6 4h6"/></svg>
                    <span>Ordens de serviço</span>
                </a>
            </nav>

            <div class="tf-sidebar-footer">
                <div class="tf-sidebar-rule"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="tf-nav-link tf-logout" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
                        <span>Sair da conta</span>
                    </button>
                </form>
                <div class="tf-sidebar-footnote">TechFix · Gestão de assistência</div>
            </div>
        </aside>

        <div class="tf-app-main">
            <header class="tf-topbar">
                <span class="tf-topbar-label">ÁREA DE GESTÃO</span>
                <div class="tf-user">
                    <span class="tf-role-badge">{{ auth()->user()->isAdmin() ? 'Administrador' : 'Técnico' }}</span>
                    <span class="tf-user-copy">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->isAdmin() ? 'Administrador' : 'Técnico' }}</small>
                    </span>
                </div>
            </header>

            <main class="tf-page">
                <div class="tf-page-inner">
                    @if (session('status'))
                        <div class="alert alert-success tf-alert" role="status">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger tf-alert" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
