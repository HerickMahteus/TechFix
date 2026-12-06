@extends('layouts.app')

@section('title', 'Nova ordem de serviço | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Ordens de serviço&nbsp; / &nbsp;Nova ordem</div>
        <h1 class="tf-page-title">Nova ordem de serviço</h1>
        <p class="tf-page-description">Preencha as informações para iniciar o atendimento.</p>
    </div>
    <a class="btn btn-outline-primary tf-back-button" href="{{ route('service-orders.index') }}">←&nbsp; Voltar para ordens</a>
</div>

<div class="tf-order-create-grid">
    <section class="tf-form-panel">
        <div class="tf-form-panel-heading">
            <h2>Informações do atendimento</h2>
            <p>Os campos marcados com * são obrigatórios.</p>
        </div>
        <div class="tf-form-panel-body">
            <form method="POST" action="{{ route('service-orders.store') }}">
                @csrf
                <div class="row g-4">
                    <div class="col-12">
                        <label for="client_id" class="form-label">Cliente <span class="tf-required">*</span></label>
                        <select id="client_id" name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                            <option value="">Selecione um cliente</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if ($clients->isEmpty())
                            <div class="form-text">Cadastre um cliente antes de abrir uma ordem.</div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="equipment_id" class="form-label">Equipamento <span class="tf-required">*</span></label>
                        <select id="equipment_id" name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" required>
                            <option value="">Selecione um equipamento</option>
                            @foreach ($equipments as $equipment)
                                <option value="{{ $equipment->id }}"
                                        data-client-id="{{ $equipment->client_id }}"
                                        data-client-name="{{ $equipment->client->name }}"
                                        data-equipment-label="{{ $equipment->category }} · {{ $equipment->brand }} {{ $equipment->model }}"
                                        @selected((string) old('equipment_id') === (string) $equipment->id)>
                                    {{ $equipment->client->name }} — {{ $equipment->category }} {{ $equipment->brand }} {{ $equipment->model }}
                                </option>
                            @endforeach
                        </select>
                        @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Equipamentos vinculados ao cliente selecionado.</div>
                        @if ($equipments->isEmpty())
                            <div class="form-text">Cadastre um equipamento antes de abrir uma ordem.</div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label for="issue_description" class="form-label">Defeito relatado <span class="tf-required">*</span></label>
                        <textarea id="issue_description" name="issue_description" rows="4" maxlength="10000"
                                  class="form-control @error('issue_description') is-invalid @enderror" required>{{ old('issue_description') }}</textarea>
                        @error('issue_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="technician_id" class="form-label">Técnico responsável <span class="tf-optional">(opcional)</span></label>
                        <select id="technician_id" name="technician_id" class="form-select @error('technician_id') is-invalid @enderror">
                            <option value="">Sem atribuição</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}" @selected((string) old('technician_id') === (string) $technician->id)>{{ $technician->name }}</option>
                            @endforeach
                        </select>
                        @error('technician_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="tf-form-actions">
                    <span>Confira os dados antes de cadastrar a ordem.</span>
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-primary" href="{{ route('service-orders.index') }}">Cancelar</a>
                        <button class="btn btn-primary" type="submit" @disabled($clients->isEmpty() || $equipments->isEmpty())>Cadastrar ordem</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <aside class="tf-order-summary">
        <h2>Resumo da ordem</h2>
        <span class="tf-summary-label">STATUS INICIAL</span>
        <x-status-badge status="open" />
        <div class="tf-summary-divider"></div>
        <div class="tf-summary-item">
            <span>Cliente</span>
            <strong id="summary-client">Selecione um cliente</strong>
        </div>
        <div class="tf-summary-item">
            <span>Equipamento</span>
            <strong id="summary-equipment">Selecione um equipamento</strong>
        </div>
        <p class="tf-summary-note">O código da ordem será gerado automaticamente após o cadastro.</p>
    </aside>
</div>

<script>
    const clientSelect = document.getElementById('client_id');
    const equipmentSelect = document.getElementById('equipment_id');
    const clientSummary = document.getElementById('summary-client');
    const equipmentSummary = document.getElementById('summary-equipment');

    function filterEquipmentsByClient() {
        const selectedClient = clientSelect.options[clientSelect.selectedIndex];
        clientSummary.textContent = selectedClient && selectedClient.value
            ? selectedClient.textContent.trim()
            : 'Selecione um cliente';

        Array.from(equipmentSelect.options).forEach((option) => {
            if (!option.value) return;

            const belongsToClient = option.dataset.clientId === clientSelect.value;
            option.hidden = !belongsToClient;
            option.disabled = !belongsToClient;

            if (!belongsToClient && option.selected) {
                equipmentSelect.value = '';
            }
        });

        const selectedEquipment = equipmentSelect.options[equipmentSelect.selectedIndex];
        equipmentSummary.textContent = selectedEquipment && selectedEquipment.value
            ? selectedEquipment.dataset.equipmentLabel
            : 'Selecione um equipamento';
    }

    clientSelect.addEventListener('change', filterEquipmentsByClient);
    filterEquipmentsByClient();
</script>
@endsection
