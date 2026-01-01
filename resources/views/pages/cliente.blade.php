<!-- resources/views/pages/cliente.blade.php -->
@extends('layouts.app')

@section('content')
<h2 class="tipo">Clientes</h2>

@include('components.alert')

<button id="btnAgregar" class="btn">Agregar</button>

@include('components.table', [
    'id' => 'clientes-table',
    'columns' => ['ID', 'Nombre', 'Apellido', 'Fecha Nacimiento', 'DNI', 'Teléfono', 'Acciones']
])

@include('components/modalCliente')

<template id="plantilla-fila-cliente">
    <tr>
        <td class="cliente-id"></td>
        <td class="cliente-nombre"></td>
        <td class="cliente-apellido"></td>
        <td class="cliente-fecha"></td>
        <td class="cliente-dni"></td>
        <td class="cliente-telefono"></td>
        <td>
            <button class="editar" id="btnEditar">Editar</button>
            <button class="eliminar" id="btnEliminar">Eliminar</button>
        </td>
    </tr>
</template>

@endsection
@section('scripts')
@vite(['resources/js/clientes.js'])
@endsection

