// Funciones AJAX para notificaciones

function ObtenerNotificacion(id) {
    fetch('index.php?url=notificaciones&action=obtener&ID=' + id)
        .then(response => response.json())
        .then(data => {
            if (data) {
                document.getElementById('id').value = data.id_notificaciones;
                document.getElementById('idUsuarioEdit').value = data.id_usuario;
                document.getElementById('descripcionNotificacionEdit').value = data.descripcion_notificacion;
                document.getElementById('enlaceNotificacionEdit').value = data.enlace;
            }
        })
        .catch(error => {
            console.error('Error al obtener la notificacion:', error);
            alert('Error al obtener la notificacion');
        });
}

function EliminarNotificacion(event, id) {
    event.preventDefault();
    
    const url = "index.php?url=notificaciones&action=eliminar&ID=" + id;
    
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Deseas eliminar la notificación. No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        } else {
            Swal.fire({
                title: 'Cancelado',
                text: 'Se canceló la acción.',
                icon: 'info',
                timer: 1800,
                timerProgressBar: true,
            });
        }
    });
    
    return false;
}

function LimpiarLeidas() {
    Swal.fire({
        title: '¿Limpiar notificaciones leídas?',
        text: 'Se eliminarán todas las notificaciones que ya marcaste como leídas.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6c757d',
        cancelButtonColor: '#cc1d1d',
        confirmButtonText: 'Sí, limpiar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('index.php?url=notificaciones&action=limpiar_notificaciones', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'solo_leidas=1'
            })
            .then(r => r.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        title: '¡Limpio!',
                        text: data.msj,
                        icon: 'success',
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ title: 'Error', text: data.msj, icon: 'error' });
                }
            });
        }
    });
}

function modificarTodasNotificaciones() {
    Swal.fire({
        title: '¿Marcar todas como leídas?',
        text: '¿Deseas pasar a todas como listas o leídas?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, modificar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('index.php?url=notificaciones&action=marcar_todo_visto', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        title: '¡Listo!',
                        text: 'Todas las notificaciones se han marcado como leídas.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ title: 'Error', text: data.msj, icon: 'error' });
                }
            })
            .catch(() => Swal.fire({ title: 'Error', text: 'Error de conexión', icon: 'error' }));
        } else {
            Swal.fire({
                title: 'Cancelado',
                text: 'Se canceló la acción.',
                icon: 'info',
                timer: 1800,
                timerProgressBar: true,
            });
        }
    });
}

function MarcarComoLeida(event, id) {
    event.preventDefault();

    Swal.fire({
        title: '¿Marcar como Leída?',
        text: '¿Deseas marcar esta notificación como leída?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, marcar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('index.php?url=notificaciones&action=marcar_vista', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id=' + id
            })
            .then(r => r.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        title: '¡Marcada!',
                        text: data.msj,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire({ title: 'Error', text: data.msj, icon: 'error' });
                }
            })
            .catch(() => Swal.fire({ title: 'Error', text: 'Error de conexión', icon: 'error' }));
        }
    });
}

function VerNotificacion(event, id, enlace) {
    event.preventDefault();

    // Marcar como leída en segundo plano
    fetch('index.php?url=notificaciones&action=marcar_vista', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
    }).catch(() => {});

    // Construir URL igual que la campana (agrega ?notif=ID para mostrar la alerta en destino)
    const url = construirUrlNotificacion(enlace, id);
    if (url && url !== '#') {
        window.location.href = url;
    } else {
        location.reload();
    }

    return false;
}