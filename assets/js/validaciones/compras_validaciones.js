function actualizarContador(input, max) {
    var el = input.parentElement.querySelector('.contador-char span');
    if (el) {
        el.textContent = input.value.length;
    }
}

function formatear_telefono() {
  var telefono = document.getElementById('telefonoCompra');
  var valor = telefono.value.replace(/\D/g, '');
  if (valor.length >= 4) {
    valor = valor.substring(0, 4) + '-' + valor.substring(4, 11);
  }
  telefono.value = valor;
}

function validar_proveedor() {
  var input = document.getElementById('proveedorId');
  var error = document.getElementById('errorProveedor');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '') {
    error.innerHTML = 'Debe seleccionar un proveedor.';
    error.style.color = '#dc3545';
    return false;
  }
  if (!/^\d+$/.test(valor) || valor <= 0) {
    error.innerHTML = 'Proveedor inválido.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_fecha() {
  var input = document.getElementById('fechaCompra');
  var error = document.getElementById('errorFecha');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '') {
    error.innerHTML = 'La fecha es requerida.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_materiaPrimaSelect() {
  var input = document.getElementById('materiasPrimas');
  var error = document.getElementById('errorMateriaPrimaSelect');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '') {
    error.innerHTML = 'Debe seleccionar una Materia Prima.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_cantidad() {
  var input = document.getElementById('cantidadMateriaPrima');
  var error = document.getElementById('errorCantidad');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '' || parseFloat(valor) <= 0) {
    error.innerHTML = 'La cantidad es requerida y debe ser mayor a 0.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_diasCredito() {
  var input = document.getElementById('diasCredito');
  input.value = input.value.replace(/\D/g, '');
  var error = document.getElementById('errorCredito');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '' || parseInt(valor) <= 0 || parseInt(valor) > 30) {
    error.innerHTML = 'Los d\u00edas cr\u00e9dito deben ser mayor a 0 y menor o igual a 30.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_precio() {
  var input = document.getElementById('precioMateriaPrima');
  var error = document.getElementById('errorPrecio');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '' || parseFloat(valor) <= 0) {
    error.innerHTML = 'El precio es requerido y debe ser mayor a 0.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_total() {
  var input = document.getElementById('totalCompra');
  var error = document.getElementById('errorTotal');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value.trim();
  if (valor === '') {
    error.innerHTML = 'El total es requerido.';
    error.style.color = '#dc3545';
    return false;
  }
  var valorNum = parseFloat(valor);
  if (isNaN(valorNum) || valorNum <= 0) {
    error.innerHTML = 'El total debe ser mayor a 0.';
    error.style.color = '#dc3545';
    return false;
  }
  var partes = valor.split('.');
  if (partes.length > 1 && partes[1].length > 2) {
    error.innerHTML = 'M\u00e1ximo 2 decimales permitidos.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_observaciones() {
  var input = document.getElementById('observacionesCompra');
  var error = document.getElementById('errorObservaciones');
  var valor = input.value.trim();
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  if (valor === '') {
    error.innerHTML = 'La observaci\u00f3n es requerida.';
    error.style.color = '#dc3545';
    return false;
  }
  if (valor.length > 100) {
    error.innerHTML = 'Las observaciones no pueden exceder 100 caracteres.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_formulario() {
  const proveedor_valido = validar_proveedor();
  const fecha_valida = validar_fecha();
  const total_valido = validar_total();
  const observaciones_validas = validar_observaciones();

  var fechaInput = document.getElementById('fechaCompra');
  if (fechaInput.value === '') {
    var today = new Date().toISOString().split('T')[0];
    fechaInput.value = today;
    validar_fecha();
  }

  if (proveedor_valido && fecha_valida && total_valido && observaciones_validas) {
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

document.addEventListener('DOMContentLoaded', function() {
  var fechaInput = document.getElementById('fechaCompra');
  if (fechaInput) {
    var today = new Date().toISOString().split('T')[0];
    fechaInput.value = today;
  }
});


// ==========================================
// FUNCIONES DE VALIDACIÓN PARA MODIFICAR / EDITAR
// ==========================================

function validar_proveedor_edit() {
  var input = document.getElementById('proveedorIdEdit');
  var error = document.getElementById('errorProveedorEdit');
  if (!input || !error) return false;

  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';

  var valor = input.value;
  if (valor === '') {
    error.innerHTML = 'Debe seleccionar un proveedor.';
    error.style.color = '#dc3545';
    return false;
  }
  if (!/^\d+$/.test(valor) || parseInt(valor) <= 0) {
    error.innerHTML = 'Proveedor inválido.';
    error.style.color = '#dc3545';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_fecha_edit() {
  var input = document.getElementById('fechaCompraEdit');
  var error = document.getElementById('errorFechaEdit');
  if (!input || !error) return false;

  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';

  var valor = input.value;
  if (valor === '') {
    error.innerHTML = 'La fecha es requerida.';
    error.style.color = '#dc3545';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_diasCredito_edit() {
  var input = document.getElementById('diasCreditoEdit');
  var error = document.getElementById('errorCreditoEdit');
  if (!input || !error) return false;

  input.value = input.value.replace(/\D/g, '');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';

  var valor = input.value;
  if (valor === '' || parseInt(valor) <= 0 || parseInt(valor) > 30) {
    error.innerHTML = 'Los días crédito deben ser mayor a 0 y menor o igual a 30.';
    error.style.color = '#dc3545';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_observaciones_edit() {
  var input = document.getElementById('observacionesCompraEdit');
  var error = document.getElementById('errorObservacionesEdit');
  if (!input || !error) return false;

  var valor = input.value.trim();
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';

  if (valor.length > 100) {
    error.innerHTML = 'Las observaciones no pueden exceder 100 caracteres.';
    error.style.color = '#dc3545';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_total_edit() {
  var input = document.getElementById('totalEdit');
  var error = document.getElementById('errorTotalEdit');
  if (!input || !error) return false;

  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';

  var valor = input.value.trim();
  if (valor === '') {
    error.innerHTML = 'El total es requerido.';
    error.style.color = '#dc3545';
    return false;
  }

  var valorNum = parseFloat(valor);
  if (isNaN(valorNum) || valorNum <= 0) {
    error.innerHTML = 'El total debe ser mayor a 0.';
    error.style.color = '#dc3545';
    return false;
  }

  var partes = valor.split('.');
  if (partes.length > 1 && partes[1].length > 2) {
    error.innerHTML = 'Máximo 2 decimales permitidos.';
    error.style.color = '#dc3545';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_precioEdit() {
  var input = document.getElementById('precioMateriaPrimaEdit');
  var error = document.getElementById('errorPrecioEdit');
  error.innerHTML = '';
  input.classList.remove('input-valid');
  input.style.background = '';
  input.style.border = '';
  input.style.backgroundColor = '';
  var valor = input.value;
  if (valor === '' || parseFloat(valor) <= 0) {
    error.innerHTML = 'El precio es requerido y debe ser mayor a 0.';
    error.style.color = '#dc3545';
    return false;
  }
  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

// ==========================================
// VALIDACIÓN DEL FORMULARIO DE EDICIÓN AL ENVIAR
// ==========================================

function validar_formulario_editar() {
  const proveedor_valido = validar_proveedor_edit();
  const fecha_valida = validar_fecha_edit();
  const credito_valido = validar_diasCredito_edit();
  const total_valido = validar_total_edit();
  const precio_valido = validar_precioEdit();
  const observaciones_validas = validar_observaciones_edit();

  // Validar que al menos exista una materia prima agregada en el detalle
  const materiasCargadas = document.querySelectorAll('#contenedorMateriasPrimas [id^="materia_"]').length;
  const materiasNuevas = document.querySelectorAll('#contenedorMateriaPrimaEdit [id^="materia_"]').length;
  
  if ((materiasCargadas + materiasNuevas) === 0) {
    Swal.fire({
      icon: 'error',
      title: 'Materias Primas Requeridas',
      text: 'Debe agregar al menos una materia prima a la compra.',
      confirmButtonText: 'Aceptar',
      timer: 5000,
      timerProgressBar: true
    });
    return false;
  }

  var fechaInput = document.getElementById('fechaCompraEdit');
  if (fechaInput && fechaInput.value === '') {
    var today = new Date().toISOString().split('T')[0];
    fechaInput.value = today;
    validar_fecha_edit();
  }

  if (proveedor_valido && fecha_valida && credito_valido && precio_valido && total_valido && observaciones_validas) {
    return true;
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Por favor corrige los campos marcados.',
      confirmButtonText: 'Aceptar',
      timer: 6000,
      timerProgressBar: true
    });
    return false;
  }
}

// Auto-asignación de fecha predeterminada para el formulario de edición al cargar la página
document.addEventListener('DOMContentLoaded', function() {
  var fechaInputEdit = document.getElementById('fechaCompraEdit');
  if (fechaInputEdit && !fechaInputEdit.value) {
    var today = new Date().toISOString().split('T')[0];
    fechaInputEdit.value = today;
  }
});