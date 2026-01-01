//resources/js/clientes.js
document.addEventListener('DOMContentLoaded', () => {

    //resources/views/components/modalUser.blade.php
    const modal = document.getElementById("modal-cliente");
    const modalTitulo = document.getElementById("modalTitulo");

    const nombre = document.getElementById("nombreCliente");
    const apellido = document.getElementById("apellidoCliente");
    const fecha = document.getElementById("fechaNacimientoCliente");
    const dni = document.getElementById("dniCliente");
    const telefono = document.getElementById("telefonoCliente");

    const btnGuardar = document.getElementById("btnGuardar");
    const btnCerrar = document.getElementById("btnCerrar");

    const tabla = document.getElementById("clientes-table");
    const plantillaFila = document.getElementById("plantilla-fila-cliente");

    let editId = null;
    const mensajeDinamico = window.showAlert;//window es global

    //FUNCIONES
    //ventana agregar
    const abrirModalNuevo = () => {
        editId = null;
        modalTitulo.textContent = "AGREGAR CLIENTE";//asigna texto
        nombre.value = "";
        apellido.value = "";
        fecha.value = "";
        dni.value = "";
        telefono.value = "";

        modal.style.display = "flex"; //Muestra el modal en pantalla y oculta visualmente lo demás.
    }

    //ventana editar
    const abrirModalEditar = async (id) => {
        try{
            const respuesta = await axios.get(`/clientes/ver/${id}`);
            const cliente = respuesta.data.data;

            editId = id;
            modalTitulo.textContent = "EDITAR CLIENTE";
            nombre.value = cliente.persona.nombre;
            apellido.value = cliente.persona.apellido;
            fecha.value = cliente.persona.fecha_nacimiento;
            dni.value = cliente.persona.dni;
            telefono.value = cliente.persona.telefono;

            modal.style.display = "flex";
        }catch(error){
            mensajeDinamico("No se pudo cargar el cliente ", "error");
            console.error(error);
        }
    }

    const cerrarModal = () => modal.style.display = "none";

    const guardarUsuario = async () => {
        const datos = {
        nombre: nombre.value.trim(),
        apellido: apellido.value.trim(),
        fecha_nacimiento: fecha.value,
        dni: dni.value.trim(),
        telefono: telefono.value.trim(),
        };

    if(Object.values(datos).some(valor => !valor)){
         mensajeDinamico("Todos los campos son obligatorio", "error");
        return;
    }

    if (datos.nombre.length < 3 || datos.apellido.length < 3) {
        mostrarToast("Nombre y apellido deben tener mínimo 3 caracteres", "error");
        return;
    }

    try{
        if(editId === null){
            await axios.post('/clientes/agregar',datos);
            mensajeDinamico("Cliente agregado con exíto ","success");
        }else{
            await axios.put(`/clientes/editar/${editId}`, datos);
            mensajeDinamico("Cliente modificado con exìto ","success");
        }

        cerrarModal();
        listarClientes();
    }catch(error){
        let mensaje = "Error guardado";

        if(error.response && error.response.data){
            if(error.response.data.message){
                mensaje = error.response.data.message;
            }else if(error.response.data.errors){
                mensaje = Object.values(error.response.data.errors).flat().join(", ");
            }
        }
        mensajeDinamico(mensaje, "error");
        console.error(error);
    }
    };

    const eliminarCliente = async (id) => {
        try{
            await axios.delete(`/clientes/eliminar/${id}`);
            mensajeDinamico("Cliente eliminado con exíto", "success");
            listarClientes();
        }catch(error){
            mensajeDinamico("Error al eliminar cliente ","error");
            console.error(error);
        }
    }

    const listarClientes = async () => {
        try{
            const respuesta = await axios.get("/clientes/listar");
            const tbody = tabla.querySelector('tbody'); // busca etiqueta tbody dentro de la tabla
            tbody.innerHTML = '';//limpia la tabla antes de volver a llenar

            respuesta.data.data.forEach(cliente => {
                //.content -> Accede al HTML interno del template
                //.cloneNode -> Crea una copia, para luego usar mismo formato para todo
                //(true) -> Copia todo perfecto, con hijos incluidos
                const clone = plantillaFila.content.cloneNode(true); //toma la fila de <template>
                clone.querySelector('.cliente-id').textContent = cliente.id_cliente;
                clone.querySelector('.cliente-nombre').textContent = cliente.persona.nombre;
                clone.querySelector('.cliente-apellido').textContent = cliente.persona.apellido;
                clone.querySelector('.cliente-fecha').textContent = cliente.persona.fecha_nacimiento;
                clone.querySelector('.cliente-dni').textContent = cliente.persona.dni;
                clone.querySelector('.cliente-telefono').textContent = cliente.persona.telefono;

                const btnEditar = clone.querySelector('.editar');
                const btnEliminar = clone.querySelector('.eliminar');

                btnEditar.dataset.id = cliente.id_cliente;//dataset es objeto q permite acceder a los atributos de data
                btnEliminar.dataset.id = cliente.id_cliente;

                btnEditar.addEventListener('click', () => abrirModalEditar(cliente.id_cliente));
                btnEliminar.addEventListener('click', () => eliminarCliente(cliente.persona.id_persona));

                tbody.appendChild(clone);//en cada ejecución crea una fila nueva para asinar datos y asi listar
            });
        }catch(error){
            mensajeDinamico("Error al cargar clientes ","error");
            console.error(error);
        }
    };

    //Eventos
    const btnAgregarCliente = document.getElementById("btnAgregar");
    if(btnAgregarCliente){
        btnAgregarCliente.addEventListener("click", abrirModalNuevo);
    }

    if(btnCerrar){
        btnCerrar.addEventListener("click", cerrarModal);
    }

    if(btnGuardar){
        btnGuardar.addEventListener("click", guardarUsuario);
    }

    listarClientes();
});
