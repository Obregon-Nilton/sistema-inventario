<!-- @extends('layouts.app')

@section('content')
<div class="register-container">
    <h2>Registrarse</h2>
    <form id="formRegister">
        @csrf
        <label>Nombre</label>
        <input type="text" id="registerNombre" name="nombre" required>
        <label>Apellido</label>
        <input type="text" id="registerApellido" name="apellido" required>
        <label>Fecha de Nacimiento</label>
        <input type="date" id="registerFecha" name="fecha_nacimiento" required>
        <label>DNI</label>
        <input type="text" id="registerDni" name="dni" required>
        <label>Teléfono</label>
        <input type="text" id="registerTelefono" name="telefono" required>
        <label>Email</label>
        <input type="email" id="registerEmail" name="email" required>
        <label>Contraseña</label>
        <input type="password" id="registerPassword" name="password" required>
        <button type="submit" id="btnRegister">Registrar</button>
    </form>
</div>
@endsection

@section('scripts')
@vite(['resources/js/register.js'])
@endsection -->
