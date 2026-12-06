@extends('layouts.app')

@section('title', 'Novo equipamento | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Equipamentos&nbsp; / &nbsp;Novo equipamento</div>
        <h1 class="tf-page-title">Novo equipamento</h1>
        <p class="tf-page-description">Associe o equipamento a um cliente existente.</p>
    </div>
</div>

@include('equipments._form', [
    'action' => route('equipments.store'),
    'method' => 'POST',
    'submitLabel' => 'Cadastrar equipamento',
])
@endsection
