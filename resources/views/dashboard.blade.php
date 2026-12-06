@extends('layouts.app')

@section('title', 'Dashboard | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Principal&nbsp; / &nbsp;Dashboard</div>
        <h1 class="tf-page-title">{{ auth()->user()->isAdmin() ? 'Dashboard' : 'Olá, '.auth()->user()->name }}</h1>
        <p class="tf-page-description">
            {{ auth()->user()->isAdmin() ? 'Acompanhe o andamento das ordens de serviço.' : 'Aqui estão as ordens de serviço atribuídas a você.' }}
        </p>
    </div>
    @if (auth()->user()->isAdmin())
        <a class="btn btn-primary" href="{{ route('service-orders.create') }}">＋&nbsp; Nova ordem</a>
    @endif
</div>

<section class="tf-dashboard-stats" aria-label="Resumo das ordens de serviço">
    <article class="tf-stat-card">
        <span class="tf-stat-icon tf-stat-icon-open" aria-hidden="true">▤</span>
        <div>
            <span class="tf-stat-label">Ordens abertas</span>
            <strong>{{ $statuses['open'] }}</strong>
        </div>
        <span class="tf-status tf-status-open">Aberta</span>
    </article>
    <article class="tf-stat-card">
        <span class="tf-stat-icon tf-stat-icon-progress" aria-hidden="true">◷</span>
        <div>
            <span class="tf-stat-label">Em andamento</span>
            <strong>{{ $statuses['in_progress'] }}</strong>
        </div>
        <span class="tf-status tf-status-in_progress">Em andamento</span>
    </article>
    <article class="tf-stat-card">
        <span class="tf-stat-icon tf-stat-icon-completed" aria-hidden="true">✓</span>
        <div>
            <span class="tf-stat-label">Concluídas</span>
            <strong>{{ $statuses['completed'] }}</strong>
        </div>
        <span class="tf-status tf-status-completed">Concluída</span>
    </article>
</section>

<section class="tf-panel tf-dashboard-orders" aria-labelledby="recent-orders-title">
    <div class="tf-panel-heading tf-dashboard-panel-heading">
        <div>
            <h2 id="recent-orders-title">{{ auth()->user()->isAdmin() ? 'Ordens recentes' : 'Minhas ordens recentes' }}</h2>
            <p>{{ auth()->user()->isAdmin() ? 'Acompanhe os últimos atendimentos cadastrados.' : 'Acompanhe os atendimentos atribuídos a você.' }}</p>
        </div>
        <a class="tf-text-action" href="{{ route('service-orders.index') }}">Ver todas&nbsp; →</a>
    </div>
    @if ($recentOrders->isEmpty())
        <div class="tf-dashboard-empty">
            <h3>Nenhuma ordem de serviço</h3>
            <p>{{ auth()->user()->isAdmin() ? 'As ordens cadastradas aparecerão nesta área.' : 'As ordens atribuídas a você aparecerão nesta área.' }}</p>
            @if (auth()->user()->isAdmin())
                <a class="btn btn-primary" href="{{ route('service-orders.create') }}">Criar primeira ordem</a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Equipamento</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th class="text-end">Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentOrders as $order)
                        <tr>
                            <td><span class="tf-order-code">{{ $order->code }}</span></td>
                            <td><span class="tf-table-primary">{{ $order->client->name }}</span></td>
                            <td>{{ $order->equipment->brand }} {{ $order->equipment->model }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="text-end"><a class="tf-text-action" href="{{ route('service-orders.show', $order) }}">Abrir</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
