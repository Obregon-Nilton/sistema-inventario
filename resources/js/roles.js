// resources/js/roles.js
document.addEventListener('DOMContentLoaded', () => {

    // ------------------------------
    // Elementos del DOM
    // ------------------------------
    const modal = document.getElementById("modal-rol");
    const inputNombre = document.getElementById("nombreRol");
    const btnGuardar = document.getElementById("btnGuardar");
    const btnCerrar = document.getElementById("btnCerrar");
    const tabla = document.getElementById("roles-table");
    const modalTitulo = document.getElementById("modalUserTitulo");
    const plantillaFila = document.getElementById("plantilla-fila-rol");

    // Si la tabla o plantilla no existen, no ejecutar nada
    if (!tabla || !plantillaFila) return;

    let editId = null; // null = agregar, número = editar
    const mostrarToast = window.showAlert;

    // ------------------------------
    // Funciones
    // ------------------------------

    // Abrir modal para agregar nuevo rol
    const abrirModalNuevo = () => {
        editId = null;
        modalTitulo.textContent = "AGREGAR ROL";
        inputNombre.value = "";
        modal.style.display = "flex";
    };

    // Abrir modal para editar rol
    const abrirModalEditar = async id => {
        try {
            const res = await axios.get(`/roles/ver/${id}`);
            const rol = res.data.data;

            editId = id;
            modalTitulo.textContent = "EDITAR ROL";
            inputNombre.value = rol.nombre;
            modal.style.display = "flex";
        } catch (error) {
            mostrarToast("No se pudo cargar el rol", "error");
            console.error(error);
        }
    };

    // Cerrar modal
    const cerrarModal = () => {
        if (modal) modal.style.display = "none";
    };

    // Guardar rol (Agregar o Editar)
    const guardarRol = async () => {
        const nombre = inputNombre.value.trim();

        if (nombre.length < 3) {
            mostrarToast("El nombre debe tener mínimo 3 caracteres", "error");
            return;
        }

        try {
            if (editId === null) {
                await axios.post('/roles/agregar', { nombre });
                mostrarToast("Rol agregado correctamente", "success");
            } else {
                await axios.put(`/roles/editar/${editId}`, { nombre });
                mostrarToast("Rol actualizado correctamente", "success");
            }

            cerrarModal();
            listarRoles();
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

    // Eliminar rol
    const eliminarRol = async id => {
        if (!confirm("¿Eliminar este rol?")) return;

        try {
            await axios.delete(`/roles/eliminar/${id}`);
            mostrarToast("Rol eliminado", "success");
            listarRoles();
        } catch (error) {
            mostrarToast("Error eliminando rol", "error");
            console.error(error);
        }
    };

    // Listar roles y renderizar usando template
    const listarRoles = async () => {
        try {
            const res = await axios.get('/roles/listar');
            const tbody = tabla.querySelector('tbody');

            if (!tbody) return; // evita error si no hay tbody
            tbody.innerHTML = '';

            res.data.data.forEach(rol => {
                const clone = plantillaFila.content.cloneNode(true);

                const tdId = clone.querySelector('.rol-id');
                const tdNombre = clone.querySelector('.rol-nombre');
                const btnEditar = clone.querySelector('.editar');
                const btnEliminar = clone.querySelector('.eliminar');

                if (tdId) tdId.textContent = rol.id_rol;
                if (tdNombre) tdNombre.textContent = rol.nombre;

                if (btnEditar) {
                    btnEditar.dataset.id = rol.id_rol;
                    btnEditar.addEventListener('click', () => abrirModalEditar(rol.id_rol));
                }
                if (btnEliminar) {
                    btnEliminar.dataset.id = rol.id_rol;
                    btnEliminar.addEventListener('click', () => eliminarRol(rol.id_rol));
                }

                tbody.appendChild(clone);
            });

        } catch (error) {
            mostrarToast("Error cargando roles", "error");
            console.error(error);
        }
    };

    // ------------------------------
    // Eventos
    // ------------------------------
    if (btnAgregarRol) {
        btnAgregarRol.addEventListener("click", abrirModalNuevo);
    }
    if (btnCerrar) {
        btnCerrar.addEventListener("click", cerrarModal);
    }
    if (btnGuardar) {
        btnGuardar.addEventListener("click", guardarRol);
    }

    // Inicializar lista de roles
    listarRoles();
});
