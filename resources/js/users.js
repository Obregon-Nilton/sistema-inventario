// resources/js/users.js
document.addEventListener('DOMContentLoaded', () => {

    // ------------------------------
    // Elementos del DOM
    // ------------------------------
    const modal = document.getElementById("modal-user");
    const modalTitulo = document.getElementById("modalTitulo");

    const inputNombre = document.getElementById("nombreUsuario");
    const inputApellido = document.getElementById("apellidoUsuario");
    const inputFecha = document.getElementById("fechaNacimientoUsuario");
    const inputDni = document.getElementById("dniUsuario");
    const inputTelefono = document.getElementById("telefonoUsuario");
    const inputEmail = document.getElementById("emailUsuario");
    const inputPassword = document.getElementById("passwordUsuario");

    const btnGuardar = document.getElementById("btnGuardar");
    const btnCerrar = document.getElementById("btnCerrar");

    const tabla = document.getElementById("users-table");
    const plantillaFila = document.getElementById("plantilla-fila-user");

    let editId = null; // null = agregar, número = editar
    const mostrarToast = window.showAlert;

    // ------------------------------
    // Funciones
    // ------------------------------

    //FUNCION PARA OCULTAR AL EDITAR
    const mostrarCamposLogin = () => {
    document.querySelectorAll(".campo-login").forEach(e => e.style.display = "block");
    };

    const ocultarCamposLogin = () => {
    document.querySelectorAll(".campo-login").forEach(e => e.style.display = "none");
    };


    // Abrir modal para agregar nuevo usuario
    const abrirModalNuevo = () => {
        editId = null;
        modalTitulo.textContent = "AGREGAR USUARIO";

        mostrarCamposLogin();

        inputNombre.value = "";
        inputApellido.value = "";
        inputFecha.value = "";
        inputDni.value = "";
        inputTelefono.value = "";
        inputEmail.value = "";
        inputPassword.value = "";

        modal.style.display = "flex";
    };

    // Abrir modal para editar usuario
    const abrirModalEditar = async id => {
        try {
            const res = await axios.get(`/users/ver/${id}`);
            const usuario = res.data.data;

            editId = id;
            modalTitulo.textContent = "EDITAR USUARIO";

            ocultarCamposLogin();

            inputNombre.value = usuario.persona.nombre;
            inputApellido.value = usuario.persona.apellido;
            inputFecha.value = usuario.persona.fecha_nacimiento;
            inputDni.value = usuario.persona.dni;
            inputTelefono.value = usuario.persona.telefono;
            inputEmail.value = usuario.email;
            inputPassword.value = ""; // nunca mostrar contraseña real

            modal.style.display = "flex";
        } catch (error) {
            mostrarToast("No se pudo cargar el usuario", "error");
            console.error(error);
        }
    };

    // Cerrar modal
    const cerrarModal = () => modal.style.display = "none";

    // Guardar usuario (Agregar o Editar)
const guardarUsuario = async () => {
    // Datos comunes a ambos casos
    const datos = {
        nombre: inputNombre.value.trim(),
        apellido: inputApellido.value.trim(),
        fecha_nacimiento: inputFecha.value,
        dni: inputDni.value.trim(),
        telefono: inputTelefono.value.trim(),
    };

    // Validaciones obligatorias para todos
    if (!datos.nombre || !datos.apellido || !datos.fecha_nacimiento || !datos.dni || !datos.telefono) {
        mostrarToast("Todos los campos son obligatorios", "error");
        return;
    }

    if (datos.nombre.length < 3 || datos.apellido.length < 3) {
        mostrarToast("Nombre y apellido deben tener mínimo 3 caracteres", "error");
        return;
    }

    try {
        if (editId === null) {
            // Agregar usuario -> incluir email y password
            datos.email = inputEmail.value.trim();
            datos.password = inputPassword.value.trim();

            // Validar que email y password no estén vacíos al agregar
            if (!datos.email || !datos.password) {
                mostrarToast("Email y contraseña son obligatorios al agregar", "error");
                return;
            }

            await axios.post('/users/agregar', datos);
            mostrarToast("Usuario agregado correctamente", "success");
        } else {
            // Editar usuario -> no enviamos email ni password
            await axios.put(`/users/editar/${editId}`, datos);
            mostrarToast("Usuario actualizado correctamente", "success");
        }

        cerrarModal();
        listarUsuarios();
    } catch (error) {
        let mensaje = "Error guardando";

        if (error.response && error.response.data) {
            if (error.response.data.message) {
                mensaje = error.response.data.message;
            } else if (error.response.data.errors) {
                mensaje = Object.values(error.response.data.errors).flat().join(", ");
            }
        }

        mostrarToast(mensaje, "error");
        console.error(error);
    }
};


    // Eliminar usuario
    const eliminarUsuario = async id => {
        if (!confirm("¿Eliminar este usuario?")) return;

        try {
            await axios.delete(`/users/eliminar/${id}`);
            mostrarToast("Usuario eliminado", "success");
            listarUsuarios();
        } catch (error) {
            mostrarToast("Error eliminando usuario", "error");
            console.error(error);
        }
    };

    // Listar usuarios y renderizar usando template
    const listarUsuarios = async () => {
        try {
            const res = await axios.get('/users/listar'); // ✔ Ruta correcta

            const tbody = tabla.querySelector('tbody');
            tbody.innerHTML = '';

            res.data.data.forEach(usuario => {//recorre cada dato
                const clone = plantillaFila.content.cloneNode(true); 

                clone.querySelector('.user-id').textContent = usuario.id_user;
                clone.querySelector('.user-nombre').textContent = usuario.persona.nombre;
                clone.querySelector('.user-apellido').textContent = usuario.persona.apellido;
                clone.querySelector('.user-fecha').textContent = usuario.persona.fecha_nacimiento;
                clone.querySelector('.user-dni').textContent = usuario.persona.dni;
                clone.querySelector('.user-telefono').textContent = usuario.persona.telefono;
                clone.querySelector('.user-email').textContent = usuario.email;


                const btnEditar = clone.querySelector('.editar');
                const btnEliminar = clone.querySelector('.eliminar');

                btnEditar.dataset.id = usuario.id_user;
                btnEliminar.dataset.id = usuario.id_user;

                btnEditar.addEventListener('click', () => abrirModalEditar(usuario.id_user));
                btnEliminar.addEventListener('click', () => eliminarUsuario(usuario.persona.id_persona));

                tbody.appendChild(clone);
            });

        } catch (error) {
            mostrarToast("Error cargando usuarios", "error");
            console.error(error);
        }
    };

    // ------------------------------
    // Eventos
    // ------------------------------
    const btnAgregarUsuario = document.getElementById("btnAgregar");
    if (btnAgregarUsuario) {
        btnAgregarUsuario.addEventListener("click", abrirModalNuevo);
    }

    if (btnCerrar) {
        btnCerrar.addEventListener("click", cerrarModal);
    }

    if (btnGuardar) {
        btnGuardar.addEventListener("click", guardarUsuario);
    }

    // Inicializar lista de usuarios
    listarUsuarios();
});
