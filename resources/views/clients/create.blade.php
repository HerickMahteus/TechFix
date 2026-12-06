@extends('layouts.app')

@section('title', 'Novo cliente | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Clientes&nbsp; / &nbsp;Novo cliente</div>
        <h1 class="tf-page-title">Novo cliente</h1>
        <p class="tf-page-description">Informe os dados do cliente.</p>
    </div>
</div>

@include('clients._form', [
    'action' => route('clients.store'),
    'method' => 'POST',
    'submitLabel' => 'Cadastrar cliente',
])
@endsection
