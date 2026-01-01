//resources/js/productos.js

document.addEventListener("DOMContentLoaded", () =>{

    const modal = document.getElementById("modal-producto");
    const modalTitulo = document.getElementById("modalTitulo");

    const nombre = document.getElementById("nombre");
    const precio = document.getElementById("precio");
    const stock = document.getElementById("stock");

    const btnGuardar = document.getElementById("btnGuardar");
    const btnCerrar = document.getElementById("btnCerrar");

    const tabla = document.getElementById("producto-table");
    const plantillaFila = document.getElementById("plantilla-fila-producto");

    let editId = null;
    let almacenId = null;
    const mensajeDinamico = window.showAlert;

    const abrirModalAgregar = (idAlmacen) => {
        editId = null;
        almacenId = idAlmacen;
        modalTitulo.textContent = "AGREGAR PRODUCTO";
        nombre.value = "";
        precio.value = "";
        stock.value = "";
        modal.style.display = "flex";
    }

    const abrirModalEditar = async (idProducto) => {
        try{
            const respuesta = await axios.get(`/productos/ver/${idProducto}`);
            const producto = respuesta.data.data;

            editId = idProducto;
            modalTitulo.textContent = "EDITAR PRODUCTO";
            nombre.value = producto.nombre;
            precio.value = producto.precio;
            stock.value = producto.stock;
            modal.style.display = "flex";
        }catch(error){
            mensajeDinamico("No se pudo cargar el producto ", "error");
            console.error(error);
        }
    }

    const cerrarModal = () => {
        modal.style.display = "none";
    }

    const guardarProducto = async() => {
        const datos = {
            nombre: nombre.value.trim(),
            precio: parseFloat(precio.value),
            stock: parseInt(stock.value,10)
        };
        if(Object.values(datos).some(valor => !valor)){
            mensajeDinamico("Todo los campos son obligatorios ", "error");
            return;
        }
        try{
            if(editId === null){
                await axios.post(`/productos/agregar/${almacenId}`, datos);
                mensajeDinamico("Producto agregado con exíto", "success");
            }else{
                await axios.put(`/productos/editar/${editId}`, datos);
                mensajeDinamico("Producto modificado con exíto", "success");
            }
            cerrarModal();
            listarProductos(almacenId);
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
    }

    const eliminarProducto = async(idProducto)=>{
        try{
            await axios.delete(`/productos/eliminar/${idProducto}`);
            mensajeDinamico("Producto eliminado con exíto", "success");
            listarProductos(almacenId);
        }catch(error){
            mensajeDinamico("Error al eliminar producto ","error");
            console.error(error);
        }
    }

    const listarProductos = async(idAlmacen) => {
        almacenId = idAlmacen;
        try{
            const respuesta = await axios.get(`/productos/listar/${almacenId}`);
            const tbody = tabla.querySelector('tbody');
            tbody.innerHTML = '';

            respuesta.data.data.forEach(producto => {
                const clone = plantillaFila.content.cloneNode(true);
                clone.querySelector('.producto-id').textContent = producto.id_producto;
                clone.querySelector('.producto-nombre').textContent = producto.nombre;
                clone.querySelector('.producto-precio').textContent = "S/ "+producto.precio;
                clone.querySelector('.producto-stock').textContent = producto.stock;

                const btnEditar = clone.querySelector('.editar');
                const btnEliminar = clone.querySelector('.eliminar');

                btnEditar.dataset.id = producto.id_producto;//dataset es objeto q permite acceder a los atributos de data
                btnEliminar.dataset.id = producto.id_producto;

                btnEditar.addEventListener('click', () => abrirModalEditar(producto.id_producto));
                btnEliminar.addEventListener('click', () => eliminarProducto(producto.id_producto));

                tbody.appendChild(clone);

            });
        }catch(error){
            mensajeDinamico("Error al cargar productos", "error");
            console.error(error);
        }
    }

    const btnAgregarProducto = document.getElementById("btnAgregar");
         if(btnAgregarProducto){
             btnAgregarProducto.addEventListener("click", () => {
             const idAlmacen = btnAgregarProducto.dataset.almacen; // lee el data-almacen
             abrirModalAgregar(idAlmacen);
        });
     }


    if(btnCerrar){
        btnCerrar.addEventListener("click", cerrarModal);
    }

    if(btnGuardar){
        btnGuardar.addEventListener("click", guardarProducto);
    }

    const idAlmacen = btnAgregarProducto?.dataset.almacen;
        if(idAlmacen){
        listarProductos(idAlmacen);
    }


    const btnVolverMenu = document.getElementById("volveMenu");
        if(btnVolverMenu){
            btnVolverMenu.addEventListener("click", () => {
            // Redirige al CRUD de almacenes
            window.location.href = "/almacenes";
        });
    }


});
