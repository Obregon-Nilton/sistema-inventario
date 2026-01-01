// document.addEventListener('DOMContentLoaded', () => {
//     const form = document.getElementById('formRegister');
//     const mostrarToast = window.showAlert;

//     if (!form) return; // evita errores si el form no existe

//     form.addEventListener('submit', async e => {
//         e.preventDefault();

//         const datos = {
//             nombre: document.getElementById('registerNombre').value.trim(),
//             apellido: document.getElementById('registerApellido').value.trim(),
//             fecha_nacimiento: document.getElementById('registerFecha').value,
//             dni: document.getElementById('registerDni').value.trim(),
//             telefono: document.getElementById('registerTelefono').value.trim(),
//             email: document.getElementById('registerEmail').value.trim(),
//             password: document.getElementById('registerPassword').value.trim(),
//         };

//         // Validaciones simples
//         if (!datos.nombre || !datos.apellido || !datos.fecha_nacimiento || !datos.dni || !datos.telefono || !datos.email || !datos.password) {
//             mostrarToast("Todos los campos son obligatorios", "error");
//             return;
//         }

//         try {
//             const res = await axios.post('/users/agregar', datos);
//             mostrarToast("Usuario registrado correctamente", "success");

//             // limpiar formulario
//             form.reset();

//         } catch (error) {
//             let mensaje = "Error registrando usuario";
//             if (error.response && error.response.data) {
//                 if (error.response.data.message) mensaje = error.response.data.message;
//                 else if (error.response.data.errors) mensaje = Object.values(error.response.data.errors).flat().join(", ");
//             }
//             mostrarToast(mensaje, "error");
//             console.error(error);
//         }
//     });
// });
