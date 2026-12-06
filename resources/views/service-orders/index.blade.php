@extends('layouts.app')

@section('title', 'Ordens de serviço | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Visão geral&nbsp; / &nbsp;Ordens de serviço</div>
        <h1 class="tf-page-title">Ordens de serviço</h1>
        <p class="tf-page-description">{{ auth()->user()->isAdmin() ? 'Acompanhe todos os atendimentos da assistência.' : 'Acompanhe as ordens atribuídas a você.' }}</p>
    </div>
    @if (auth()->user()->isAdmin())
        <a class="btn btn-primary" href="{{ route('service-orders.create') }}">＋&nbsp; Nova ordem</a>
    @endif
</div>

@if ($orders->isEmpty())
    <div class="tf-empty-state">
        <h2>Nenhuma ordem de serviço encontrada</h2>
        <p>{{ auth()->user()->isAdmin() ? 'Crie uma ordem para iniciar um atendimento.' : 'Quando uma ordem for atribuída a você, ela aparecerá aqui.' }}</p>
        @if (auth()->user()->isAdmin())
            <a class="btn btn-primary" href="{{ route('service-orders.create') }}">Criar ordem de serviço</a>
        @endif
    </div>
@else
    <section class="tf-panel tf-table-panel" aria-labelledby="orders-table-title">
        <div class="tf-panel-heading">
            <div>
                <h2 id="orders-table-title">{{ auth()->user()->isAdmin() ? 'Todas as ordens' : 'Minhas ordens' }}</h2>
                <p>{{ $orders->total() }} {{ $orders->total() === 1 ? 'ordem' : 'ordens' }}</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle tf-orders-table">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Equipamento</th>
                        <th>Técnico</th>
                        <th>Entrada</th>
                        <th>Status</th>
                        <th class="text-end">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php($hasOldInputForOrder = old('order_id') == $order->id)
                        <tr>
                            <td><span class="tf-order-code">{{ $order->code }}</span></td>
                            <td>{{ $order->client->name }}</td>
                            <td>{{ $order->equipment->brand }} {{ $order->equipment->model }}</td>
                            <td>{{ $order->technician?->name ?: 'Sem atribuição' }}</td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                            <td class="text-end">
                                <div class="tf-order-actions">
                                    @can('view', $order)
                                        <a class="tf-text-action" href="{{ route('service-orders.show', $order) }}">Detalhes</a>
                                    @endcan
                                    @can('update', $order)
                                        <details class="tf-row-actions">
                                            <summary>Ações</summary>
                                            <div class="tf-row-action-panel">
                                                @if (auth()->user()->isAdmin())
                                                    <form method="POST" action="{{ route('service-orders.assign', $order) }}" class="tf-inline-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <label for="technician-{{ $order->id }}" class="form-label">Técnico responsável</label>
                                                        <div class="d-flex gap-2">
                                                            <select id="technician-{{ $order->id }}" name="technician_id" class="form-select">
                                                                <option value="">Sem atribuição</option>
                                                                @foreach ($technicians as $technician)
                                                                    <option value="{{ $technician->id }}" @selected((string) ($hasOldInputForOrder ? old('technician_id', $order->technician_id) : $order->technician_id) === (string) $technician->id)>{{ $technician->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <button class="btn btn-outline-primary flex-shrink-0" type="submit">Atribuir</button>
                                                        </div>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('service-orders.update', $order) }}" class="tf-inline-form">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                    <div class="mb-3">
                                                        <label for="diagnosis-{{ $order->id }}" class="form-label">Diagnóstico</label>
                                                        <textarea id="diagnosis-{{ $order->id }}" name="diagnosis" rows="2" maxlength="10000" class="form-control">{{ $hasOldInputForOrder ? old('diagnosis', $order->diagnosis) : $order->diagnosis }}</textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="solution-{{ $order->id }}" class="form-label">Solução</label>
                                                        <textarea id="solution-{{ $order->id }}" name="solution" rows="2" maxlength="10000" class="form-control">{{ $hasOldInputForOrder ? old('solution', $order->solution) : $order->solution }}</textarea>
                                                    </div>
                                                    <div class="d-flex flex-wrap align-items-end gap-2">
                                                        <div class="flex-grow-1">
                                                            <label for="status-{{ $order->id }}" class="form-label">Status</label>
                                                            <select id="status-{{ $order->id }}" name="status" class="form-select">
                                                                @foreach (['open' => 'Aberta', 'in_progress' => 'Em andamento', 'completed' => 'Concluída'] as $value => $label)
                                                                    <option value="{{ $value }}" @selected(($hasOldInputForOrder ? old('status', $order->status) : $order->status) === $value)>{{ $label }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <button class="btn btn-primary" type="submit">Salvar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
