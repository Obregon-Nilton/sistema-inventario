<!-- viewa/pages/roles.blade.php vista unica para crud roles  -->
@extends('layouts.app')

@section('title', 'Gestión de Roles')

@section('content')
<h2 class="tipo">Roles</h2>

@include('components.alert')

<button id="btnAgregarRol" class="btn">Agregar</button>

<!-- Tabla de roles -->
@include('components.table', ['id' => 'roles-table', 'columns' => ['ID', 'Nombre', 'Acciones']])

<!-- Modal para agregar/editar rol -->
@include('components.modal', ['id' => 'modal-rol'])

<!-- Template de fila de rol -->
<template id="plantilla-fila-rol">
    <tr>
        <td class="rol-id"></td>
        <td class="rol-nombre"></td>
        <td>
            <button class="editar" id="btnEditar">Editar</button>
            <button class="eliminar" id="btnEliminar">Eliminar</button>
        </td>
    </tr>
</template>

@endsection

@section('scripts')
@vite(['resources/js/roles.js'])
@endsection



