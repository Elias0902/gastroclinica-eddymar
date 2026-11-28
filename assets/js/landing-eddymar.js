// Mantiene el año actualizado, recuerda el servicio elegido y cierra el menú móvil.
document.addEventListener('DOMContentLoaded', function () {
    const year = document.getElementById('year');
    if (year) year.textContent = new Date().getFullYear();

    const appointmentLink = document.getElementById('whatsapp-cita');
    const selectedService = document.getElementById('servicio-seleccionado');
    document.querySelectorAll('.service-link').forEach(function (link) {
        link.addEventListener('click', function () {
            const service = link.dataset.service;
            const message = 'Hola, quisiera consultar la disponibilidad para una cita de ' + service + '.';
            appointmentLink.href = 'https://wa.me/584121274990?text=' + encodeURIComponent(message);
            selectedService.textContent = 'Servicio de interés: ' + service;
            selectedService.hidden = false;
        });
    });

    const menu = document.getElementById('menuPrincipal');
    if (!menu || !window.bootstrap) return;
    menu.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function () {
            if (menu.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(menu).hide();
        });
    });
});
