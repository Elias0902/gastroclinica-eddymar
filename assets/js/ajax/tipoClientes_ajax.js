// funcion para obtener un tipo de cliente
function ObtenerTipoCliente(id) {

  // hacemos la peticion fetch
  fetch('index.php?url=tipos_clientes&action=obtener&ID=' + id)
    
    // respuesta del json
    .then(response => response.json())
    
    // apunta a data
    .then(data => {
    
        //console.log(data);
    
        document.getElementById('id').value = data.id_tipo_cliente;
        document.getElementById('nombreTipoClienteEdit').value = data.nombre_tipo_cliente;
        document.getElementById('diaCreditosEdit').value = data.dias_credito;
    
    })
    
    .catch(error => {
    
      // imprime error en la consola
      console.error('Error:', error);
    
    });
  
  }

  // Funciones para ver detalles del tipo cliente
function VerDetalleTipoCliente(id) {

    // Obtener datos de la fila correspondiente
    const fila = document.querySelector(`tr[data-id='${id}']`);
    
    // valida fila
    if (!fila) {

        // msj de error
        mostrarMensaje('error', 'Error', 'No se encontró el registro del tipo de cliente');
        return;
    }
    
    // Extraer datos de la fila
    const nombreTipo = fila.querySelector('td:nth-child(2)').textContent.trim();
    const idTipo = fila.querySelector('td:nth-child(1) .badge').textContent.trim();
    const diasCredito = fila.querySelector('td:nth-child(3) .badge').textContent.replace(' días', '').trim();
    
    // modificar el modal de detalle
    document.getElementById('detalleNombreTipo').textContent = nombreTipo;
    document.getElementById('detalleIdTipo').textContent = idTipo;
    document.getElementById('detalleDiasCredito').textContent = diasCredito;
    document.getElementById('infoDiasCredito').textContent = diasCredito + ' días';
    
    // Simular número de clientes asignados (esto debería venir del backend)
    const clientesAsignados = Math.floor(Math.random() * 50) + 5;
    document.getElementById('detalleClientesAsignados').textContent = clientesAsignados;
    
    // modificar características según los días de crédito
    modificarCaracteristicasPorDias(parseInt(diasCredito));
}

// funcion de la caractieristicas del credito
function modificarCaracteristicasPorDias(dias) {

    // definte selector de caracteristicas
    const caracteristicas = document.querySelectorAll('.col-md-6.mb-2 span.text-muted');
    
    // modificar características según el rango de días
    if (dias === 0) {
        caracteristicas[0].textContent = 'Solo compras de contado';
        caracteristicas[1].textContent = 'Facturación inmediata';
        caracteristicas[2].textContent = 'Sin reportes de crédito';
        caracteristicas[3].textContent = 'Sin notificaciones de vencimiento';
    } else if (dias <= 15) {
        caracteristicas[0].textContent = 'Compras a crédito limitadas';
        caracteristicas[1].textContent = 'Facturación corta plazo';
        caracteristicas[2].textContent = 'Reportes básicos de crédito';
        caracteristicas[3].textContent = 'Notificaciones semanales';
    } else if (dias <= 30) {
        caracteristicas[0].textContent = 'Compras a crédito disponibles';
        caracteristicas[1].textContent = 'Facturación diferida';
        caracteristicas[2].textContent = 'Reportes de crédito';
        caracteristicas[3].textContent = 'Notificaciones de vencimiento';
    } else {
        caracteristicas[0].textContent = 'Compras a crédito extendidas';
        caracteristicas[1].textContent = 'Facturación mensual';
        caracteristicas[2].textContent = 'Reportes detallados de crédito';
        caracteristicas[3].textContent = 'Notificaciones personalizadas';
    }
}

// funcion para validar si quiere eliminar el registro
function EliminarTipoCliente(event, id){

  // evitar navegación inmediata
  event.preventDefault(); 

  // se establece URL del enlace
  const url = "index.php?url=tipos_clientes&action=eliminar&ID=" + id; 

  // confirmacion de la accion
  Swal.fire({
  title: '¿Estás seguro?',
  text: "¡Deseas eliminar el tipo de cliente. No podrás revertir esto!",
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

    // Aquíse manejar la cancelación si lo deseas
    Swal.fire({
      title: 'Cancelado',
      text: 'Se cancelo la accion.',
      icon: 'info',
      timer: 1800,
      timerProgressBar: true,
    });
  }
});

}