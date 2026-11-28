// funcion para obtener los permisos del rol
function ObtenerPermisosRol(id) {
      //console.log(id);

      // obtiene en paralelo los accesos del rol y el catalogo de permisos
  Promise.all([
      fetch('index.php?url=permisos&action=obtener&ID=' + id).then(r => r.json()).catch(() => []),
      fetch('index.php?url=permisos&action=consultar_permisos&tipo=CRUD').then(r => r.json()).catch(() => ({status:false}))
    ])

    // data
    .then(([data, resPermisos]) => {

      // catalogo de permisos de la bd o fallback a los 4 CRUD basicos
      const permisos = (resPermisos.status && resPermisos.data) ? resPermisos.data : 
                       [{id_permisos:1,nombre_permiso:"Agregar"},{id_permisos:2,nombre_permiso:"Consultar"},{id_permisos:3,nombre_permiso:"Modificar"},{id_permisos:4,nombre_permiso:"Eliminar"}];

      // llama la funcion de llenar tabla
      llenarTablaPermisos(data, permisos, id);

    })

    // manejo de error
    .catch(error => {

        // imprime msj de error
      console.error('Error:', error);

    });

}

// funcion para llenar tabla de permisos (columnas dinamicas segun catalogo)
function llenarTablaPermisos(data, permisos, idRol) {
    const tbody = document.getElementById("tbodyPermisos");
    const thead = document.getElementById("theadPermisos");
    tbody.innerHTML = "";

    if (!data || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="${permisos.length + 1}" class="text-center py-4" style="color: #6c757d;">No hay accesos registrados para este rol.</td></tr>`;
        return;
    }

    // construye el encabezado dinamico con el catalogo de permisos
    if (thead) {
        let header = '<tr><th>Módulo</th>';
        permisos.forEach(p => {
            header += `<th class="text-center" style="font-size: 0.75rem;">${p.nombre_permiso}</th>`;
        });
        header += '</tr>';
        thead.innerHTML = header;
    }

    const idRolReal = data[0].id_rol || idRol;

    const modulos = {};
    data.forEach(item => {
        if (!modulos[item.id_modulo]) {
            modulos[item.id_modulo] = { nombre: item.nombre_modulo, permisos: {} };
        }
        modulos[item.id_modulo].permisos[item.id_permiso] = item.status;
    });

    Object.keys(modulos).forEach(idModulo => {
        const modulo = modulos[idModulo];
        let fila = `<tr data-modulo="${idModulo}"><td><div class="modulo-nombre-label">${modulo.nombre}</div></td>`;

        permisos.forEach(permiso => {
            const activo = modulo.permisos[permiso.id_permisos] == 1 ? 'active' : '';
            fila += `<td class="text-center">
    <div class="permiso-check ${activo}" 
         onclick="togglePermisoAjax(this)" 
         data-modulo="${idModulo}" 
         data-permiso="${permiso.id_permisos}" 
         data-id-rol="${idRolReal}">
        <i class="fas fa-check"></i>
    </div>
    </td>`;
        });

        fila += '</tr>';
        tbody.innerHTML += fila;
    });
}

// FUNCIÓN AJAX DIRECTA (para oninput)
function togglePermisoAjax(permisoElement) {
    const idModulo = permisoElement.dataset.modulo;
    const idPermiso = permisoElement.dataset.permiso;
    const idRol = permisoElement.dataset.idRol;
    const nuevoStatus = permisoElement.classList.contains('active') ? 0 : 1;

    const datosJson = {
        id_rol: parseInt(idRol),
        id_modulo: parseInt(idModulo),
        id_permiso: parseInt(idPermiso),
        status: nuevoStatus
    };

    // Mostrar estado de carga
    permisoElement.classList.add('updating');

    fetch('index.php?url=permisos&action=modificar', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(datosJson)
    })
    //console.log(datosJson)
    .then(response => response.json())
    .then(res => {
        // Remover estado de carga
        permisoElement.classList.remove('updating');
        if (res.status === true) {
           //SweetAlert2 ÉXITO
            Swal.fire({
                icon: 'success',
                title: '¡Actualizado!',
                text: 'Permiso modificado correctamente',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                });

                //REFRESCAR TABLA EN TIEMPO REAL
                ObtenerPermisosRol(idRol);
                
        } else {
            //SweetAlert2 ERROR
            Swal.fire({
                icon: 'error',
                title: '¡Error!',
                text: res.msj || 'Error desconocido',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
            });

            //REFRESCAR TABLA EN TIEMPO REAL
            ObtenerPermisosRol(idRol);
        }
        permisoElement.classList.remove('updating');
    })
    .catch(e => {
        console.error(e);
        permisoElement.classList.remove('updating');
    });
}