@extends('layouts.app')

@section('title', 'Editar cliente | TechFix')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-1">Editar cliente</h1>
    <p class="text-secondary mb-0">{{ $client->name }}</p>
</div>

@include('clients._form', [
    'action' => route('clients.update', $client),
    'method' => 'PUT',
    'submitLabel' => 'Salvar alterações',
])
@endsection
