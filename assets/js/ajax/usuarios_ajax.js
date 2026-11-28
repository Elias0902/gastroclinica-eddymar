function VerDetalleUsuario(id) {
    const fila = document.querySelector(`tr[data-id='${id}']`);
    if (!fila) return;

    const imgEl = fila.querySelector('td:nth-child(2) img');
    const nombre = fila.querySelector('td:nth-child(3)').textContent.trim();
    const email  = fila.querySelector('td:nth-child(4)').textContent.trim();
    const rol    = fila.querySelector('td:nth-child(5)').textContent.trim();
    const badgeId = fila.querySelector('td:nth-child(1) .badge').textContent.trim();

    document.getElementById('detalleImgUsuario').src   = imgEl ? imgEl.src : 'assets/img/perfiles/default.png';
    document.getElementById('detalleNombreUsuario').textContent = nombre;
    document.getElementById('detalleIdUsuario').textContent     = badgeId;
    document.getElementById('detalleEmailUsuario').textContent  = email;
    document.getElementById('detalleRolUsuario').textContent    = rol;
}

function ObtenerUsuario(id) {

  fetch('index.php?url=usuarios&action=obtener&ID=' + id)
    
    .then(response => response.json())
    
    .then(data => {
    
      //console.log(data);
    
      document.getElementById('id_usuarioEdit').value = data.id_usuario;
      document.getElementById('nombre_usuarioEdit').value = data.nombre_usuario;
      document.getElementById('email_usuarioEdit').value = data.email_usuario;
      document.getElementById('id_rolEdit').value = data.id_rol_usuario;
    
    })
    
    .catch(error => {
    
      console.error('Error:', error);
    
    });
  
  }

// funcion para obtenert los tipo de cliente y llenar el select
function ObtenerRoles(idSeleccionar = null) {

    // hace la peticion fetch
    fetch('index.php?url=roles&action=obtener_roles')
        .then(response => response.json())
        .then(data => {

            // para degub
            //console.log(data);

            // obtenemos los select
            const select = document.getElementById('id_rol');
            const selectEdit = document.getElementById('id_rolEdit');
            const selectReport = document.getElementById('rolReport');

            // limpiamos los select antes de llenarlos
            if (select) {
                select.options.length = 0; // Borra todas las opciones viejas
                select.add(new Option('Seleccione el rol', '')); // Agrega el placeholder inicial
            }
            if (selectEdit) {
                selectEdit.options.length = 0;
                selectEdit.add(new Option('Seleccione el rol', ''));
            }
            if (selectReport) {
                selectReport.options.length = 0;
                selectReport.add(new Option('Seleccione una opción', ''));
            }

            // Recorremos los datos devueltos por el PHP
            data.forEach(roles => {
                const id = roles.id_rol || roles.ID;
                const nombre = roles.nombre_rol || roles.Nombre;

                if (select) {
                    const option = document.createElement('option');
                    option.value = id;
                    option.textContent = nombre;
                    select.appendChild(option);
                }

                if (selectEdit) {
                    const optionEdit = document.createElement('option');
                    optionEdit.value = id;
                    optionEdit.textContent = nombre;
                    selectEdit.appendChild(optionEdit);
                }

                if (selectReport) {
                    const optionReport = document.createElement('option');
                    optionReport.value = id;
                    optionReport.textContent = nombre;
                    selectReport.appendChild(optionReport);
                }
            });

            // Si le pasamos un ID recién registrado, lo selecciona automáticamente
            if (idSeleccionar && select) {
                select.value = idSeleccionar;
            }
        })
        .catch(error => {
            console.error('Error al obtener los roles:', error);
        });
}

//  funcion para abrir el modal de agregar rol
function AbrirModalRol() {

    // muestra el modal de agregar rol
    const modalElement = document.getElementById('rolModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}

// funcion para cerrar el modal de agregar rol
function CerrarModalRol() {
    
    // cierra el modal de agregar rol
    const modalElement = document.getElementById('rolModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    modal.hide();
}

// funcion para agrergar un tipo de cliente
function AgregarRol(event) {

    // evitar la recarga la pagina
    event.preventDefault()
    
    // obtiene los valores del formulario
    const form = document.getElementById('formRol');
    const formData = new FormData(form);

    // definimos la url
    const url = 'index.php?url=roles&action=registrar';

    // hace la peticion fetch
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Si el controlador redirige a la pantalla 403 por falta de permisos
        if (response.redirected && response.url.includes('url=403')) {
            window.location.href = response.url;
            return;
        }

        // Si PHP procesó la petición correctamente (código 200 / redirección exitosa)
        if (response.ok) {
            Swal.fire({
                title: '¡Éxito!',
                text: 'El rol fue agregado correctamente.',
                icon: 'success',
                timer: 1800,
                timerProgressBar: true,
            });

            // Cerrar modal y limpiar campos
            CerrarModalRol();
            form.reset();

            // Refrescamos el listado del <select> vía AJAX
            ObtenerRoles();
        } else {
            Swal.fire({
                title: '¡Érror!',
                text: 'Ocurrió un error al agregar el rol.',
                icon: 'error',
                timer: 1800,
                timerProgressBar: true,
            });
        }
    })
    .catch(error => {
        console.error('Error en la petición:', error);
        Swal.fire({
            title: 'Error',
            text: 'Ocurrió un error al enviar la solicitud.',
            icon: 'error',
            timer: 1800,
            timerProgressBar: true,
        });
    });
}

// Llamamos a la función para llenar los select al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    ObtenerRoles();
});