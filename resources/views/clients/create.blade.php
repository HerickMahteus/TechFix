@extends('layouts.app')

@section('title', 'Novo cliente | TechFix')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Novo cliente</h1>
    <p class="text-secondary mb-0">Informe os dados do cliente.</p>
</div>

@include('clients._form', [
    'action' => route('clients.store'),
    'method' => 'POST',
    'submitLabel' => 'Cadastrar cliente',
])
@endsection
