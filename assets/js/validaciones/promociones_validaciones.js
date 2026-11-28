function actualizarContador(input, max) {
  var container = input.parentElement;
  var span = container.querySelector('.contador-char span');
  if (span) {
    var len = input.value.length;
    span.textContent = len;
    if (len > max) {
      span.style.color = '#dc3545';
    } else if (len > max * 0.9) {
      span.style.color = '#e67e22';
    } else {
      span.style.color = '';
    }
  }
}

function modificarPlaceholder() {
  const tipo = document.getElementById('tipoPromocion').value;
  const valorInput = document.getElementById('valorPromocion');

  if (tipo === 'porcentaje') {
    valorInput.placeholder = 'Ej: 10 (para 10%)';
    valorInput.max = 100;
  } else if (tipo === '2x1') {
    valorInput.placeholder = '2';
    valorInput.value = '2';
    valorInput.readOnly = true;
  } else if (tipo === 'monto_fijo') {
    valorInput.placeholder = 'Ej: 50 (monto en $)';
    valorInput.max = 999999;
    valorInput.readOnly = false;
  } else {
    valorInput.placeholder = '10';
    valorInput.readOnly = false;
  }
}

function modificarPlaceholderEdit() {
  const tipo = document.getElementById('tipoPromocionEdit').value;
  const valorInput = document.getElementById('valorPromocionEdit');

  if (tipo === 'porcentaje') {
    valorInput.placeholder = 'Ej: 10 (para 10%)';
    valorInput.max = 100;
  } else if (tipo === '2x1') {
    valorInput.placeholder = '2';
    valorInput.value = '2';
    valorInput.readOnly = true;
  } else if (tipo === 'monto_fijo') {
    valorInput.placeholder = 'Ej: 50 (monto en $)';
    valorInput.max = 999999;
    valorInput.readOnly = false;
  } else {
    valorInput.placeholder = '10';
    valorInput.readOnly = false;
  }
}

function validar_codigo() { return true; }

function validar_codigo_modificado() { return true; }

function validar_nombrePromo() {
  var input = document.getElementById('nombrePromocion');
  var error = document.getElementById('errorNombre');

  input.value = input.value.replace(/[^a-zA-Z0-9\s\-_%áéíóúÁÉÍÓÚñÑ]/g, '');
  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  const regex = /^[a-zA-Z0-9\s\-_%áéíóúÁÉÍÓÚñÑ]{5,60}$/;
  var valor = input.value.trim();

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre no puede estar vac\u00edo.';
    return false;
  }

  if (valor.length < 5 || valor.length > 60) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre debe tener entre 5 y 60 caracteres.';
    return false;
  }

  if (!regex.test(valor)) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre contiene caracteres no permitidos.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_descripcion() {
  var input = document.getElementById('descripcionPromocion');
  var error = document.getElementById('errorDescripcion');

  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valor = input.value.trim();

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'La descripci\u00f3n no puede estar vac\u00eda.';
    return false;
  }

  if (valor.length > 100) {
    error.style.color = '#dc3545';
    error.innerHTML = 'La descripci\u00f3n no puede exceder 100 caracteres.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_tipo() {
  var input = document.getElementById('tipoPromocion');
  var error = document.getElementById('errorTipo');

  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valor = input.value;
  var tiposPermitidos = ['porcentaje', '2x1', 'monto_fijo'];

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'Debe seleccionar un tipo de promoci\u00f3n.';
    return false;
  }

  if (!tiposPermitidos.includes(valor)) {
    error.style.color = '#dc3545';
    error.innerHTML = 'Tipo de promoci\u00f3n inv\u00e1lido.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_valor() {
  var input = document.getElementById('valorPromocion');
  var error = document.getElementById('errorValor');
  var tipo = document.getElementById('tipoPromocion').value;

  input.value = input.value.replace(/[^0-9.\-]/g, '');
  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valorNum = parseFloat(input.value);

  if (isNaN(valorNum) || input.value.trim() === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'El valor es requerido.';
    return false;
  }

  if (valorNum < 0) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El valor no puede ser negativo.';
    return false;
  }

  if (tipo === 'porcentaje' && valorNum > 100) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El porcentaje no puede exceder 100%.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_fechas() {
  var fechaInicio = document.getElementById('fechaInicio');
  var fechaFin = document.getElementById('fechaFin');
  var errorInicio = document.getElementById('errorFechaInicio');
  var errorFin = document.getElementById('errorFechaFin');

  fechaInicio.classList.remove('input-valid');
  fechaInicio.style.background = '';
  fechaFin.classList.remove('input-valid');
  fechaFin.style.background = '';
  errorInicio.innerHTML = '';
  errorInicio.style.color = '';
  errorFin.innerHTML = '';
  errorFin.style.color = '';

  var inicio = fechaInicio.value;
  var fin = fechaFin.value;

  if (inicio === '') {
    errorInicio.style.color = '#dc3545';
    errorInicio.innerHTML = 'La fecha de inicio es requerida.';
    return false;
  }

  if (fin === '') {
    errorFin.style.color = '#dc3545';
    errorFin.innerHTML = 'La fecha de fin es requerida.';
    return false;
  }

  if (inicio > fin) {
    errorInicio.style.color = '#dc3545';
    errorInicio.innerHTML = 'La fecha de inicio no puede ser mayor que la fecha de fin.';
    return false;
  }

  errorInicio.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  errorFin.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  fechaInicio.classList.add('input-valid');
  fechaInicio.style.background = '#e7f7f0';
  fechaFin.classList.add('input-valid');
  fechaFin.style.background = '#e7f7f0';
  return true;
}

function validar_formulario_promocion() {
  const codigo_valido = validar_codigo();
  const nombre_valido = validar_nombrePromo();
  const descripcion_valida = validar_descripcion();
  const tipo_valido = validar_tipo();
  const valor_valido = validar_valor();
  const fechas_validas = validar_fechas();

  if (codigo_valido && nombre_valido && descripcion_valida && tipo_valido && valor_valido && fechas_validas) {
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

function validar_nombre_modificado() {
  var input = document.getElementById('nombrePromocionEdit');
  var error = document.getElementById('errorNombreEdit');

  input.value = input.value.replace(/[^a-zA-Z0-9\s\-_%áéíóúÁÉÍÓÚñÑ]/g, '');
  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  const regex = /^[a-zA-Z0-9\s\-_%áéíóúÁÉÍÓÚñÑ]{5,60}$/;
  var valor = input.value.trim();

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre no puede estar vac\u00edo.';
    return false;
  }

  if (valor.length < 5 || valor.length > 60) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre debe tener entre 5 y 60 caracteres.';
    return false;
  }

  if (!regex.test(valor)) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El nombre contiene caracteres no permitidos.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_descripcion_modificado() {
  var input = document.getElementById('descripcionPromocionEdit');
  var error = document.getElementById('errorDescripcionEdit');

  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valor = input.value.trim();

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'La descripci\u00f3n no puede estar vac\u00eda.';
    return false;
  }

  if (valor.length > 100) {
    error.style.color = '#dc3545';
    error.innerHTML = 'La descripci\u00f3n no puede exceder 100 caracteres.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_tipo_modificado() {
  var input = document.getElementById('tipoPromocionEdit');
  var error = document.getElementById('errorTipoEdit');

  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valor = input.value;
  var tiposPermitidos = ['porcentaje', '2x1', 'monto_fijo'];

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'Debe seleccionar un tipo de promoci\u00f3n.';
    return false;
  }

  if (!tiposPermitidos.includes(valor)) {
    error.style.color = '#dc3545';
    error.innerHTML = 'Tipo de promoci\u00f3n inv\u00e1lido.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_valor_modificado() {
  var input = document.getElementById('valorPromocionEdit');
  var error = document.getElementById('errorValorEdit');
  var tipo = document.getElementById('tipoPromocionEdit').value;

  input.value = input.value.replace(/[^0-9.\-]/g, '');
  input.classList.remove('input-valid');
  input.style.background = '';
  error.innerHTML = '';
  error.style.color = '';

  var valorNum = parseFloat(input.value);

  if (isNaN(valorNum) || input.value.trim() === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'El valor es requerido.';
    return false;
  }

  if (valorNum < 0) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El valor no puede ser negativo.';
    return false;
  }

  if (tipo === 'porcentaje' && valorNum > 100) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El porcentaje no puede exceder 100%.';
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  error.style.color = '';
  input.classList.add('input-valid');
  input.style.background = '#e7f7f0';
  return true;
}

function validar_fechas_modificado() {
  var fechaInicio = document.getElementById('fechaInicioEdit');
  var fechaFin = document.getElementById('fechaFinEdit');
  var errorInicio = document.getElementById('errorFechaInicioEdit');
  var errorFin = document.getElementById('errorFechaFinEdit');

  fechaInicio.classList.remove('input-valid');
  fechaInicio.style.background = '';
  fechaFin.classList.remove('input-valid');
  fechaFin.style.background = '';
  errorInicio.innerHTML = '';
  errorInicio.style.color = '';
  errorFin.innerHTML = '';
  errorFin.style.color = '';

  var inicio = fechaInicio.value;
  var fin = fechaFin.value;

  if (inicio === '') {
    errorInicio.style.color = '#dc3545';
    errorInicio.innerHTML = 'La fecha de inicio es requerida.';
    return false;
  }

  if (fin === '') {
    errorFin.style.color = '#dc3545';
    errorFin.innerHTML = 'La fecha de fin es requerida.';
    return false;
  }

  if (inicio > fin) {
    errorInicio.style.color = '#dc3545';
    errorInicio.innerHTML = 'La fecha de inicio no puede ser mayor que la fecha de fin.';
    return false;
  }

  errorInicio.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  errorFin.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">\u2713 Correcto</span>';
  fechaInicio.classList.add('input-valid');
  fechaInicio.style.background = '#e7f7f0';
  fechaFin.classList.add('input-valid');
  fechaFin.style.background = '#e7f7f0';
  return true;
}

function validar_formulario_modificado() {
  const codigo_valido = validar_codigo_modificado();
  const nombre_valido = validar_nombre_modificado();
  const descripcion_valida = validar_descripcion_modificado();
  const tipo_valido = validar_tipo_modificado();
  const valor_valido = validar_valor_modificado();
  const fechas_validas = validar_fechas_modificado();

  if (codigo_valido && nombre_valido && descripcion_valida && tipo_valido && valor_valido && fechas_validas) {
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
