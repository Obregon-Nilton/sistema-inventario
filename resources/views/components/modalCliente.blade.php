<!-- resources/views/components/modalUser.blade.php -->
<div id="modal-cliente" class="modal">
    <div class="modal-content">

        <h2 id="modalTitulo">Agregar Cliente</h2>

        <label for="nombreCliente">Nombre:</label>
        <input type="text" id="nombreCliente" placeholder="Ingrese el nombre">

        <label for="apellidoCliente">Apellido:</label>
        <input type="text" id="apellidoCliente" placeholder="Ingrese el apellido">

        <label for="fechaNacimientoCliente">Fecha de Nacimiento:</label>
        <input type="date" id="fechaNacimientoCliente">

        <label for="dniCliente">DNI:</label>
        <input type="text" id="dniCliente" placeholder="Ingrese el DNI">

        <label for="telefonoCliente">Teléfono:</label>
        <input type="text" id="telefonoCliente" placeholder="Ingrese el teléfono">

        <div style="margin-top: 1rem;" id="btn-formulario">
            <button id="btnGuardar" type="button" class="btn">Guardar</button>
            <button id="btnCerrar" type="button" class="btn">Cerrar</button>
        </div>

    </div>
</div>
