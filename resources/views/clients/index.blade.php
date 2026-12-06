@extends('layouts.app')

@section('title', 'Clientes | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Visão geral&nbsp; / &nbsp;Clientes</div>
        <h1 class="tf-page-title">Clientes</h1>
        <p class="tf-page-description">Organize os contatos da sua assistência.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('clients.create') }}">＋&nbsp; Novo cliente</a>
</div>

@if ($clients->isEmpty())
    <div class="tf-empty-state">
        <h2>Nenhum cliente cadastrado</h2>
        <p>Cadastre o primeiro cliente para organizar os atendimentos.</p>
        <a class="btn btn-primary" href="{{ route('clients.create') }}">Cadastrar cliente</a>
    </div>
@else
    <section class="tf-panel tf-table-panel" aria-labelledby="clients-table-title">
        <div class="tf-panel-heading">
            <div>
                <h2 id="clients-table-title">Todos os clientes</h2>
                <p>{{ $clients->total() }} {{ $clients->total() === 1 ? 'cliente cadastrado' : 'clientes cadastrados' }}</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>E-mail</th>
                        <th>Equipamentos</th>
                        <th>Ordens</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr>
                            <td>
                                <span class="tf-table-primary">{{ $client->name }}</span>
                            </td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->email ?: '—' }}</td>
                            <td>{{ $client->equipments_count }}</td>
                            <td>{{ $client->service_orders_count }}</td>
                            <td class="text-end text-nowrap">
                                <a class="tf-text-action" href="{{ route('clients.edit', $client) }}">Editar</a>
                                <form class="d-inline ms-3" method="POST" action="{{ route('clients.destroy', $client) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="tf-text-action tf-text-danger" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-4">{{ $clients->links() }}</div>
@endif
@endsection
