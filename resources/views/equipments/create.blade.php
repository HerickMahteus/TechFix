@extends('layouts.app')

@section('title', 'Novo equipamento | TechFix')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Novo equipamento</h1>
    <p class="text-secondary mb-0">Associe o equipamento a um cliente existente.</p>
</div>

@include('equipments._form', [
    'action' => route('equipments.store'),
    'method' => 'POST',
    'submitLabel' => 'Cadastrar equipamento',
])
@endsection
