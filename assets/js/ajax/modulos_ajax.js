// funcion para obtener un modulo y cargarlo en el modal de modificar
function ObtenerModulo(id) {

    // url del ajax
    fetch('index.php?url=modulos&action=obtener&ID=' + id)

    // response de la peticion
    .then(response => response.json())

    // apunte de la data
    .then(data => {

        // carga los datos en el formulario de modificar
        document.getElementById('id').value = data.id_modulo;
        document.getElementById('nombreModuloEdit').value = data.nombre_modulo;
        document.getElementById('descripcionModuloEdit').value = data.descripcion;
        document.getElementById('tipoModuloEdit').value = data.tipo_modulo || '';
        document.getElementById('rutaModuloEdit').value = data.ruta || '';
        document.getElementById('iconoModuloEdit').value = data.icono || '';

    })

    // en caso de error
    .catch(error => {

        // imprime el error
        console.error('Error:', error);

    });

}

// funcion para ver el detalle de un modulo (titulo y descripcion)
function VerDetalleModulo(id) {

    // url del ajax (reusa el mismo endpoint 'obtener')
    fetch('index.php?url=modulos&action=obtener&ID=' + id)

    // response de la peticion
    .then(response => response.json())

    // apunte de la data
    .then(data => {

        // si hubo error en el backend
        if (data.error) {
            console.error('Error:', data.error);
            return;
        }

        // carga los datos en el modal de detalle
        document.getElementById('detalleModuloId').textContent = 'MD-' + String(data.id_modulo).padStart(2, '0');
        document.getElementById('detalleModuloNombre').textContent = data.nombre_modulo;
        document.getElementById('detalleModuloDescripcion').textContent =
            (data.descripcion && data.descripcion.trim() !== '') ? data.descripcion : 'Sin descripcion.';

        // tipo con color (Seguridad rojo, Negocio verde)
        const tipoEl = document.getElementById('detalleModuloTipo');
        tipoEl.textContent = data.tipo_modulo || '';
        tipoEl.style.background = (data.tipo_modulo === 'Seguridad') ? '#dc3545' : '#28a745';

    })

    // en caso de error
    .catch(error => {

        // imprime el error
        console.error('Error:', error);

    });

}

// funcion para confirmar la eliminacion de un modulo
function EliminarModulo(event, id) {

    // evitar navegacion inmediata
    event.preventDefault();

    // se establece la URL del enlace
    const url = "index.php?url=modulos&action=eliminar&ID=" + id;

    // confirmacion de la accion
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Deseas eliminar el modulo. No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {

            // Si confirma, redirige a la URL
            enviarPost(url);
        }
        else {

            // maneja la cancelacion
            Swal.fire({
                title: 'Cancelado',
                text: 'Se cancelo la accion.',
                icon: 'info',
                timer: 1800,
                timerProgressBar: true,
            });
        }
    });

    return false;
}
