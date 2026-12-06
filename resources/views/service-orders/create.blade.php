@extends('layouts.app')

@section('title', 'Nova ordem de serviço | TechFix')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Nova ordem de serviço</h1>
    <p class="text-secondary mb-0">O código será gerado automaticamente e o status inicial será aberta.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('service-orders.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="client_id" class="form-label">Cliente</label>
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
                <div class="col-12 col-md-6">
                    <label for="equipment_id" class="form-label">Equipamento</label>
                    <select id="equipment_id" name="equipment_id" class="form-select @error('equipment_id') is-invalid @enderror" required>
                        <option value="">Selecione um equipamento</option>
                        @foreach ($equipments as $equipment)
                            <option value="{{ $equipment->id }}" data-client-id="{{ $equipment->client_id }}"
                                    @selected((string) old('equipment_id') === (string) $equipment->id)>
                                {{ $equipment->client->name }} — {{ $equipment->category }} {{ $equipment->brand }} {{ $equipment->model }}
                            </option>
                        @endforeach
                    </select>
                    @error('equipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($equipments->isEmpty())
                        <div class="form-text">Cadastre um equipamento antes de abrir uma ordem.</div>
                    @endif
                </div>
                <div class="col-12">
                    <label for="issue_description" class="form-label">Descrição do defeito</label>
                    <textarea id="issue_description" name="issue_description" rows="4" maxlength="10000"
                              class="form-control @error('issue_description') is-invalid @enderror" required>{{ old('issue_description') }}</textarea>
                    @error('issue_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="technician_id" class="form-label">Técnico responsável <span class="text-secondary">(opcional)</span></label>
                    <select id="technician_id" name="technician_id" class="form-select @error('technician_id') is-invalid @enderror">
                        <option value="">Sem atribuição</option>
                        @foreach ($technicians as $technician)
                            <option value="{{ $technician->id }}" @selected((string) old('technician_id') === (string) $technician->id)>{{ $technician->name }}</option>
                        @endforeach
                    </select>
                    @error('technician_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary" type="submit" @disabled($clients->isEmpty() || $equipments->isEmpty())>Criar ordem</button>
                <a class="btn btn-outline-secondary" href="{{ route('service-orders.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
    const clientSelect = document.getElementById('client_id');
    const equipmentSelect = document.getElementById('equipment_id');

    function filterEquipmentsByClient() {
        Array.from(equipmentSelect.options).forEach((option) => {
            if (!option.value) return;

            const belongsToClient = option.dataset.clientId === clientSelect.value;
            option.hidden = !belongsToClient;
            option.disabled = !belongsToClient;

            if (!belongsToClient && option.selected) {
                equipmentSelect.value = '';
            }
        });
    }

    clientSelect.addEventListener('change', filterEquipmentsByClient);
    filterEquipmentsByClient();
</script>
@endsection
