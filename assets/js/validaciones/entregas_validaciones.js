// Función para formatear teléfono automáticamente
function formatear_telefono() {
  var telefono = document.getElementById('telefonoEntrega');
  var valor = telefono.value.replace(/\D/g, '');

  if (valor.length >= 4) {
    valor = valor.substring(0, 4) + '-' + valor.substring(4, 11);
  }

  telefono.value = valor;
}

function formatear_telefono_modificado() {
  var telefono = document.getElementById('telefonoEntregaEdit');
  var valor = telefono.value.replace(/\D/g, '');

  if (valor.length >= 4) {
    valor = valor.substring(0, 4) + '-' + valor.substring(4, 11);
  }

  telefono.value = valor;
}

function actualizarContador(input, max) {
  var contador = input.parentElement.querySelector('.contador-char span');
  if (contador) {
    contador.textContent = input.value.length;
  }
}

// Funciones de validación para el formulario de agregar entrega
function validar_cliente() {
  var cliente = document.getElementById('clienteId');
  var error = document.getElementById('errorCliente');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  cliente.classList.remove('input-valid');
  cliente.style.background = '';

  var valor = cliente.value;

  if (valor === '') {
    error.innerHTML = 'Debe seleccionar un cliente.';
    return false;
  }

  if (!/^\d+$/.test(valor) || valor <= 0) {
    error.innerHTML = 'Cliente inválido.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cliente.classList.add('input-valid');
  cliente.style.background = '#e7f7f0';
  return true;
}

function validar_direccion() {
  var direccion = document.getElementById('direccionEntrega');
  var error = document.getElementById('errorDireccion');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  direccion.classList.remove('input-valid');
  direccion.style.background = '';

  var valor = direccion.value.trim();

  if (valor === '') {
    error.innerHTML = 'La dirección es requerida.';
    return false;
  }

  if (valor.length < 10) {
    error.innerHTML = 'La dirección debe tener al menos 10 caracteres.';
    return false;
  }

  if (valor.length > 300) {
    error.innerHTML = 'La dirección no puede exceder 300 caracteres.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  direccion.classList.add('input-valid');
  direccion.style.background = '#e7f7f0';
  return true;
}

function validar_telefono() {
  var telefono = document.getElementById('telefonoEntrega');
  var error = document.getElementById('errorTelefono');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  telefono.classList.remove('input-valid');
  telefono.style.background = '';

  var valor = telefono.value.trim();

  if (valor !== '') {
    var regex = /^[0-9]{4}-[0-9]{6,7}$/;
    if (!regex.test(valor)) {
      error.innerHTML = 'Formato inválido. Use: 04XX-XXXXXXX';
      return false;
    }
  }

  if (valor !== '') {
    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    telefono.classList.add('input-valid');
    telefono.style.background = '#e7f7f0';
  } else {
    error.innerHTML = '';
  }
  return true;
}

function validar_fecha() {
  var fecha = document.getElementById('fechaProgramada');
  var error = document.getElementById('errorFecha');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  fecha.classList.remove('input-valid');
  fecha.style.background = '';

  var valor = fecha.value;

  if (valor === '') {
    error.innerHTML = 'La fecha programada es requerida.';
    return false;
  }

  var fechaSeleccionada = new Date(valor);
  var hoy = new Date();
  hoy.setHours(0, 0, 0, 0);

  if (fechaSeleccionada < hoy) {
    error.innerHTML = 'La fecha no puede ser anterior a hoy.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  fecha.classList.add('input-valid');
  fecha.style.background = '#e7f7f0';
  return true;
}

function validar_observaciones() {
  var observaciones = document.getElementById('observacionesEntrega');
  var error = document.getElementById('errorObservaciones');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  observaciones.classList.remove('input-valid');
  observaciones.style.background = '';

  var valor = observaciones.value;

  // Filtrar caracteres no permitidos en tiempo real
  valor = valor.replace(/[<>"']/g, '');
  observaciones.value = valor;

  if (valor.length > 270) {
    error.innerHTML = 'Las observaciones no pueden exceder 270 caracteres.';
    return false;
  }

  if (valor.trim() === '') {
    error.innerHTML = '';
    observaciones.classList.remove('input-valid');
    observaciones.style.background = '';
    return true;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  observaciones.classList.add('input-valid');
  observaciones.style.background = '#e7f7f0';
  return true;
}

function validar_pedido() {
  var pedido = document.getElementById('pedidoId');
  var error  = document.getElementById('errorPedido');
  if (!pedido || !error) return true;
  error.innerHTML = '';
  error.style.color = '#dc3545';
  pedido.classList.remove('input-valid');
  pedido.style.background = '';
  if (!pedido.value || pedido.value === '') {
    error.innerHTML = 'Debe seleccionar un pedido.';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  pedido.classList.add('input-valid');
  pedido.style.background = '#e7f7f0';
  return true;
}

function validar_pedido_modificado() {
  var pedido = document.getElementById('pedidoIdEdit');
  var error  = document.getElementById('errorPedidoEdit');
  if (!pedido || !error) return true;
  error.innerHTML = '';
  error.style.color = '#dc3545';
  pedido.classList.remove('input-valid');
  pedido.style.background = '';
  if (!pedido.value || pedido.value === '') {
    error.innerHTML = 'Debe seleccionar un pedido.';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  pedido.classList.add('input-valid');
  pedido.style.background = '#e7f7f0';
  return true;
}

function validar_sector() {
  var sector = document.getElementById('sectorEntrega');
  var error  = document.getElementById('errorSector');
  error.innerHTML = '';
  error.style.color = '#dc3545';
  sector.classList.remove('input-valid');
  sector.style.background = '';
  if (sector.value === '') {
    error.innerHTML = 'Debe seleccionar un sector.';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  sector.classList.add('input-valid');
  sector.style.background = '#e7f7f0';
  return true;
}

function validar_repartidor() {
  var repartidor = document.getElementById('repartidorEntrega');
  var error = document.getElementById('errorRepartidor');
  if (!repartidor || !error) return true;

  error.innerHTML = '';
  error.style.color = '#dc3545';
  repartidor.classList.remove('input-valid');
  repartidor.style.background = '';

  var valor = repartidor.value.trim();

  if (valor === '') {
    error.innerHTML = 'El repartidor es requerido.';
    return false;
  }
  if (valor.length < 3) {
    error.innerHTML = 'Debe tener al menos 3 caracteres.';
    return false;
  }
  if (valor.length > 50) {
    error.innerHTML = 'Máximo 50 caracteres.';
    return false;
  }
  if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s.]+$/.test(valor)) {
    error.innerHTML = 'Solo se permiten letras y espacios.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  repartidor.classList.add('input-valid');
  repartidor.style.background = '#e7f7f0';
  return true;
}

function validar_cajas() {
  var cajas = document.getElementById('numCajas');
  var error = document.getElementById('errorCajas');
  error.innerHTML = '';
  error.style.color = '#dc3545';
  cajas.classList.remove('input-valid');
  cajas.style.background = '';

  // Filtrar no números
  cajas.value = cajas.value.replace(/\D/g, '');

  var valor = parseInt(cajas.value, 10);
  if (isNaN(valor) || valor < 15) {
    error.innerHTML = 'Mínimo 15 cajas por entrega.';
    return false;
  }
  if (valor > 300) {
    error.innerHTML = 'Máximo 300 cajas (capacidad del camión).';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cajas.classList.add('input-valid');
  cajas.style.background = '#e7f7f0';
  return true;
}

function validar_sector_modificado() {
  var sector = document.getElementById('sectorEntregaEdit');
  var error  = document.getElementById('errorSectorEdit');
  error.innerHTML = '';
  error.style.color = '#dc3545';
  sector.classList.remove('input-valid');
  sector.style.background = '';
  if (sector.value === '') {
    error.innerHTML = 'Debe seleccionar un sector.';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  sector.classList.add('input-valid');
  sector.style.background = '#e7f7f0';
  return true;
}

function validar_cajas_modificado() {
  var cajas = document.getElementById('numCajasEdit');
  var error = document.getElementById('errorCajasEdit');
  error.innerHTML = '';
  error.style.color = '#dc3545';
  cajas.classList.remove('input-valid');
  cajas.style.background = '';

  cajas.value = cajas.value.replace(/\D/g, '');

  var valor = parseInt(cajas.value, 10);
  if (isNaN(valor) || valor < 15) {
    error.innerHTML = 'Mínimo 15 cajas por entrega.';
    return false;
  }
  if (valor > 300) {
    error.innerHTML = 'Máximo 300 cajas (capacidad del camión).';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cajas.classList.add('input-valid');
  cajas.style.background = '#e7f7f0';
  return true;
}

function validar_formulario() {
  const cliente_valido = validar_cliente();
  const pedido_valido = validar_pedido();
  const direccion_valida = validar_direccion();
  const telefono_valido = validar_telefono();
  const fecha_valida = validar_fecha();
  const observaciones_validas = validar_observaciones();
  const sector_valido = validar_sector();
  const cajas_validas = validar_cajas();
  const repartidor_valido = validar_repartidor();

  // Establecer fecha mínima por defecto si está vacía
  var fechaInput = document.getElementById('fechaProgramada');
  if (fechaInput.value === '') {
    var now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    fechaInput.value = now.toISOString().slice(0, 16);
    validar_fecha();
  }

  if (cliente_valido && pedido_valido && direccion_valida && telefono_valido && fecha_valida && observaciones_validas && sector_valido && cajas_validas && repartidor_valido) {
    // Re-enable disabled selects so their values are submitted
    document.getElementById('clienteId').disabled = false;
    document.getElementById('pedidoId').disabled = false;
    return true;
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Por favor corrige los campos marcados.',
      confirmButtonText: 'Aceptar',
      timer: 6000,
      timerProgressBar: true,
    });
    return false;
  }
}

// Funciones de validación para el formulario de modificar
function validar_cliente_modificado() {
  var cliente = document.getElementById('clienteIdEdit');
  var error = document.getElementById('errorClienteEdit');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  cliente.classList.remove('input-valid');
  cliente.style.background = '';

  var valor = cliente.value;

  if (valor === '') {
    error.innerHTML = 'Debe seleccionar un cliente.';
    return false;
  }

  if (!/^\d+$/.test(valor) || valor <= 0) {
    error.innerHTML = 'Cliente inválido.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cliente.classList.add('input-valid');
  cliente.style.background = '#e7f7f0';
  return true;
}

function validar_direccion_modificado() {
  var direccion = document.getElementById('direccionEntregaEdit');
  var error = document.getElementById('errorDireccionEdit');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  direccion.classList.remove('input-valid');
  direccion.style.background = '';

  var valor = direccion.value.trim();

  if (valor === '') {
    error.innerHTML = 'La dirección es requerida.';
    return false;
  }

  if (valor.length < 10) {
    error.innerHTML = 'La dirección debe tener al menos 10 caracteres.';
    return false;
  }

  if (valor.length > 300) {
    error.innerHTML = 'La dirección no puede exceder 300 caracteres.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  direccion.classList.add('input-valid');
  direccion.style.background = '#e7f7f0';
  return true;
}

function validar_telefono_modificado() {
  var telefono = document.getElementById('telefonoEntregaEdit');
  var error = document.getElementById('errorTelefonoEdit');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  telefono.classList.remove('input-valid');
  telefono.style.background = '';

  var valor = telefono.value.trim();

  if (valor !== '') {
    var regex = /^[0-9]{4}-[0-9]{6,7}$/;
    if (!regex.test(valor)) {
      error.innerHTML = 'Formato inválido. Use: 04XX-XXXXXXX';
      return false;
    }
  }

  if (valor !== '') {
    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    telefono.classList.add('input-valid');
    telefono.style.background = '#e7f7f0';
  } else {
    error.innerHTML = '';
  }
  return true;
}

function validar_fecha_modificado() {
  var fecha = document.getElementById('fechaProgramadaEdit');
  var error = document.getElementById('errorFechaEdit');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  fecha.classList.remove('input-valid');
  fecha.style.background = '';

  var valor = fecha.value;

  if (valor === '') {
    error.innerHTML = 'La fecha programada es requerida.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  fecha.classList.add('input-valid');
  fecha.style.background = '#e7f7f0';
  return true;
}

function validar_observaciones_modificado() {
  var observaciones = document.getElementById('observacionesEntregaEdit');
  var error = document.getElementById('errorObservacionesEdit');

  error.innerHTML = '';
  error.style.color = '#dc3545';
  observaciones.classList.remove('input-valid');
  observaciones.style.background = '';

  var valor = observaciones.value;

  // Filtrar caracteres no permitidos en tiempo real
  valor = valor.replace(/[<>"']/g, '');
  observaciones.value = valor;

  if (valor.length > 270) {
    error.innerHTML = 'Las observaciones no pueden exceder 270 caracteres.';
    return false;
  }

  if (valor.trim() === '') {
    error.innerHTML = '';
    observaciones.classList.remove('input-valid');
    observaciones.style.background = '';
    return true;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  observaciones.classList.add('input-valid');
  observaciones.style.background = '#e7f7f0';
  return true;
}

function validar_formulario_modificado() {
  const cliente_valido = validar_cliente_modificado();
  const pedido_valido = validar_pedido_modificado();
  const direccion_valida = validar_direccion_modificado();
  const telefono_valido = validar_telefono_modificado();
  const fecha_valida = validar_fecha_modificado();
  const observaciones_validas = validar_observaciones_modificado();
  const sector_valido = validar_sector_modificado();
  const cajas_validas = validar_cajas_modificado();

  if (cliente_valido && pedido_valido && direccion_valida && telefono_valido && fecha_valida && observaciones_validas && sector_valido && cajas_validas) {
    // Re-enable disabled selects so their values are submitted
    document.getElementById('clienteIdEdit').disabled = false;
    document.getElementById('pedidoIdEdit').disabled = false;
    return true;
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Por favor corrige los campos marcados.',
      confirmButtonText: 'Aceptar',
      timer: 6000,
      timerProgressBar: true,
    });
    return false;
  }
}

// Establecer fecha mínima al cargar el modal
document.addEventListener('DOMContentLoaded', function() {
  var fechaInput = document.getElementById('fechaProgramada');
  if (fechaInput) {
    var now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    fechaInput.min = now.toISOString().slice(0, 16);
    fechaInput.value = now.toISOString().slice(0, 16);
  }
});
