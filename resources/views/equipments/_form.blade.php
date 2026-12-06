<section class="tf-form-panel">
    <div class="tf-form-panel-heading">
        <h2>Informações do equipamento</h2>
        <p>Os campos marcados com * são obrigatórios.</p>
    </div>
    <div class="tf-form-panel-body">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif
            <div class="row g-3">
                <div class="col-12">
                    <label for="client_id" class="form-label">Cliente <span class="tf-required">*</span></label>
                    <select id="client_id" name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                        <option value="">Selecione um cliente</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected((string) old('client_id', $equipment->client_id) === (string) $client->id)>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="category" class="form-label">Categoria <span class="tf-required">*</span></label>
                    <input id="category" name="category" value="{{ old('category', $equipment->category) }}"
                           class="form-control @error('category') is-invalid @enderror" required maxlength="255">
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="brand" class="form-label">Marca <span class="tf-required">*</span></label>
                    <input id="brand" name="brand" value="{{ old('brand', $equipment->brand) }}"
                           class="form-control @error('brand') is-invalid @enderror" required maxlength="255">
                    @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="model" class="form-label">Modelo <span class="tf-required">*</span></label>
                    <input id="model" name="model" value="{{ old('model', $equipment->model) }}"
                           class="form-control @error('model') is-invalid @enderror" required maxlength="255">
                    @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="serial_number" class="form-label">Número de série</label>
                    <input id="serial_number" name="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}"
                           class="form-control @error('serial_number') is-invalid @enderror" maxlength="255">
                    @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('equipments.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</section>
