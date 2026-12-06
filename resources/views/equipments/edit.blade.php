@extends('layouts.app')

@section('title', 'Editar equipamento | TechFix')

@section('content')
<div class="tf-page-heading">
    <div>
        <div class="tf-breadcrumb">Equipamentos&nbsp; / &nbsp;Editar</div>
        <h1 class="tf-page-title">Editar equipamento</h1>
        <p class="tf-page-description">{{ $equipment->brand }} {{ $equipment->model }}</p>
    </div>
</div>

@include('equipments._form', [
    'action' => route('equipments.update', $equipment),
    'method' => 'PUT',
    'submitLabel' => 'Salvar alterações',
])
@endsection
