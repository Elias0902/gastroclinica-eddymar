function actualizarContador(input, max) {
    const contador = input.parentElement.querySelector('.contador-char span');
    if (contador) {
        contador.textContent = input.value.length;
    }
}

function validar_nombre_medida() {
    const input = document.getElementById("nombreUnidadMedida");
    const error = document.getElementById("errorUnidadMedida");
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de unidad de medida.";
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

function validar_descripcion_medida() {
    const input = document.getElementById("descripcionUnidadMedida");
    const error = document.getElementById("errorDescripcionMedida");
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

function validar_formulario() {
    const nombre = validar_nombre_medida();
    const descripcion = validar_descripcion_medida();
    if (nombre && descripcion) {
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
    const input = document.getElementById("nombreUnidadMedidaEdit");
    const error = document.getElementById("errorUnidadMedidaEdit");
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de unidad de medida.";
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
    const input = document.getElementById("descripcionUnidadMedidaEdit");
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

function validar_formulario_modificado() {
    const nombre = validar_nombre_modificado();
    const descripcion = validar_descripcion_modificado();
    if (nombre && descripcion) {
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
