<section class="tf-form-panel">
    <div class="tf-form-panel-heading">
        <h2>Informações do cliente</h2>
        <p>Os campos marcados com * são obrigatórios.</p>
    </div>
    <div class="tf-form-panel-body">
        <form method="POST" action="{{ $action }}">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label for="name" class="form-label">Nome <span class="tf-required">*</span></label>
                    <input id="name" name="name" value="{{ old('name', $client->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $client->email) }}"
                           class="form-control @error('email') is-invalid @enderror" maxlength="255">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label for="phone" class="form-label">Telefone <span class="tf-required">*</span></label>
                    <input id="phone" name="phone" value="{{ old('phone', $client->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror" required maxlength="255">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="address" class="form-label">Endereço</label>
                    <textarea id="address" name="address" rows="3" maxlength="10000"
                              class="form-control @error('address') is-invalid @enderror">{{ old('address', $client->address) }}</textarea>
                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('clients.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</section>
