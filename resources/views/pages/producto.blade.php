<!-- resources/views/pages/producto.blade.php -->
@extends('layouts.app')

@section('content')
<h2 class="tipo">Productos</h2>

@include('components.alert')
<button id="btnAgregar" class="btn" data-almacen="{{$idAlmacen}}">Agregar</button>
<button id="volveMenu" class="btn">Almacén</button>

@include('components.table', [
    'id' => 'producto-table',
    'columns' => ['ID', 'PRODUCTO', 'PRECIO', 'STOCK', 'ACCIONES']
    ])

@include('components.modalProducto')

<template id="plantilla-fila-producto">
    <tr>
        <td class="producto-id"></td>
        <td class="producto-nombre"></td>
        <td class="producto-precio"></td>
        <td class="producto-stock"></td>
        <td>
            <button class="editar" id="btnEditar">Editar</button>
            <button class="eliminar" id="btnEliminar">Eliminar</button>
        </td>
    </tr>
</template>

@endsection

@section('scripts')
@vite(['resources/js/productos.js'])
@endsection
