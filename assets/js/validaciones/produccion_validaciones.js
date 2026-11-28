function actualizarContador(input, max) {
    const parent = input.parentElement;
    const small = parent.querySelector('.contador-char');
    if (small) {
        small.innerHTML = '<span>' + input.value.length + '</span>/' + max;
    }
}

function validar_motivo() {
    const input = document.getElementById("motivoProduccion");
    const error = document.getElementById("errorMotivo");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]/g, '');
    const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]*$/;
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el motivo de producción."; 
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    if (!regex.test(valor)) {
        error.innerHTML = "El motivo contiene caracteres no permitidos.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }  
    else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_producto() {
    const select = document.getElementById("productoProduccion");
    const error = document.getElementById("errorProducto");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar un producto.";
        error.style.color = '#dc3545';
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_cantidad_producto() {
    const input = document.getElementById("cantidadProducto");
    const error = document.getElementById("errorCantidadProducto");
    input.value = input.value.replace(/[^0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la cantidad de producto.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseInt(valor);
    if (isNaN(num) || num <= 0) {
        error.innerHTML = "La cantidad debe ser un número mayor que cero.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_materia() {
    const select = document.getElementById("materiaPrimaProduccion");
    const error = document.getElementById("errorMateria");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar una materia prima.";
        error.style.color = '#dc3545';
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_cantidad() {
    const input = document.getElementById("cantidadProduccion");
    const error = document.getElementById("errorCantidad");
    input.value = input.value.replace(/[^0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la cantidad producida.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseInt(valor);
    if (isNaN(num) || num <= 0) {
        error.innerHTML = "La cantidad debe ser un número mayor que cero.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_observacion() {
    const input = document.getElementById("observacionProduccion");
    const error = document.getElementById("errorObservacion");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]/g, '');
    const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]*$/;
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una observación.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    if (!regex.test(valor)) {
        error.innerHTML = "La observación contiene caracteres no permitidos.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha_produccion() {
    const input = document.getElementById("fechaProduccion");
    const error = document.getElementById("errorFechaProduccion");
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de producción.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_formulario_produccion() {
    const motivo = validar_motivo();
    const producto = validar_producto();
    const cantidad_producto = validar_cantidad_producto();
    const observacion = validar_observacion();
    const fecha = validar_fecha_produccion();
    if (producto && cantidad_producto && observacion && fecha && motivo) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Formulario con errores, corrija los campos marcados.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true,
        });
        return false;
    }
}

function validar_motivo_modificado() {
    const input = document.getElementById("motivoProduccionEdit");
    const error = document.getElementById("errorMotivoEdit");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]/g, '');
    const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]*$/;
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el motivo de producción."; 
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    if (!regex.test(valor)) {
        error.innerHTML = "El motivo contiene caracteres no permitidos.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }  
    else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_producto_modificado() {
    const select = document.getElementById("productoProduccionEdit");
    const error = document.getElementById("errorProductoEdit");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar un producto.";
        error.style.color = '#dc3545';
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_cantidad_producto_modificado() {
    const input = document.getElementById("cantidadProductoEdit");
    const error = document.getElementById("errorCantidadProductoEdit");
    input.value = input.value.replace(/[^0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la cantidad de producto.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseInt(valor);
    if (isNaN(num) || num <= 0) {
        error.innerHTML = "La cantidad debe ser un número mayor que cero.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_materia_prima_modificada() {
    const select = document.getElementById("materiaPrimaEdit");
    const error = document.getElementById("errorMateriaPrimaEdit");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar una materia prima.";
        error.style.color = '#dc3545';
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        select.classList.remove('input-valid');
        select.style.background = '';
        return true;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_cantidad_modificada() {
    const input = document.getElementById("cantidadProduccionEdit");
    const error = document.getElementById("errorCantidadEdit");
    input.value = input.value.replace(/[^0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la cantidad producida.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseInt(valor);
    if (isNaN(num) || num <= 0) {
        error.innerHTML = "La cantidad debe ser un número mayor que cero.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_observacion_modificada() {
    const input = document.getElementById("observacionProduccionEdit");
    const error = document.getElementById("errorObservacionEdit");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]/g, '');
    const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.,:;\-\(\)]*$/;
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una observación.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    if (!regex.test(valor)) {
        error.innerHTML = "La observación contiene caracteres no permitidos.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha_modificada() {
    const input = document.getElementById("fechaProduccionEdit");
    const error = document.getElementById("errorFechaEdit");
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de producción.";
        error.style.color = '#dc3545';
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_formulario_modificado() {
    const motivo = validar_motivo_modificado();
    const producto = validar_producto_modificado();
    const cantidad_producto = validar_cantidad_producto_modificado();
    const materia = validar_materia_prima_modificada();
    const observacion = validar_observacion_modificada();
    const fecha = validar_fecha_modificada();
    if (producto && cantidad_producto && observacion && fecha && motivo && materia) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Formulario con errores, corrija los campos marcados.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true,
        });
        return false;
    }
}
