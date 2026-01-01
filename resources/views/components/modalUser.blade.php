<!-- resources/views/components/modalUser.blade.php -->
<div id="modal-user" class="modal">
    <div class="modal-content">

        <h2 id="modalTitulo">Agregar Usuario</h2>

        <label for="nombreUsuario">Nombre:</label>
        <input type="text" id="nombreUsuario" placeholder="Ingrese el nombre">

        <label for="apellidoUsuario">Apellido:</label>
        <input type="text" id="apellidoUsuario" placeholder="Ingrese el apellido">

        <label for="fechaNacimientoUsuario">Fecha de Nacimiento:</label>
        <input type="date" id="fechaNacimientoUsuario">

        <label for="dniUsuario">DNI:</label>
        <input type="text" id="dniUsuario" placeholder="Ingrese el DNI">

        <label for="telefonoUsuario">Teléfono:</label>
        <input type="text" id="telefonoUsuario" placeholder="Ingrese el teléfono">

        <label for="emailUsuario" class="campo-login">Email:</label>
        <input type="email" id="emailUsuario" class="campo-login" placeholder="Ingrese el email">

        <label for="passwordUsuario" class="campo-login">Contraseña:</label>
        <input type="password" id="passwordUsuario" class="campo-login" placeholder="Ingrese la contraseña">


        <div style="margin-top: 1rem;" id="btn-formulario">
            <button id="btnGuardar" type="button" class="btn">Guardar</button>
            <button id="btnCerrar" type="button" class="btn">Cerrar</button>
        </div>

    </div>
</div>
