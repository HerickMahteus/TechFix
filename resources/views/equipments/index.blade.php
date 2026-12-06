@extends('layouts.app')

@section('title', 'Equipamentos | TechFix')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Equipamentos</h1>
    <a class="btn btn-primary" href="{{ route('equipments.create') }}">Novo equipamento</a>
</div>

@if ($equipments->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center text-secondary py-5">Nenhum equipamento cadastrado.</div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Equipamento</th>
                        <th>Cliente</th>
                        <th>Número de série</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($equipments as $equipment)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $equipment->brand }} {{ $equipment->model }}</div>
                                <div class="small text-secondary">{{ $equipment->category }}</div>
                            </td>
                            <td>{{ $equipment->client->name }}</td>
                            <td>{{ $equipment->serial_number ?: '—' }}</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('equipments.edit', $equipment) }}">Editar</a>
                                <form class="d-inline" method="POST" action="{{ route('equipments.destroy', $equipment) }}">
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
    <div class="mt-4">{{ $equipments->links() }}</div>
@endif
@endsection
