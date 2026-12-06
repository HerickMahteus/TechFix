@extends('layouts.app')

@section('title', 'Equipamentos | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Visão geral&nbsp; / &nbsp;Equipamentos</div>
        <h1 class="tf-page-title">Equipamentos</h1>
        <p class="tf-page-description">Todos os computadores e notebooks em um só lugar.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('equipments.create') }}">＋&nbsp; Novo equipamento</a>
</div>

@if ($equipments->isEmpty())
    <div class="tf-empty-state">
        <h2>Nenhum equipamento cadastrado</h2>
        <p>Cadastre equipamentos e associe-os aos clientes.</p>
        <a class="btn btn-primary" href="{{ route('equipments.create') }}">Cadastrar equipamento</a>
    </div>
@else
    <section class="tf-panel tf-table-panel" aria-labelledby="equipment-table-title">
        <div class="tf-panel-heading">
            <div>
                <h2 id="equipment-table-title">Todos os equipamentos</h2>
                <p>{{ $equipments->total() }} {{ $equipments->total() === 1 ? 'equipamento cadastrado' : 'equipamentos cadastrados' }}</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Número de série</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($equipments as $equipment)
                        <tr>
                            <td><span class="tf-table-primary">{{ $equipment->client->name }}</span></td>
                            <td>{{ $equipment->category }}</td>
                            <td>{{ $equipment->brand }}</td>
                            <td>{{ $equipment->model }}</td>
                            <td>{{ $equipment->serial_number ?: '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a class="tf-text-action" href="{{ route('equipments.edit', $equipment) }}">Editar</a>
                                <form class="d-inline ms-3" method="POST" action="{{ route('equipments.destroy', $equipment) }}">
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
    <div class="mt-4">{{ $equipments->links() }}</div>
@endif
@endsection
