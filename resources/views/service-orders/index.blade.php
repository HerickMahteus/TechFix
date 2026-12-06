@extends('layouts.app')

@section('title', 'Ordens de serviço | TechFix')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Ordens de serviço</h1>
        <p class="text-secondary mb-0">
            {{ auth()->user()->isAdmin() ? 'Todas as ordens cadastradas.' : 'Ordens atribuídas a você.' }}
        </p>
    </div>
    @if (auth()->user()->isAdmin())
        <a class="btn btn-primary" href="{{ route('service-orders.create') }}">Nova ordem</a>
    @endif
</div>

@if ($orders->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center text-secondary py-5">Nenhuma ordem de serviço encontrada.</div>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach ($orders as $order)
            @php($hasOldInputForOrder = old('order_id') == $order->id)
            <article class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="h5 mb-1">{{ $order->code }}</h2>
                            <div class="text-secondary">{{ $order->client->name }} · {{ $order->equipment->brand }} {{ $order->equipment->model }}</div>
                        </div>
                        <span class="badge text-bg-secondary align-self-start">{{ str_replace('_', ' ', $order->status) }}</span>
                    </div>
                    <p class="mb-3"><strong>Problema:</strong> {{ $order->issue_description }}</p>
                    @if (auth()->user()->isAdmin() && $order->technician)
                        <p class="small text-secondary mb-3">Técnico: {{ $order->technician->name }}</p>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('service-orders.assign', $order) }}" class="mb-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <label for="technician-{{ $order->id }}" class="form-label">Técnico responsável</label>
                            <div class="d-flex gap-2">
                                <select id="technician-{{ $order->id }}" name="technician_id" class="form-select">
                                    <option value="" @selected((string) ($hasOldInputForOrder ? old('technician_id', $order->technician_id) : $order->technician_id) === '')>Sem atribuição</option>
                                    @foreach ($technicians as $technician)
                                        <option value="{{ $technician->id }}" @selected((string) ($hasOldInputForOrder ? old('technician_id', $order->technician_id) : $order->technician_id) === (string) $technician->id)>{{ $technician->name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-primary flex-shrink-0" type="submit">Atribuir</button>
                            </div>
                        </form>
                    @endif

                    @can('update', $order)
                        <form method="POST" action="{{ route('service-orders.update', $order) }}" class="border-top pt-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <div class="row g-3">
                                <div class="col-12 col-lg-6">
                                    <label for="diagnosis-{{ $order->id }}" class="form-label">Diagnóstico</label>
                                    <textarea id="diagnosis-{{ $order->id }}" name="diagnosis" rows="2" maxlength="10000" class="form-control">{{ $hasOldInputForOrder ? old('diagnosis', $order->diagnosis) : $order->diagnosis }}</textarea>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="solution-{{ $order->id }}" class="form-label">Solução</label>
                                    <textarea id="solution-{{ $order->id }}" name="solution" rows="2" maxlength="10000" class="form-control">{{ $hasOldInputForOrder ? old('solution', $order->solution) : $order->solution }}</textarea>
                                </div>
                                <div class="col-auto">
                                    <label for="status-{{ $order->id }}" class="form-label">Status</label>
                                    <select id="status-{{ $order->id }}" name="status" class="form-select">
                                        @foreach (['open' => 'Aberta', 'in_progress' => 'Em andamento', 'completed' => 'Concluída'] as $value => $label)
                                            <option value="{{ $value }}" @selected(($hasOldInputForOrder ? old('status', $order->status) : $order->status) === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto align-self-end">
                                    <button class="btn btn-primary" type="submit">Salvar alterações</button>
                                </div>
                            </div>
                            @if ($hasOldInputForOrder && $errors->any())
                                <div class="text-danger small mt-2">{{ $errors->first() }}</div>
                            @endif
                        </form>
                    @else
                        <div class="row g-3 border-top pt-3">
                            <div class="col-12 col-lg-6"><strong>Diagnóstico:</strong> {{ $order->diagnosis ?: 'Não informado' }}</div>
                            <div class="col-12 col-lg-6"><strong>Solução:</strong> {{ $order->solution ?: 'Não informada' }}</div>
                        </div>
                    @endcan
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endif
@endsection
