<!-- resources/views/pages/users.blade.php -->
@extends('layouts.app')

@section('content')
<h2 class="tipo">Usuarios</h2>

@include('components.alert')

<button id="btnAgregar" class="btn">Agregar</button>

@include('components.table', [
    'id' => 'users-table',
    'columns' => ['ID', 'Nombre', 'Apellido', 'Fecha Nacimiento', 'DNI', 'Teléfono', 'Email', 'Acciones']
])

<!-- Modal para agregar/editar usuario -->
@include('components/modalUser')

<!-- Template de fila de usuario -->
<template id="plantilla-fila-user">
    <tr>
        <td class="user-id"></td>
        <td class="user-nombre"></td>
        <td class="user-apellido"></td>
        <td class="user-fecha"></td>
        <td class="user-dni"></td>
        <td class="user-telefono"></td>
        <td class="user-email"></td>
        <td>
            <button class="editar" id="btnEditar">Editar</button>
            <button class="eliminar" id="btnEliminar">Eliminar</button>
        </td>
    </tr>
</template>

@endsection

@section('scripts')
@vite(['resources/js/users.js'])
@endsection
