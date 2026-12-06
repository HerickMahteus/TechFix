@extends('layouts.app')

@section('title', 'Ordem '.$serviceOrder->code.' | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb"><a href="{{ route('service-orders.index') }}">Ordens de serviço</a>&nbsp; / &nbsp;Detalhes</div>
        <h1 class="tf-page-title">Ordem {{ $serviceOrder->code }}</h1>
        <p class="tf-page-description">Cadastrada em {{ $serviceOrder->created_at->format('d/m/Y \à\s H:i') }}</p>
    </div>
    <a class="btn btn-outline-primary tf-back-button" href="{{ route('service-orders.index') }}">←&nbsp; Voltar para ordens</a>
</div>

<div class="tf-order-detail-grid">
    <div class="tf-order-detail-main">
        <section class="tf-panel tf-detail-section">
            <div class="tf-panel-heading tf-detail-heading">
                <h2>Informações da ordem</h2>
                <x-status-badge :status="$serviceOrder->status" />
            </div>
            <div class="tf-detail-grid">
                <div class="tf-detail-item">
                    <span>Cliente</span>
                    <strong>{{ $serviceOrder->client->name }}</strong>
                    @if ($serviceOrder->client->phone)
                        <small>{{ $serviceOrder->client->phone }}</small>
                    @endif
                </div>
                <div class="tf-detail-item">
                    <span>Equipamento</span>
                    <strong>{{ $serviceOrder->equipment->category }} · {{ $serviceOrder->equipment->brand }} {{ $serviceOrder->equipment->model }}</strong>
                    @if ($serviceOrder->equipment->serial_number)
                        <small>Série: {{ $serviceOrder->equipment->serial_number }}</small>
                    @endif
                </div>
                <div class="tf-detail-item">
                    <span>Técnico responsável</span>
                    <strong>{{ $serviceOrder->technician?->name ?: 'Sem atribuição' }}</strong>
                </div>
                @if ($serviceOrder->client->address)
                    <div class="tf-detail-item">
                        <span>Endereço do cliente</span>
                        <strong>{{ $serviceOrder->client->address }}</strong>
                    </div>
                @endif
            </div>
        </section>

        <section class="tf-panel tf-detail-section">
            <div class="tf-panel-heading"><h2>Defeito relatado</h2></div>
            <div class="tf-detail-prose">{{ $serviceOrder->issue_description }}</div>
        </section>

        <section class="tf-panel tf-detail-section">
            <div class="tf-panel-heading"><h2>Diagnóstico e solução</h2></div>
            <div class="tf-detail-diagnosis">
                <div class="tf-detail-item">
                    <span>Diagnóstico</span>
                    <p>{{ $serviceOrder->diagnosis ?: 'Ainda não informado.' }}</p>
                </div>
                <div class="tf-detail-item">
                    <span>Solução</span>
                    <p>{{ $serviceOrder->solution ?: 'Ainda não informada.' }}</p>
                </div>
            </div>
        </section>
    </div>

    @can('update', $serviceOrder)
        <section class="tf-form-panel tf-detail-edit">
            <div class="tf-form-panel-heading">
                <h2>Atualizar ordem</h2>
                <p>Edite diagnóstico, solução e status.</p>
            </div>
            <div class="tf-form-panel-body">
                <form method="POST" action="{{ route('service-orders.update', $serviceOrder) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label for="diagnosis" class="form-label">Diagnóstico</label>
                        <textarea id="diagnosis" name="diagnosis" rows="4" maxlength="10000" class="form-control @error('diagnosis') is-invalid @enderror">{{ old('diagnosis', $serviceOrder->diagnosis) }}</textarea>
                        @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="solution" class="form-label">Solução</label>
                        <textarea id="solution" name="solution" rows="4" maxlength="10000" class="form-control @error('solution') is-invalid @enderror">{{ old('solution', $serviceOrder->solution) }}</textarea>
                        @error('solution')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (['open' => 'Aberta', 'in_progress' => 'Em andamento', 'completed' => 'Concluída'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $serviceOrder->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Salvar alterações</button>
                </form>
            </div>
        </section>
    @endcan
</div>
@endsection
