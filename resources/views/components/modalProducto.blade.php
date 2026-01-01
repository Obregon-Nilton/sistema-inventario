<!-- resources/views/components/modalProducto.blade.php -->
<div id="modal-producto" class="modal">
    <div class="modal-content">
        
        <h2 id="modalTitulo"></h2>

        <label for="nombre">Nombre: </label>
        <input type="text" id="nombre" placeholder="Ingrese el producto" required>

        <label for="precio">Precio: </label>
        <input type="number" id="precio" placeholder="S/ 00.00" required>

        <label for="stock">Stock: </label>
        <input type="number" id="stock" placeholder="00" required>

        <div style="margin-top: 1rem;" id="btn-formulario">
            <button id="btnGuardar" type="button" class="btn">Guardar</button>
            <button id="btnCerrar" type="button" class="btn">Cerrar</button>
        </div>

    </div>
</div>
