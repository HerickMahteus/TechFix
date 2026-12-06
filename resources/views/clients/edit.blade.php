@extends('layouts.app')

@section('title', 'Editar cliente | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Clientes&nbsp; / &nbsp;Editar</div>
        <h1 class="tf-page-title">Editar cliente</h1>
        <p class="tf-page-description">{{ $client->name }}</p>
    </div>
</div>

@include('clients._form', [
    'action' => route('clients.update', $client),
    'method' => 'PUT',
    'submitLabel' => 'Salvar alterações',
])
@endsection
