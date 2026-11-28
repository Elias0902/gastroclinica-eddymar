// GESTIÓN DE PERMISOS (CRUD)

// funcion para cargar la tabla de permisos
function cargarPermisosCrud() {
    const tbody = document.getElementById('tbodyPermisosCrud');
    if (!tbody) return;

    fetch('index.php?url=permisos&action=consultar_permisos')
        .then(response => response.json())
        .then(res => {
            if (res.status && res.data) {
                let html = '';
                res.data.forEach(p => {
                    const tipo = (p.tipo === 'CRUD') ? 'CRUD' : 'Especial';
                    html += '<tr>';
                    html += '<td data-label="ID" style="padding: 12px; vertical-align: middle;">';
                    html += '<span class="badge" style="background: #dc3545; color: white; padding: 6px 10px; border-radius: 6px;">PR-00' + p.id_permisos + '</span>';
                    html += '</td>';
                    html += '<td data-label="Nombre" style="padding: 12px; vertical-align: middle; font-weight: 500; color: #333;">';
                    html += '<span><i class="fa fa-lock me-1" style="color: #dc3545;"></i>' + p.nombre_permiso + '</span>';
                    html += '</td>';
                    html += '<td data-label="Tipo" class="text-center" style="padding: 12px; vertical-align: middle;">';
                    html += tipo === 'CRUD'
                        ? '<span class="badge" style="background: #0d6efd; color: white;">CRUD</span>'
                        : '<span class="badge" style="background: #6f42c1; color: white;">Especial</span>';
                    html += '</td>';
                    html += '<td data-label="Acciones" class="text-center" style="padding: 12px; vertical-align: middle;">';
                    html += '<div class="btn-group" role="group">';
                    html += '<a onclick="ObtenerPermisoCrud(' + p.id_permisos + ')" data-bs-toggle="modal" data-bs-target="#permisoModalModificar" type="button" class="btn btn-sm" title="Modificar" style="background: #cc1d1d; color: white; border-radius: 6px 0 0 6px; border: none;"><i class="fa fa-edit"></i></a>';
                    html += '<a href="#" onclick="return EliminarPermisoCrud(event,' + p.id_permisos + ')" type="button" class="btn btn-sm" title="Eliminar" style="background: #cc1d1d; color: white; border-radius: 0 6px 6px 0; border: none;"><i class="fa fa-trash"></i></a>';
                    html += '</div>';
                    html += '</td>';
                    html += '</tr>';
                });
                tbody.innerHTML = html;
            } else {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4" style="color: #6c757d;">No hay permisos registrados.</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4" style="color: #6c757d;">Error al cargar permisos.</td></tr>';
        });
}

// funcion para obtener un permiso y llenar el modal de modificar
function ObtenerPermisoCrud(id) {

    fetch('index.php?url=permisos&action=obtener_permiso&ID=' + id)
        .then(response => response.json())
        .then(res => {
            if (res.status && res.data) {
                document.getElementById('idPermisoMod').value = res.data.id_permisos;
                document.getElementById('nombrePermisoEdit').value = res.data.nombre_permiso;
                document.getElementById('tipoPermisoEdit').value = res.data.tipo;
                limpiarValidacionPermisoEdit();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: res.msj || 'No se pudo obtener el permiso.',
                    confirmButtonText: 'Aceptar',
                    timer: 4000,
                    timerProgressBar: true
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// funcion para eliminar un permiso con confirmacion
function EliminarPermisoCrud(event, id) {
    event.preventDefault();

    Swal.fire({
        title: '¿Estás seguro?',
        text: '¡Deseas eliminar el permiso. No podrás revertir esto!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {

            fetch('index.php?url=permisos&action=eliminar_permiso&ID=' + id)
                .then(response => response.json())
                .then(res => {
                    if (res.status === true) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: res.msj || 'Permiso eliminado correctamente.',
                            confirmButtonText: 'Aceptar'
                        });
                        refrescarPermisos();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Error!',
                            text: res.msj || 'Error desconocido.',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error de conexión.',
                        confirmButtonText: 'Aceptar'
                    });
                });
        } else {
            Swal.fire({
                title: 'Cancelado',
                text: 'Se canceló la acción.',
                icon: 'info',
                timer: 1800,
                timerProgressBar: true
            });
        }
    });
}

// funcion para guardar un nuevo permiso
function guardarPermiso(event) {
    event.preventDefault();

    if (!validar_nombre_permiso()) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor corrige los campos.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true
        });
        return false;
    }

    const nombre = document.getElementById('nombrePermiso').value.trim();
    const tipo = document.getElementById('tipoPermiso').value;

    const permisoModal = document.getElementById('permisoModal');

    fetch('index.php?url=permisos&action=registrar_permiso', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nombre: nombre, tipo: tipo })
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Registrado!',
                    text: res.msj || 'Permiso registrado correctamente.',
                    confirmButtonText: 'Aceptar'
                });
                if (permisoModal && window.bootstrap) {
                    bootstrap.Modal.getInstance(permisoModal).hide();
                }
                document.getElementById('formPermiso').reset();
                limpiarValidacionPermiso();
                refrescarPermisos();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: res.msj || 'Error desconocido.',
                    confirmButtonText: 'Aceptar'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión.',
                confirmButtonText: 'Aceptar'
            });
        });

    return false;
}

// funcion para modificar un permiso existente
function guardarPermisoEdit(event) {
    event.preventDefault();

    if (!validar_nombre_permiso_edit()) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor corrige los campos.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true
        });
        return false;
    }

    const id = document.getElementById('idPermisoMod').value;
    const nombre = document.getElementById('nombrePermisoEdit').value.trim();
    const tipo = document.getElementById('tipoPermisoEdit').value;

    const permisoModalModificar = document.getElementById('permisoModalModificar');

    fetch('index.php?url=permisos&action=modificar_permiso', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id, nombre: nombre, tipo: tipo })
    })
        .then(response => response.json())
        .then(res => {
            if (res.status === true) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: res.msj || 'Permiso actualizado correctamente.',
                    confirmButtonText: 'Aceptar'
                });
                if (permisoModalModificar && window.bootstrap) {
                    bootstrap.Modal.getInstance(permisoModalModificar).hide();
                }
                limpiarValidacionPermisoEdit();
                refrescarPermisos();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: res.msj || 'Error desconocido.',
                    confirmButtonText: 'Aceptar'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión.',
                confirmButtonText: 'Aceptar'
            });
        });

    return false;
}

// funcion para refrescar la tabla de permisos, la matriz de roles y la matriz de usuario
function refrescarPermisos() {
    cargarPermisosCrud();

    const selectRol = document.getElementById('rolSelectPermisos');
    if (selectRol && selectRol.value) {
        ObtenerPermisosRol(selectRol.value);
    }

    const selectUsuario = document.getElementById('usuarioSelectPermisos');
    if (selectUsuario && selectUsuario.value) {
        cargarMatrizPermisosUsuario(selectUsuario.value);
    }
}

// funcion para limpiar la validacion del formulario de registrar
function limpiarValidacionPermiso() {
    const nombre = document.getElementById('nombrePermiso');
    const error = document.getElementById('errorPermiso');
    if (error) error.innerHTML = '';
    if (nombre) {
        nombre.classList.remove('input-error', 'input-valid', 'is-invalid', 'is-valid');
    }
}

// funcion para limpiar la validacion del formulario de modificar
function limpiarValidacionPermisoEdit() {
    const nombre = document.getElementById('nombrePermisoEdit');
    const error = document.getElementById('errorPermisoEdit');
    if (error) error.innerHTML = '';
    if (nombre) {
        nombre.classList.remove('input-error', 'input-valid', 'is-invalid', 'is-valid');
    }
}

// carga la tabla al iniciar la pagina
document.addEventListener('DOMContentLoaded', function() {
    cargarPermisosCrud();
});