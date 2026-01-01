document.addEventListener('DOMContentLoaded', () => {
    const menuBtns = document.querySelectorAll('.menu-btn');

    menuBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const submenu = btn.nextElementSibling;

            // Cerrar todos los submenús excepto el actual
            document.querySelectorAll('.submenu').forEach(sm => {
                if (sm !== submenu) {
                    sm.classList.remove('open');
                }
            });

            // Alternar el submenú clickeado
            submenu.classList.toggle('open');
        });
    });
});
