let permisosEspeciales = [];
let usuarioPermisosMap = {};

function cargarUsuarios() {
    const select = document.getElementById('usuarioSelectPermisos');

    fetch('index.php?url=permisos&action=obtener_usuarios')
        .then(response => response.json())
        .then(res => {
            if (res.status && res.data) {
                select.innerHTML = '<option value="">Seleccione un usuario</option>';
                res.data.forEach(user => {
                    const opt = document.createElement('option');
                    opt.value = user.id_usuario;
                    opt.textContent = user.nombre_usuario + ' (' + user.nombre_rol + ')';
                    select.appendChild(opt);
                });
            } else {
                select.innerHTML = '<option value="">Sin usuarios disponibles</option>';
            }
        })
        .catch(error => {
            console.error('Error al cargar usuarios:', error);
            select.innerHTML = '<option value="">Error al cargar</option>';
        });
}

function cargarMatrizPermisosUsuario(idUsuario) {
    const container = document.getElementById('permisosEspecialesContainer');

    if (!idUsuario) {
        container.innerHTML = '<div class="text-center py-5" style="color: #6c757d;"><i class="fas fa-user-check fa-3x mb-3" style="color: #dee2e6;"></i><p>Seleccione un usuario para ver sus permisos especiales.</p></div>';
        return;
    }

    container.innerHTML = '<div class="text-center py-5"><div class="spinner-border" style="color: #cc1d1d;" role="status"></div><p class="mt-2" style="color: #6c757d;">Cargando permisos...</p></div>';

    fetch('index.php?url=permisos&action=obtener_matriz_usuario&ID=' + idUsuario)
        .then(response => response.json())
        .then(res => {
            if (res.status && res.data) {
                llenarMatrizPermisosUsuario(res.data);
            } else {
                container.innerHTML = '<div class="text-center py-5" style="color: #6c757d;"><i class="fas fa-exclamation-triangle fa-3x mb-3" style="color: #dc3545;"></i><p>Error al cargar permisos.</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<div class="text-center py-5" style="color: #6c757d;"><i class="fas fa-exclamation-triangle fa-3x mb-3" style="color: #dc3545;"></i><p>Error de conexión.</p></div>';
        });
}

function llenarMatrizPermisosUsuario(data) {
    const container = document.getElementById('permisosEspecialesContainer');

    permisosEspeciales = data.permisos_especiales || [];

    usuarioPermisosMap = {};
    if (data.permisos_usuario) {
        data.permisos_usuario.forEach(pu => {
            const key = pu.id_modulo + '_' + pu.id_permiso;
            usuarioPermisosMap[key] = pu.status;
        });
    }

    let html = '<div class="table-responsive"><table class="table table-custom mb-0"><thead><tr>';
    html += '<th>Módulo</th>';
    permisosEspeciales.forEach(p => {
        html += '<th class="text-center" style="font-size: 0.75rem;">' + p.nombre_permiso + '</th>';
    });
    html += '</tr></thead><tbody>';

    if (data.modulos && data.modulos.length > 0) {
        data.modulos.forEach(mod => {
            html += '<tr data-modulo="' + mod.id_modulo + '"><td><div class="modulo-nombre-label">' + mod.nombre_modulo + '</div></td>';

            permisosEspeciales.forEach(p => {
                const key = mod.id_modulo + '_' + p.id;
                const activo = usuarioPermisosMap[key] == 1 ? 'active' : '';
                html += '<td class="text-center"><div class="permiso-check ' + activo + '" onclick="togglePermisoUsuario(this)" data-usuario="' + document.getElementById('usuarioSelectPermisos').value + '" data-modulo="' + mod.id_modulo + '" data-permiso="' + p.id + '"><i class="fas fa-check"></i></div></td>';
            });

            html += '</tr>';
        });
    } else {
        const colspan = permisosEspeciales.length + 1;
        html += '<tr><td colspan="' + colspan + '" class="text-center py-3" style="color: #6c757d;">No hay módulos disponibles.</td></tr>';
    }

    html += '</tbody></table></div>';
    container.innerHTML = html;
}

function togglePermisoUsuario(element) {
    const idUsuario = element.dataset.usuario;
    const idModulo = element.dataset.modulo;
    const idPermiso = element.dataset.permiso;
    const nuevoStatus = element.classList.contains('active') ? 0 : 1;

    element.classList.add('updating');

    const datosJson = {
        id_usuario: parseInt(idUsuario),
        id_modulo: parseInt(idModulo),
        id_permiso: parseInt(idPermiso),
        status: nuevoStatus
    };

    fetch('index.php?url=permisos&action=guardar_permiso_usuario', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datosJson)
    })
    .then(response => response.json())
    .then(res => {
        element.classList.remove('updating');
        if (res.status === true) {
            if (nuevoStatus === 1) {
                element.classList.add('active');
            } else {
                element.classList.remove('active');
            }
            Swal.fire({
                icon: 'success',
                title: 'Actualizado',
                text: res.msj || 'Permiso actualizado correctamente',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: res.msj || 'Error desconocido',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
        }
    })
    .catch(e => {
        console.error(e);
        element.classList.remove('updating');
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error de conexión',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    cargarUsuarios();

    document.getElementById('usuarioSelectPermisos').addEventListener('change', function() {
        cargarMatrizPermisosUsuario(this.value);
    });
});
