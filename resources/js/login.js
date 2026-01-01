// document.addEventListener('DOMContentLoaded', () => {
//     const form = document.getElementById('formLogin');
//     if (!form) return;

//     const inputEmail = document.querySelector('input[name="email"]');
//     const inputPassword = document.querySelector('input[name="password"]');
//     const mostrarToast = window.showAlert;

//     form.addEventListener('submit', async (e) => {
//         e.preventDefault();

//         const email = inputEmail.value.trim();
//         const password = inputPassword.value.trim();

//         if (!email || !password) {
//             mostrarToast("Debe completar todos los campos", "error");
//             return;
//         }

//         try {
//             const res = await axios.post('/users/iniciar-sesion', { email, password });
//             mostrarToast("Ingreso exitoso", "success");

//             setTimeout(() => {
//                 window.location.href = '/roles/listar';
//             }, 1000);

//         } catch (error) {
//             let mensaje = "Credenciales incorrectas";
//             if (error.response && error.response.data && error.response.data.message) {
//                 mensaje = error.response.data.message;
//             }
//             mostrarToast(mensaje, "error");
//             console.error(error);
//         }
//     });
// });
