<!-- views/components/modal.blade.php formulario para agregar o editar
     se maneja directamente desde el JS para llenarla dinámicamente.-->
<div id="modal-rol" class="modal">
    <div class="modal-content">

        <h2 id="modalUserTitulo">Agregar Rol</h2>

        <label for="nombreRol">Nombre del Rol:</label>
        <input type="text" id="nombreRol" placeholder="Ingrese el nombre">

        <div>
            <button id="btnGuardar" type="button" class="editar">Guardar</button>
            <button id="btnCerrar" type="button" class="eliminar">Cerrar</button>
        </div>

    </div>
</div>

