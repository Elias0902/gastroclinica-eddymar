function actualizarContador(input, max) {
    const contador = input.parentElement.querySelector('.contador-char span');
    if (contador) {
        contador.textContent = input.value.length;
    }
}

function validar_placa() {
    const input = document.getElementById("placaCamion");
    const error = document.getElementById("errorCamionPlaca");
    input.value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una placa.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 4 || valor.length > 10) {
        error.innerHTML = "La placa debe tener entre 4 y 10 caracteres alfanuméricos.";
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

function validar_modelo_marca() {
    const input = document.getElementById("modeloMarcaCamion");
    const error = document.getElementById("errorCamionModelo");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\-]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el modelo / marca.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 2 || valor.length > 50) {
        error.innerHTML = "El modelo / marca debe tener entre 2 y 50 caracteres.";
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

function validar_capacidad_peso() {
    const input = document.getElementById("capacidadPesoCamion");
    const error = document.getElementById("errorCamionPeso");
    const valor = input.value.trim();
    if (valor === "" || isNaN(valor) || parseFloat(valor) <= 0) {
        error.innerHTML = "Debe ingresar una capacidad de peso mayor a 0.";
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

function validar_capacidad_cajas() {
    const input = document.getElementById("capacidadCajasCamion");
    const error = document.getElementById("errorCamionCajas");
    const valor = input.value.trim();
    if (valor === "" || isNaN(valor) || parseInt(valor) <= 0) {
        error.innerHTML = "Debe ingresar una capacidad de cajas mayor a 0.";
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

function validar_estado() {
    const input = document.getElementById("estadoCamion");
    const error = document.getElementById("errorCamionEstado");
    if (input.value === "") {
        error.innerHTML = "Debe seleccionar un estado.";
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
    const placa = validar_placa();
    const modelo = validar_modelo_marca();
    const peso = validar_capacidad_peso();
    const cajas = validar_capacidad_cajas();
    const estado = validar_estado();
    if (placa && modelo && peso && cajas && estado) {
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

function validar_placa_modificado() {
    const input = document.getElementById("placaCamionEdit");
    const error = document.getElementById("errorCamionPlacaEdit");
    input.value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar una placa.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 4 || valor.length > 10) {
        error.innerHTML = "La placa debe tener entre 4 y 10 caracteres alfanuméricos.";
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

function validar_modelo_marca_modificado() {
    const input = document.getElementById("modeloMarcaCamionEdit");
    const error = document.getElementById("errorCamionModeloEdit");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\-]/g, '');
    const valor = input.value.trim();
    if (valor === "") {
        error.innerHTML = "Debe ingresar el modelo / marca.";
        error.style.color = '#dc3545';
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 2 || valor.length > 50) {
        error.innerHTML = "El modelo / marca debe tener entre 2 y 50 caracteres.";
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

function validar_capacidad_peso_modificado() {
    const input = document.getElementById("capacidadPesoCamionEdit");
    const error = document.getElementById("errorCamionPesoEdit");
    const valor = input.value.trim();
    if (valor === "" || isNaN(valor) || parseFloat(valor) <= 0) {
        error.innerHTML = "Debe ingresar una capacidad de peso mayor a 0.";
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

function validar_capacidad_cajas_modificado() {
    const input = document.getElementById("capacidadCajasCamionEdit");
    const error = document.getElementById("errorCamionCajasEdit");
    const valor = input.value.trim();
    if (valor === "" || isNaN(valor) || parseInt(valor) <= 0) {
        error.innerHTML = "Debe ingresar una capacidad de cajas mayor a 0.";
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

function validar_estado_modificado() {
    const input = document.getElementById("estadoCamionEdit");
    const error = document.getElementById("errorCamionEstadoEdit");
    if (input.value === "") {
        error.innerHTML = "Debe seleccionar un estado.";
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
    const placa = validar_placa_modificado();
    const modelo = validar_modelo_marca_modificado();
    const peso = validar_capacidad_peso_modificado();
    const cajas = validar_capacidad_cajas_modificado();
    const estado = validar_estado_modificado();
    if (placa && modelo && peso && cajas && estado) {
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