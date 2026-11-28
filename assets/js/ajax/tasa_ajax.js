function ObtenerTasa(id) {

  fetch('index.php?url=tasa&action=obtener&ID=' + id)
    
    .then(response => response.json())
    
    .then(data => {
    
      //console.log(data);
    
      document.getElementById('id').value = data.id_tasa;
    
      document.getElementById('montoTasaEdit').value = data.monto_tasa;
      document.getElementById('monedaTasaEdit').value = data.id_moneda;
    
    })
    
    .catch(error => {
    
      console.error('Error:', error);
    
    });
  
  }

  // funcion para obtenert los tipo de cliente y llenar el select
function ObtenerMonedas(idSeleccionar = null) {

    // hace la peticion fetch
    fetch('index.php?url=moneda&action=obtenerMonedas')
        .then(response => response.json())
        .then(data => {

            // para degub
            //console.log(data);

            // obtenemos los select
            const select = document.getElementById('moneda_tasa');
            const selectEdit = document.getElementById('monedaTasaEdit');

            // limpiamos los select antes de llenarlos
            if (select) {
                select.options.length = 0; // Borra todas las opciones viejas
                select.add(new Option('Seleccione la moneda', '')); // Agrega el placeholder inicial
            }
            if (selectEdit) {
                selectEdit.options.length = 0;
                selectEdit.add(new Option('Seleccione la moneda', ''));
            }

            // Recorremos los datos devueltos por el PHP
            data.forEach(moneda => {
                const id = moneda.id_moneda || moneda.ID;
                const nombre = moneda.nombre_moneda || moneda.Nombre;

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
            });

            // Si le pasamos un ID recién registrado, lo selecciona automáticamente
            if (idSeleccionar && select) {
                select.value = idSeleccionar;
            }
        })
        .catch(error => {
            console.error('Error al obtener las monedas:', error);
        });
}

//  funcion para abrir el modal de agregar categoría
function AbrirModalMoneda() {

    // muestra el modal de agregar categoría
    const modalElement = document.getElementById('monedaModal');
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}

// funcion para cerrar el modal de agregar categoría
function CerrarModalMoneda() {
    
    // cierra el modal de agregar categoría
    const modalElement = document.getElementById('monedaModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    modal.hide();
}

// funcion para agrergar un tipo de cliente
function AgregarMoneda(event) {

    // evitar la recarga la pagina
    event.preventDefault()
    
    // obtiene los valores del formulario
    const form = document.getElementById('formMoneda');
    const formData = new FormData(form);

    // definimos la url
    const url = 'index.php?url=moneda&action=registrar';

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
                text: 'La moneda fue agregada correctamente.',
                icon: 'success',
                timer: 1800,
                timerProgressBar: true,
            });

            // Cerrar modal y limpiar campos
            CerrarModalMoneda();
            form.reset();

            // Refrescamos el listado del <select> vía AJAX
            ObtenerMonedas();
        } else {
            Swal.fire({
                title: '¡Érror!',
                text: 'Ocurrió un error al agregar la moneda.',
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
    ObtenerMonedas();
});


// funcion para validar si quiere eliminar el registro
function EliminarTasa(event, id){

  // evitar navegación inmediata
  event.preventDefault(); 
  //console.log(id);

  // se establece URL del enlace
  const url = "index.php?url=tasa&action=eliminar&ID=" + id; 

  // confirmacion de la accion
  Swal.fire({
  title: '¿Estás seguro?',
  text: "¡Deseas eliminar la tasa. No podrás revertir esto!",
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