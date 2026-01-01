// resources/js/almacenes.js

document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById("modal-almacen");
    const modalTitulo = document.getElementById("modalTitulo");

    const inputAlmacen = document.getElementById("almacen");

    const btnGuardar = document.getElementById("btnGuardar")
    const btnCerrar = document.getElementById("btnCerrar");

    const tabla = document.getElementById("almacen-table");
    const plantillaFila = document.getElementById("plantilla-fila-almacen");

    let editId = null;
    const mensajeDinamico = window.showAlert;

    const abrirModalNuevo = () => {
        editId = null;
        modalTitulo.textContent = "AGREGAR ALMACEN";
        inputAlmacen.value = "";
        modal.style.display = "flex";
    };

    const abrirModalEditar = async(id) => {
        try{
            const respuesta = await axios.get(`/almacenes/ver/${id}`);
            const almacen = respuesta.data.data;

            editId = id;
            modalTitulo.textContent = "EDITAR ALMACEN";
            inputAlmacen.value = almacen.categoria;
            modal.style.display = "flex";
        }catch(error){
            mensajeDinamico("No se puedo cargar el almacen ", "error");
            console.error(error);
        }
    };

    const cerrarModal = () => modal.style.display = "none";

    const guardarAlmacen = async () => {
        const datos = {
            categoria: inputAlmacen.value.trim()
        };

        if(!datos.categoria){
            mensajeDinamico("Todo los campos son obligatorios ", "error");
            return;
        }
        try{
            if(editId === null){
                await axios.post('/almacenes/agregar', datos);
                mensajeDinamico("Almacén agregado con exíto ","success");
            }else{
                await axios.put(`/almacenes/editar/${editId}`, datos);
                mensajeDinamico("Almacén actualizado con exíto ","success");
            }
            cerrarModal();
            listarAlmacenes();
        }catch(error){
        let mensaje = "Error guardando";

        if (error.response && error.response.data) {
            if (error.response.data.message) {
                mensaje = error.response.data.message;
            } else if (error.response.data.errors) {
                mensaje = Object.values(error.response.data.errors).flat().join(", ");
            }
        }

        mensajeDinamico(mensaje, "error");
        console.error(error);
        }
    }

    const eliminarAlmacen = async(id) => {
        try{
            await axios.delete(`/almacenes/eliminar/${id}`);
            mensajeDinamico("Almacén eliminado con exíto ","success");
            listarAlmacenes();
        }catch(error){
            mensajeDinamico("Ocurrío un error al intentar eliminar Almacén ","error");
            console.error(error);
        }
    };

    const navegarEnProducto = (idAlmacen) => {
    // Redirige a la vista de productos
    window.location.href = `/productos?almacen=${idAlmacen}`;
};



    const listarAlmacenes = async() => {
        try{
            const respuesta = await axios.get("/almacenes/listar");
            const tbody = tabla.querySelector('tbody');
            tbody.innerHTML = '';

            respuesta.data.data.forEach(almacen => {
                const clone = plantillaFila.content.cloneNode(true);
                clone.querySelector('.almacen-id').textContent = almacen.id_almacen;
                clone.querySelector('.almacen-categoria').textContent = almacen.categoria;

                const btnEditar = clone.querySelector('.editar');
                const btnEliminar = clone.querySelector('.eliminar');
                const btnAdministrar = clone.querySelector('.administrar');

                btnEditar.dataset.id = almacen.id_almacen;
                btnEliminar.dataset.id = almacen.id_almacen;
                btnAdministrar.dataset.id = almacen.id_almacen;

                btnEditar.addEventListener('click', () => abrirModalEditar(almacen.id_almacen));
                btnEliminar.addEventListener('click', () => eliminarAlmacen(almacen.id_almacen));
                btnAdministrar.addEventListener('click', () => navegarEnProducto(almacen.id_almacen));
                tbody.appendChild(clone);

            });
        }catch(error){
            mensajeDinamico("Error cargando almacenes ","error");
            console.error(error);
        }
    };

    const btnAgregarAlmacen = document.getElementById("btnAgregar");

    if(btnAgregarAlmacen){
        btnAgregarAlmacen.addEventListener("click", abrirModalNuevo);
    }

    if(btnCerrar){
        btnCerrar.addEventListener("click", cerrarModal);
    }

    if(btnGuardar){
        btnGuardar.addEventListener("click", guardarAlmacen);
    }

    listarAlmacenes();

});
