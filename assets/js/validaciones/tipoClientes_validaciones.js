function actualizarContador(input, max){
    var left = max - input.value.length;
    var id = input.id === 'nombreTipoCliente' ? 'contadorNombre' : 'contadorNombreEdit';
    var el = document.getElementById(id);
    if(!el) return;
    el.textContent = left + ' caracteres restantes';
    el.className = 'contador-char' + (left < 10 ? ' danger' : left < 20 ? ' warning' : '');
}

function validar_nombreTipo() {
    var nombre = document.getElementById('nombreTipoCliente');
    // Filtrar: solo letras y espacios (elimina números y otros caracteres al instante)
    nombre.value = nombre.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    var error = document.getElementById('errorTipoCliente');
    var icono = document.getElementById('icono-validacionTipoCliente');
    
    // Si no existe icono, créalo
    if (!icono) {
        icono = document.createElement('span');
        icono.id = 'icono-validacionTipoCliente';
        error.parentNode.appendChild(icono);
    }
    
    error.textContent = '';
    error.style.color = '#dc3545';
    icono.innerHTML = ''; // limpia el icono
    nombre.classList.remove('input-error', 'input-valid');
    icono.classList.remove('error');

    const regex = /^[a-zA-Z\s]+$/;
    var valor = nombre.value.trim();

    // si el nombre esta vacio
    if (valor === '') {
        error.textContent = 'Este campo no puede estar vacío.';
        nombre.classList.add('input-error');
        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida longitud
    if (valor.length < 3 || valor.length > 30) {
        error.textContent = 'El nombre debe tener entre 3 y 30 caracteres.';
        nombre.classList.add('input-error');
        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida formato
    if (!regex.test(valor)) {
        error.textContent = "Solo letras y espacios. Ej: Cliente Mayorista";
        nombre.classList.add('input-error');
        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // ✓ Nombre válido
    error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
    error.style.color = '';
    nombre.classList.add('input-valid');
    icono.classList.remove('error');
    nombre.classList.add('is-valid');
    nombre.classList.remove('is-invalid');
    return true;
}

function validar_diaCreditosTipo() {
    var input = document.getElementById('diaCreditos');
    // Filtrar: solo números
    input.value = input.value.replace(/\D/g, '');
    var error = document.getElementById('errorDiaCreditos');
    var icono = document.getElementById('icono-validacionDiaCreditos');
    
    // Crea icono si no existe
    if (!icono) {
        icono = document.createElement('span');
        icono.id = 'icono-validacionDiaCreditos';
        error.parentNode.appendChild(icono);
    }
    
    error.textContent = '';
    error.style.color = '#dc3545';
    icono.innerHTML = '';
    input.classList.remove('input-error', 'input-valid');
    icono.classList.remove('error');

    var valor = input.value.trim();

    // Vacío
    if (valor === '') {
        error.textContent = 'Debe ingresar los días de crédito.';
        input.classList.add('input-error');
        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    // Solo números
    if (!/^\d+$/.test(valor)) {
        error.textContent = 'Solo números enteros.';
        input.classList.add('input-error');
        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    var dias = parseInt(valor);
    // Rango lógico: 7 a 90 días
    if (dias < 7 || dias > 30) {
        error.textContent = 'Días entre 7 y 30.';
        input.classList.add('input-error');
        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    // ✓ Días válido
    error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Días válido</span>';
    error.style.color = '';
    input.classList.add('input-valid');
    icono.classList.remove('error');
    input.classList.add('is-valid');
    input.classList.remove('is-invalid');
    return true;
}

function validar_formularioTipo() {
    const nombre_valido = validar_nombreTipo();
    const dias_validos = validar_diaCreditosTipo();

    if (nombre_valido && dias_validos) {
        return true; // Envía el form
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
    var nombre = document.getElementById('nombreTipoClienteEdit');
    // Filtrar: solo letras y espacios
    nombre.value = nombre.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    var error = document.getElementById('errorTipoClienteEdit');
    var icono = document.getElementById('icono-validacionTipoClienteEdit');
    
    // Crea icono si no existe
    if (!icono) {
        icono = document.createElement('span');
        icono.id = 'icono-validacionTipoClienteEdit';
        error.parentNode.appendChild(icono);
    }
    
    error.textContent = '';
    error.style.color = '#dc3545';
    icono.innerHTML = ''; // limpia el icono
    nombre.classList.remove('input-error', 'input-valid');
    icono.classList.remove('error');

    const regex = /^[a-zA-Z\s]+$/;
    var valor = nombre.value.trim();

    // si el nombre esta vacio
    if (valor === '') {
        error.textContent = 'Este campo no puede estar vacío.';
        nombre.classList.add('input-error');
        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida longitud
    if (valor.length < 3 || valor.length > 30) {
        error.textContent = 'El nombre debe tener entre 3 y 30 caracteres.';
        nombre.classList.add('input-error');
        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida formato
    if (!regex.test(valor)) {
        error.textContent = "Solo letras y espacios. Ej: Cliente Mayorista";
        nombre.classList.add('input-error');

        icono.classList.add('error');
        nombre.classList.add('is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // ✓ Nombre válido
    error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
    error.style.color = '';
    nombre.classList.add('input-valid');
    icono.classList.remove('error');
    nombre.classList.add('is-valid');
    nombre.classList.remove('is-invalid');
    return true;
}

function validar_diaCreditos_modificado() {
    var input = document.getElementById('diaCreditosEdit');
    // Filtrar: solo números
    input.value = input.value.replace(/\D/g, '');
    var error = document.getElementById('errorDiaCreditosEdit');
    var icono = document.getElementById('icono-validacionDiaCreditosEdit');
    
    // Crea icono si no existe
    if (!icono) {
        icono = document.createElement('span');
        icono.id = 'icono-validacionDiaCreditosEdit';
        error.parentNode.appendChild(icono);
    }
    
    error.textContent = '';
    error.style.color = '#dc3545';
    icono.innerHTML = '';
    input.classList.remove('input-error', 'input-valid');
    icono.classList.remove('error');

    var valor = input.value.trim();

    // Vacío
    if (valor === '') {
        error.textContent = 'Debe ingresar los días de crédito.';
        input.classList.add('input-error');

        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    // Solo números
    if (!/^\d+$/.test(valor)) {
        error.textContent = 'Solo números enteros.';
        input.classList.add('input-error');
        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    var dias = parseInt(valor);
    // Rango: 7 a 90 días
    if (dias < 7 || dias > 30) {
        error.textContent = 'Días entre 7 y 30.';
        input.classList.add('input-error');
        icono.classList.add('error');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    }

    // ✓ Días válido
    error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Días válido</span>';
    error.style.color = '';
    input.classList.add('input-valid');
    icono.classList.remove('error');
    input.classList.add('is-valid');
    input.classList.remove('is-invalid');
    return true;
}

function validar_formulario_modificado() {
    const nombre_valido = validar_nombre_modificado();
    const dias_validos = validar_diaCreditos_modificado();

    if (nombre_valido && dias_validos) {
        return true; // Envía el form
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