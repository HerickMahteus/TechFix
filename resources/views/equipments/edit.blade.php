@extends('layouts.app')

@section('title', 'Editar equipamento | TechFix')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Editar equipamento</h1>
    <p class="text-secondary mb-0">{{ $equipment->brand }} {{ $equipment->model }}</p>
</div>

@include('equipments._form', [
    'action' => route('equipments.update', $equipment),
    'method' => 'PUT',
    'submitLabel' => 'Salvar alterações',
])
@endsection
