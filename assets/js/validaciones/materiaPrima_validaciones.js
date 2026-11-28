function actualizarContador(input, max) {
    const contador = input.parentElement.querySelector('.contador-char span');
    if (contador) {
        contador.textContent = input.value.length;
    }
}

function validar_nombre_materia_prima() {
    const input = document.getElementById("nombreMateriaPrima");
    const error = document.getElementById("errorMateriaPrima");
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de materia prima.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "El nombre debe tener entre 3 y 100 caracteres.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_descripcion() {
    const input = document.getElementById("descripcionMateriaPrima");
    const error = document.getElementById("errorDescripcion");
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una descripción.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 5 || valor.length > 255) {
        error.innerHTML = "La descripción debe tener entre 5 y 255 caracteres.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_stock_materia_prima() {
    const input = document.getElementById("stockMateriaPrima");
    const error = document.getElementById("errorStockMateriaPrima");
    input.value = input.value.replace(/[^0-9.]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el stock.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseFloat(valor);
    if (isNaN(num) || num < 0) {
        error.innerHTML = "El stock debe ser un número no negativo.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_unidad_medida() {
    const select = document.getElementById("unidadMedidaSelect");
    const error = document.getElementById("errorMedida");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar una unidad de medida.";
        error.style.color = '#dc3545';
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_proveedor() {
    const select = document.getElementById("proveedorMateriaPrima");
    const error = document.getElementById("errorProveedor");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar un proveedor.";
        error.style.color = '#dc3545';
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_formulario_materia_prima() {
    const nombre = validar_nombre();
    const descripcion = validar_descripcion();
    const stock = validar_stock_materia_prima();
    const unidad = validar_unidad_medida();
    const proveedor = validar_proveedor();
    if (nombre && descripcion && stock && unidad && proveedor) {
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

function validar_nombre_modificado() {
    const input = document.getElementById("nombreMateriaPrimaEdit");
    const error = document.getElementById("errorMateriaPrimaEdit");
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de materia prima.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "El nombre debe tener entre 3 y 100 caracteres.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_descripcion_modificado() {
    const input = document.getElementById("descripcionMateriaPrimaEdit");
    const error = document.getElementById("errorDescripcionEdit");
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una descripción.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 5 || valor.length > 255) {
        error.innerHTML = "La descripción debe tener entre 5 y 255 caracteres.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_stock_modificado() {
    const input = document.getElementById("stockMateriaPrimaEdit");
    const error = document.getElementById("errorStockEdit");
    input.value = input.value.replace(/[^0-9.]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el stock.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }
    const num = parseFloat(valor);
    if (isNaN(num) || num < 0) {
        error.innerHTML = "El stock debe ser un número no negativo.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_unidad_medida_modificado() {
    const select = document.getElementById("unidadMedidaEdit");
    const error = document.getElementById("errorMedidaEdit");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar una unidad de medida.";
        error.style.color = '#dc3545';
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_proveedor_modificado() {
    const select = document.getElementById("proveedorMateriaPrimaEdit");
    const error = document.getElementById("errorProveedorEdit");
    const valor = select.value;
    if (valor === "") {
        error.innerHTML = "Debe seleccionar un proveedor.";
        error.style.color = '#dc3545';
        select.classList.remove('input-valid');
        select.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add('input-valid');
        select.style.background = '#e7f7f0';
        return true;
    }
}

function validar_formulario_modificado() {
    const nombre = validar_nombre_modificado();
    const descripcion = validar_descripcion_modificado();
    const stock = validar_stock_modificado();
    const unidad = validar_unidad_medida_modificado();
    const proveedor = validar_proveedor_modificado();
    if (nombre && descripcion && stock && unidad && proveedor) {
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
