// funcion para obetener unidad de medida
function ObtenerUnidadMedida(id) {

    // hacemos peticion fetch
    fetch('index.php?url=unidades&action=obtener&ID=' + id)
        
        // respuesta del json
        .then(response => response.json())
        
        // apunta a data
        .then(data => {

            // para debug
            //console.log(data);

            // llena los campos del formulario con los datos obtenidos
            document.getElementById('idEdit').value = data.id_unidad_medida || '';
            document.getElementById('nombreUnidadMedidaEdit').value = data.nombre_medida || '';
            document.getElementById('descripcionUnidadMedidaEdit').value = data.descripcion_medida || '';
            
        })
        .catch(error => {
            
            // imprime en la consola 
            console.error('Error:', error);
            
            // alerta de carga
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo cargar el producto.',
            });
        });
}

// funcion para eliminar un registro
function EliminarUnidadMedida(event, id) {

    // Evitar navegación inmediata
    event.preventDefault();
    
    // Se establece URL del enlace
    const url = "index.php?url=unidades&action=eliminar&ID=" + id;
    
    // Confirmación de la acción
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Deseas eliminar la unidad de medida. No podrás revertir esto!",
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
        
            // Manejar la cancelación
            Swal.fire({
                title: 'Cancelado',
                text: 'Se canceló la acción.',
                icon: 'info',
                timer: 1800,
                timerProgressBar: true,
            });
        }
    });
 
    // retorna false
    return false;
}