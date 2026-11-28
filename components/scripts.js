// Componente de scripts global del sistema

// ── Protección CSRF ─────────────────────────────────────────
// Token publicado por el servidor en <meta name="csrf-token"> (components/links.php)
function csrfTokenActual() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : '';
}

// Envía una acción que modifica datos (eliminar, restaurar, aprobar) por POST
// con el token CSRF, en lugar de navegar por GET.
function enviarPost(url, datos = {}) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    Object.entries({ ...datos, csrf_token: csrfTokenActual() }).forEach(([nombre, valor]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = nombre;
        input.value = valor;
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
}
