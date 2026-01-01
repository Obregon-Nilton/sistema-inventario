import './bootstrap';
import axios from 'axios';

// ------------------------
// CONFIGURACIÓN GLOBAL AXIOS
// ------------------------
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['Accept'] = 'application/json';
window.axios.defaults.headers.common['Content-Type'] = 'application/json';

// Token CSRF
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error("CSRF token not found!");
}

// ------------------------
// ALERTA GLOBAL (TOAST)
// ------------------------
window.showAlert = function (message, type = "success") {
    const toast = document.getElementById("toast");
    if (!toast) return;

    toast.textContent = "";

    const icon = document.createElement("span");
    icon.textContent = type === "error" ? "⚠️" : "✅";

    const text = document.createElement("span");
    text.textContent = message;

    toast.appendChild(icon);
    toast.appendChild(text);

    toast.classList.remove("success", "error", "show");
    toast.classList.add(type, "show");

    setTimeout(() => toast.classList.remove("show"), 3000);
};
