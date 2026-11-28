function actualizarContador(input, max){
    var left = max - input.value.length;
    var id = input.id === 'nombreCategoria' ? 'contadorNombre' : input.id === 'nombreCategoriaEdit' ? 'contadorNombreEdit' : null;
    if(!id) return;
    var el = document.getElementById(id);
    if(!el) return;
    el.textContent = left + ' caracteres restantes';
    el.className = 'contador-char' + (left < 10 ? ' danger' : left < 20 ? ' warning' : '');
}

function validar_nombre_categoria() {
    var input = document.getElementById('nombreCategoria');
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    var error = document.getElementById('errorCategoria');
    error.style.color = '#dc3545';
    var valor = input.value.trim();

    if (valor === '' || valor.length < 5 || valor.length > 20) {
        error.innerHTML = 'El nombre debe tener entre 5 y 20 caracteres, solo letras.';
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
        return true;
    }
}

function validar_formulario_categoria() {
    if (validar_nombre_categoria()) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor corrige los campos.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true,
        });
        return false;
    }
}

function validar_nombre_categoria_modificado() {
    var input = document.getElementById('nombreCategoriaEdit');
    input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
    var error = document.getElementById('errorCategoriaEdit');
    error.style.color = '#dc3545';
    var valor = input.value.trim();

    if (valor === '' || valor.length < 5 || valor.length > 20) {
        error.innerHTML = 'El nombre debe tener entre 5 y 20 caracteres, solo letras.';
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
        input.classList.add('is-valid');
        input.classList.remove('is-invalid');
        return true;
    }
}

function validar_formulario_categoria_modificado() {
    if (validar_nombre_categoria_modificado()) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor corrige los campos.',
            confirmButtonText: 'Aceptar',
            timer: 6000,
            timerProgressBar: true,
        });
        return false;
    }
}
