@extends('layouts.app')

@section('title', 'Clientes | TechFix')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Clientes</h1>
    <a class="btn btn-primary" href="{{ route('clients.create') }}">Novo cliente</a>
</div>

@if ($clients->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center text-secondary py-5">Nenhum cliente cadastrado.</div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>Equipamentos</th>
                        <th>Ordens</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $client->name }}</div>
                                <div class="small text-secondary">{{ $client->email ?: 'Sem e-mail' }}</div>
                            </td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->equipments_count }}</td>
                            <td>{{ $client->service_orders_count }}</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('clients.edit', $client) }}">Editar</a>
                                <form class="d-inline" method="POST" action="{{ route('clients.destroy', $client) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $clients->links() }}</div>
@endif
@endsection
