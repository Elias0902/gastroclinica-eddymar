function actualizarContador(input, max) {
    var container = input.closest('.form-group') || input.parentElement;
    var span = container.querySelector('.contador-char span');
    if (span) {
        span.textContent = input.value.length;
    }
}

function cargarDiasCredito() {
    var clienteSelect = document.getElementById('clienteId');
    var diasCreditoInput = document.getElementById('diasCredito');
    var selectedOption = clienteSelect.options[clienteSelect.selectedIndex];
    var diasCredito = selectedOption.getAttribute('data-dias');
    
    if (diasCredito && diasCredito > 0) {
        diasCreditoInput.value = diasCredito;
    } else {
        diasCreditoInput.value = 0;
    }
    
    validar_dias_credito();
}

function validar_cliente() {
    var cliente = document.getElementById('clienteId');
    var error = document.getElementById('errorCliente');

    cliente.classList.remove('input-valid', 'is-invalid', 'is-valid');
    cliente.style.background = '';

    var valor = cliente.value;

    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'Debe seleccionar un cliente.';
        cliente.classList.remove('is-valid');
        cliente.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    cliente.classList.add('input-valid', 'is-valid');
    cliente.style.background = '#e7f7f0';
    cliente.classList.remove('is-invalid');
    return true;
}

function validar_dias_credito() {
    var diasCredito = document.getElementById('diasCredito');
    var error = document.getElementById('errorCredito');

    diasCredito.classList.remove('input-valid', 'is-invalid', 'is-valid');
    diasCredito.style.background = '';

    var valor = diasCredito.value;

    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'Los días crédito son requeridos.';
        diasCredito.classList.remove('is-valid');
        diasCredito.classList.add('is-invalid');
        return false;
    }

    if (parseInt(valor) < 0) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Los días crédito no pueden ser negativos.';
        diasCredito.classList.remove('is-valid');
        diasCredito.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    diasCredito.classList.add('input-valid', 'is-valid');
    diasCredito.style.background = '#e7f7f0';
    diasCredito.classList.remove('is-invalid');
    return true;
}

function validar_fechaPedido() {
    var fecha = document.getElementById('fechaPedido');
    var error = document.getElementById('errorFechaPedido');

    fecha.classList.remove('input-valid', 'is-invalid', 'is-valid');
    fecha.style.background = '';

    var valor = fecha.value;

    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'La fecha es requerida.';
        fecha.classList.remove('is-valid');
        fecha.classList.add('is-invalid');
        return false;
    }

    var fechaActual = new Date().toISOString().split('T')[0];
    if (valor > fechaActual) {
        error.style.color = '#dc3545';
        error.innerHTML = 'La fecha no puede ser futura.';
        fecha.classList.remove('is-valid');
        fecha.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    fecha.classList.add('input-valid', 'is-valid');
    fecha.style.background = '#e7f7f0';
    fecha.classList.remove('is-invalid');
    return true;
}

function validar_producto() {
    var producto = document.getElementById('productos');
    var error = document.getElementById('errorProducto');

    producto.classList.remove('input-valid', 'is-invalid', 'is-valid');
    producto.style.background = '';

    var valor = producto.value;

    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'Debe seleccionar un producto.';
        producto.classList.remove('is-valid');
        producto.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    producto.classList.add('input-valid', 'is-valid');
    producto.style.background = '#e7f7f0';
    producto.classList.remove('is-invalid');
    return true;
}

function validar_cantidad() {
    var cantidad = document.getElementById('cantidadProducto');
    var error = document.getElementById('errorCantidad');

    cantidad.classList.remove('input-valid', 'is-invalid', 'is-valid');
    cantidad.style.background = '';

    var valor = cantidad.value;

    if (valor === '' || parseFloat(valor) <= 0) {
        error.style.color = '#dc3545';
        error.innerHTML = 'La cantidad es requerida y debe ser mayor a 0.';
        cantidad.classList.remove('is-valid');
        cantidad.classList.add('is-invalid');
        return false;
    }

    if (!/^\d+(\.\d+)?$/.test(valor)) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Ingrese una cantidad válida.';
        cantidad.classList.remove('is-valid');
        cantidad.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    cantidad.classList.add('input-valid', 'is-valid');
    cantidad.style.background = '#e7f7f0';
    cantidad.classList.remove('is-invalid');
    return true;
}

function validar_precioPedido() {
    var precio = document.getElementById('precioProductoPedido');
    var error = document.getElementById('errorPrecioPedido');

    precio.classList.remove('input-valid', 'is-invalid', 'is-valid');
    precio.style.background = '';

    var valor = precio.value;

    if (valor === '' || parseFloat(valor) <= 0) {
        error.style.color = '#dc3545';
        error.innerHTML = 'El precio es requerido y debe ser mayor a 0.';
        precio.classList.remove('is-valid');
        precio.classList.add('is-invalid');
        return false;
    }

    var partes = valor.toString().split('.');
    if (partes.length > 1 && partes[1].length > 2) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Máximo 2 decimales permitidos.';
        precio.classList.remove('is-valid');
        precio.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    precio.classList.add('input-valid', 'is-valid');
    precio.style.background = '#e7f7f0';
    precio.classList.remove('is-invalid');
    return true;
}

function validar_telefonoPedido() {
    var telefono = document.getElementById('telefonoPedido');
    var error = document.getElementById('errorTelefonoPedido');

    telefono.classList.remove('input-valid', 'is-invalid', 'is-valid');
    telefono.style.background = '';

    var valor = telefono.value.trim();

    // 1. Validar si está vacío
    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'El teléfono no puede estar vacío';
        telefono.classList.add('is-invalid');
        return false;
    }

    // 2. Validar que contenga SOLO números (rechaza guiones '-', espacios u otros caracteres)
    if (!/^[0-9]+$/.test(valor)) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Solo se permiten números (sin guiones ni espacios)';
        telefono.classList.add('is-invalid');
        return false;
    }

    // 3. Validar longitud exacta de 11 dígitos
    if (valor.length !== 11) {
        error.style.color = '#dc3545';
        error.innerHTML = 'El teléfono debe tener exactamente 11 dígitos numéricos';
        telefono.classList.add('is-invalid');
        return false;
    }

    // 4. Validar prefijos autorizados (0412, 0422, 0414, 0424, 0416, 0426, 0251)
    var regexPrefijo = /^(0412|0422|0414|0424|0416|0426|0251)/;
    if (!regexPrefijo.test(valor)) {
        error.style.color = '#dc3545';
        error.innerHTML = 'El prefijo no es válido (ej. 0412, 0414, 0251, etc.)';
        telefono.classList.add('is-invalid');
        return false;
    }

    // Éxito
    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    telefono.classList.add('input-valid', 'is-valid');
    telefono.style.background = '#e7f7f0';
    return true;
}

function validar_direccionPedido() {
    var direccion = document.getElementById('direccionPedido');
    var error = document.getElementById('errorDireccionPedido');

    direccion.classList.remove('input-valid', 'is-invalid', 'is-valid');
    direccion.style.background = '';
    actualizarContador(direccion, 300);

    var valor = direccion.value.trim();

    if (valor === '') {
        error.style.color = '#dc3545';
        error.innerHTML = 'La dirección de entrega es requerida.';
        direccion.classList.remove('is-valid');
        direccion.classList.add('is-invalid');
        return false;
    }

    if (valor.length < 5) {
        error.style.color = '#dc3545';
        error.innerHTML = 'La dirección debe tener al menos 5 caracteres.';
        direccion.classList.remove('is-valid');
        direccion.classList.add('is-invalid');
        return false;
    }

    if (valor.length > 200) {
        error.style.color = '#dc3545';
        error.innerHTML = 'La dirección no puede exceder 200 caracteres.';
        direccion.classList.remove('is-valid');
        direccion.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    direccion.classList.add('input-valid', 'is-valid');
    direccion.style.background = '#e7f7f0';
    direccion.classList.remove('is-invalid');
    return true;
}

function validar_observaciones() {
    var observaciones = document.getElementById('observacionesPedido');
    var error = document.getElementById('errorObservaciones');

    observaciones.classList.remove('input-valid', 'is-invalid', 'is-valid');
    observaciones.style.background = '';
    actualizarContador(observaciones, 500);

    var valor = observaciones.value.trim();

    if (valor.length > 500) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Las observaciones no pueden exceder 500 caracteres.';
        observaciones.classList.remove('is-valid');
        observaciones.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    if (valor !== '') {
        observaciones.classList.add('input-valid', 'is-valid');
        observaciones.style.background = '#e7f7f0';
    }
    observaciones.classList.remove('is-invalid');
    return true;
}

function validar_subtotal() {
    var subtotal = document.getElementById('subtotal');
    var error = document.getElementById('errorSubtotal');

    if (!subtotal) return true;
    
    subtotal.classList.remove('input-valid', 'is-invalid', 'is-valid');
    subtotal.style.background = '';

    var valor = subtotal.value;

    if (valor === '' || parseFloat(valor) <= 0) {
        error.style.color = '#dc3545';
        error.innerHTML = 'El subtotal debe ser mayor a 0.';
        subtotal.classList.remove('is-valid');
        subtotal.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    subtotal.classList.add('input-valid', 'is-valid');
    subtotal.style.background = '#e7f7f0';
    subtotal.classList.remove('is-invalid');
    return true;
}

function validar_total() {
    var total = document.getElementById('total');
    var error = document.getElementById('errorTotal');

    if (!total) return true;
    
    total.classList.remove('input-valid', 'is-invalid', 'is-valid');
    total.style.background = '';

    var valor = total.value;

    if (valor === '' || parseFloat(valor) <= 0) {
        error.style.color = '#dc3545';
        error.innerHTML = 'El total debe ser mayor a 0.';
        total.classList.remove('is-valid');
        total.classList.add('is-invalid');
        return false;
    }

    var partes = valor.toString().split('.');
    if (partes.length > 1 && partes[1].length > 2) {
        error.style.color = '#dc3545';
        error.innerHTML = 'Máximo 2 decimales permitidos.';
        total.classList.remove('is-valid');
        total.classList.add('is-invalid');
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    total.classList.add('input-valid', 'is-valid');
    total.style.background = '#e7f7f0';
    total.classList.remove('is-invalid');
    return true;
}

function validar_productos_agregados() {
    const contenedor = document.getElementById('contenedorProducto');
    const items = contenedor ? contenedor.querySelectorAll('.producto-item-row') : [];
    if (items.length === 0) {
        mostrarAlerta('Debe agregar al menos un producto', 'warning');
        return false;
    }
    return true;
}

function validar_formulario_Pedido() {
    const cliente_valido = validar_cliente();
    const dias_credito_valido = validar_dias_credito();
    const fecha_valida = validar_fechaPedido();
    const telefono_valido = validar_telefonoPedido();
    const direccion_valida = validar_direccionPedido();
    const observaciones_validas = validar_observaciones();
    const productos_validos = validar_productos_agregados();
    const subtotal_valido = validar_subtotal();
    const total_valido = validar_total();

    var fechaInput = document.getElementById('fechaPedido');
    if (fechaInput.value === '') {
        var today = new Date().toISOString().split('T')[0];
        fechaInput.value = today;
        validar_fecha();
    }

    const contenedor = document.getElementById('contenedorProducto');
    const items = contenedor ? contenedor.querySelectorAll('.producto-item-row') : [];
    if (items.length === 0) {
        mostrarAlerta('Debe agregar al menos un producto al pedido', 'warning');
        return false;
    }

    let totalCajas = 0;
    items.forEach(row => {
        const qtyInput = row.querySelector('.cantidad-item');
        if (qtyInput) totalCajas += parseFloat(qtyInput.value) || 0;
    });
    if (totalCajas < 100) {
        mostrarAlerta('El pedido debe tener al menos 100 cajas en total. Actual: ' + totalCajas, 'warning');
        return false;
    }
    if (totalCajas > 300) {
        mostrarAlerta('El pedido no puede exceder 300 cajas. Actual: ' + totalCajas, 'warning');
        return false;
    }

    if (cliente_valido && dias_credito_valido && fecha_valida && telefono_valido && 
        direccion_valida && observaciones_validas && productos_validos && subtotal_valido && total_valido) {
        
        return true;
    } else {
        var primerError = document.querySelector('.is-invalid');
        if (primerError) {
            primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            primerError.focus();
        }
        
        Swal.fire({
            icon: 'error',
            title: 'Error de validación',
            text: 'Por favor corrija los campos marcados en rojo y asegúrese de agregar al menos un producto.',
            confirmButtonText: 'Aceptar',
            timer: 5000,
            timerProgressBar: true,
        });
        return false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var fechaInput = document.getElementById('fechaPedido');
    if (fechaInput && fechaInput.value === '') {
        var today = new Date().toISOString().split('T')[0];
        fechaInput.value = today;
    }
    
    const checkboxIva = document.getElementById('aplicarIva');
    if (checkboxIva) {
        checkboxIva.addEventListener('change', modificarTotalConIva);
    }
    
    const modal = document.getElementById('pedidoModal');
    if (modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            const contenedor = document.getElementById('contenedorProducto');
            if (contenedor) {
                contenedor.querySelectorAll('.producto-item-row').forEach(el => el.remove());
            }
            document.getElementById('subtotal').value = '';
            document.getElementById('total').value = '';
            document.getElementById('aplicarIva').checked = false;
        });
    }
});

function limpiar_validaciones() {
    const inputs = document.querySelectorAll('#formPedido input, #formPedido select, #formPedido textarea');
    inputs.forEach(input => {
        input.classList.remove('is-valid', 'is-invalid', 'input-valid');
        input.style.background = '';
    });
    
    const errores = document.querySelectorAll('[id^="error"]');
    errores.forEach(error => {
        error.innerHTML = '';
        error.style.color = '';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('compraModal');
    if (modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            limpiar_validaciones();
            materiasPrimasAgregadas = [];
            const tabla = document.getElementById('tablaMateriasPrimas');
            if (tabla) tabla.remove();
        });
    }
    
    const proveedorSelect = document.getElementById('proveedorId');
    if (proveedorSelect) {
        proveedorSelect.addEventListener('change', validar_proveedor);
        proveedorSelect.addEventListener('blur', validar_proveedor);
    }
    
    const diasCreditoInput = document.getElementById('diasCredito');
    if (diasCreditoInput) {
        diasCreditoInput.addEventListener('input', validar_dias_credito);
        diasCreditoInput.addEventListener('blur', validar_dias_credito);
    }
    
    const fechaInput = document.getElementById('fechaCompra');
    if (fechaInput) {
        fechaInput.addEventListener('input', validar_fecha);
        fechaInput.addEventListener('blur', validar_fecha);
    }
    
    const observacionesTextarea = document.getElementById('observacionesCompra');
    if (observacionesTextarea) {
        observacionesTextarea.addEventListener('input', validar_observaciones);
        observacionesTextarea.addEventListener('blur', validar_observaciones);
    }
});

function validar_cliente_modificado() {
  var cliente = document.getElementById('clienteIdEdit');
  var error = document.getElementById('errorClienteEdit');

  cliente.classList.remove('input-valid', 'is-invalid', 'is-valid');
  cliente.style.background = '';

  var valor = cliente.value;

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'Debe seleccionar un cliente.';
    cliente.classList.remove('is-valid');
    cliente.classList.add('is-invalid');
    return false;
  }

  if (!/^\d+$/.test(valor) || valor <= 0) {
    error.style.color = '#dc3545';
    error.innerHTML = 'Cliente inválido.';
    cliente.classList.remove('is-valid');
    cliente.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cliente.classList.add('input-valid', 'is-valid');
  cliente.style.background = '#e7f7f0';
  cliente.classList.remove('is-invalid');
  return true;
}

function validar_fecha_modificado() {
  var fecha = document.getElementById('fechaPedidoEdit');
  var error = document.getElementById('errorFechaEdit');

  fecha.classList.remove('input-valid', 'is-invalid', 'is-valid');
  fecha.style.background = '';

  var valor = fecha.value;

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'La fecha es requerida.';
    fecha.classList.remove('is-valid');
    fecha.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  fecha.classList.add('input-valid', 'is-valid');
  fecha.style.background = '#e7f7f0';
  fecha.classList.remove('is-invalid');
  return true;
}

function validar_telefono_modificado() {
  var telefono = document.getElementById('telefonoPedidoEdit');
  var error = document.getElementById('errorTelefonoEdit');

  telefono.classList.remove('input-valid', 'is-invalid', 'is-valid');
  telefono.style.background = '';

  var valor = telefono.value.trim();

  if (valor !== '') {
    var regex = /^[0-9]{4}-[0-9]{7}$/;
    if (!regex.test(valor)) {
      error.style.color = '#dc3545';
      error.innerHTML = 'Formato inválido. Use: 04XX-XXXXXXX';
      telefono.classList.remove('is-valid');
      telefono.classList.add('is-invalid');
      return false;
    }
  }

  if (valor !== '') {
    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    telefono.classList.add('input-valid', 'is-valid');
    telefono.style.background = '#e7f7f0';
    telefono.classList.remove('is-invalid');
  }
  return true;
}

function formatear_telefono_modificado() {
    var telefono = document.getElementById('telefonoPedidoEdit');
    var valor = telefono.value.replace(/\D/g, '');
    
    if (valor.length >= 4) {
        var parte1 = valor.substring(0, 4);
        var parte2 = valor.substring(4, 11);
        if (parte2) {
            telefono.value = parte1 + '-' + parte2;
        } else {
            telefono.value = parte1;
        }
    }
}

function validar_direccion_modificado() {
  var direccion = document.getElementById('direccionPedidoEdit');
  var error = document.getElementById('errorDireccionEdit');

  direccion.classList.remove('input-valid', 'is-invalid', 'is-valid');
  direccion.style.background = '';
  actualizarContador(direccion, 300);

  var valor = direccion.value.trim();

  if (valor.length > 300) {
    error.style.color = '#dc3545';
    error.innerHTML = 'La dirección no puede exceder 300 caracteres.';
    direccion.classList.remove('is-valid');
    direccion.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  direccion.classList.add('input-valid', 'is-valid');
  direccion.style.background = '#e7f7f0';
  direccion.classList.remove('is-invalid');
  return true;
}

function validar_observaciones_modificado() {
  var observaciones = document.getElementById('observacionesPedidoEdit');
  var error = document.getElementById('errorObservacionesEdit');

  observaciones.classList.remove('input-valid', 'is-invalid', 'is-valid');
  observaciones.style.background = '';
  actualizarContador(observaciones, 500);

  var valor = observaciones.value.trim();

  if (valor.length > 500) {
    error.style.color = '#dc3545';
    error.innerHTML = 'Las observaciones no pueden exceder 500 caracteres.';
    observaciones.classList.remove('is-valid');
    observaciones.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  observaciones.classList.add('input-valid', 'is-valid');
  observaciones.style.background = '#e7f7f0';
  observaciones.classList.remove('is-invalid');
  return true;
}

function validar_producto_modificado() {
  var producto = document.getElementById('productosEdit');
  var error = document.getElementById('errorProductoEdit');

  producto.classList.remove('input-valid', 'is-invalid', 'is-valid');
  producto.style.background = '';

  var valor = producto.value;

  if (valor === '') {
    error.style.color = '#dc3545';
    error.innerHTML = 'Debe seleccionar un producto.';
    producto.classList.remove('is-valid');
    producto.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  producto.classList.add('input-valid', 'is-valid');
  producto.style.background = '#e7f7f0';
  producto.classList.remove('is-invalid');
  return true;
}

function validar_cantidadEdit   () {
  var cantidad = document.getElementById('cantidadProductoEdit');
  var error = document.getElementById('errorCantidadEdit');

  cantidad.classList.remove('input-valid', 'is-invalid', 'is-valid');
  cantidad.style.background = '';

  var valor = cantidad.value;

  if (valor === '' || parseFloat(valor) <= 0) {
    error.style.color = '#dc3545';
    error.innerHTML = 'La cantidad es requerida y debe ser mayor a 0.';
    cantidad.classList.remove('is-valid');
    cantidad.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  cantidad.classList.add('input-valid', 'is-valid');
  cantidad.style.background = '#e7f7f0';
  cantidad.classList.remove('is-invalid');
  return true;
}

function validar_precioEdit() {
  var precio = document.getElementById('precioProductoEdit');
  var error = document.getElementById('errorPrecioEdit');

  precio.classList.remove('input-valid', 'is-invalid', 'is-valid');
  precio.style.background = '';

  var valor = precio.value;

  if (valor === '' || parseFloat(valor) <= 0) {
    error.style.color = '#dc3545';
    error.innerHTML = 'El precio es requerido y debe ser mayor a 0.';
    precio.classList.remove('is-valid');
    precio.classList.add('is-invalid');
    return false;
  }

  error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
  error.style.color = '';
  precio.classList.add('input-valid', 'is-valid');
  precio.style.background = '#e7f7f0';
  precio.classList.remove('is-invalid');
  return true;
}

function validar_formulario_modificado() {
  const cliente_valido = validar_cliente_modificado();
  const fecha_valida = validar_fecha_modificado();
  const telefono_valido = validar_telefono_modificado();
  const direccion_valida = validar_direccion_modificado();
  const observaciones_validas = validar_observaciones_modificado();

  if (cliente_valido && fecha_valida && telefono_valido && direccion_valida && observaciones_validas) {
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
  var fechaInput = document.getElementById('fechaPedido');
  if (fechaInput) {
    var today = new Date().toISOString().split('T')[0];
    fechaInput.value = today;
  }
});
