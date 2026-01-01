<!-- resources/views/pages/almacen.blade.php -->
@extends('layouts.app')

@section('content')
<h2 class="tipo">Almacenes</h2>

@include('components.alert')

<button id="btnAgregar" class="btn">Agregar</button>

@include('components.table', [
    'id' => 'almacen-table',
    'columns' => ['ID', 'ALMACEN', 'ACCIONES']
    ])

@include('components/modalAlmacen')

<template id="plantilla-fila-almacen">
    <tr>
        <td class="almacen-id"></td>
        <td class="almacen-categoria"></td>
        <td>
            <button class="editar" id="btnEditar">Editar</button>
            <button class="eliminar" id="btnEliminar">Eliminar</button>
            <button class="administrar" id="btnAdministrar">Administrar</button>
        </td>
    </tr>
</template>

@endsection

@section('scripts')
@vite(['resources/js/almacenes.js'])
@endsection
