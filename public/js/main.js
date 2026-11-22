/**
 * Interacciones globales de interfaz - Acuicompani
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Botón flotante "Volver arriba"
    const btnScrollTop = document.getElementById('btn-scroll-top');

    if (btnScrollTop) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                btnScrollTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                btnScrollTop.classList.add('opacity-100', 'translate-y-0');
            } else {
                btnScrollTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                btnScrollTop.classList.remove('opacity-100', 'translate-y-0');
            }
        }, { passive: true });

        btnScrollTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 2. Toggle del menú móvil
    const btnMenu = document.getElementById('btn-menu-movil');
    const menuMovil = document.getElementById('menu-movil');

    if (btnMenu && menuMovil) {
        btnMenu.addEventListener('click', () => {
            menuMovil.classList.toggle('hidden');
        });
    }
});