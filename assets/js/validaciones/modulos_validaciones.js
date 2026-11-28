// =====================================================================
// Validaciones del formulario de Modulos (registrar y modificar)
// =====================================================================

// Expresion para el nombre: letras, numeros, espacios y acentos
const regexNombreModulo = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]+$/;
// Expresion para la descripcion: letras, numeros, espacios, acentos y puntuacion basica
const regexDescripcionModulo = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s,.\-():;"]*$/;

// Auto-formatea la ruta: minúsculas, sin acentos, sin espacios ni símbolos.
// Solo deja letras, números, guion y guion bajo. Ej: "Dashboard 1" -> "dashboard1"
function formatear_ruta(el) {
    if (!el) return;
    var v = (el.value || '').toLowerCase();
    v = v.normalize('NFD');             // separa los acentos (se eliminan abajo)
    v = v.replace(/\s+/g, '');          // quitar espacios
    v = v.replace(/[^a-z0-9_-]/g, '');  // solo deja a-z 0-9 _ - (quita acentos y símbolos)
    el.value = v;
}

// Valida una ruta: no vacía, no reservada (403/404), no solo números.
function _validar_valor_ruta(valor) {
    valor = (valor || '').trim();
    if (valor === '') return 'Este campo no puede estar vacío.';
    if (/^[0-9]+$/.test(valor)) return 'La ruta no puede ser solo números.';
    if (valor === '403' || valor === '404') return 'Esa ruta está reservada y no se puede usar.';
    return '';
}

function validar_ruta() {
    var ruta = document.getElementById('rutaModulo');
    var error = document.getElementById('errorRuta');
    var msj = _validar_valor_ruta(ruta.value);
    if (error) error.innerHTML = msj;
    if (msj !== '') {
        ruta.classList.add('input-error', 'is-invalid');
        ruta.classList.remove('is-valid');
        return false;
    }
    ruta.classList.add('input-valid', 'is-valid');
    ruta.classList.remove('is-invalid');
    return true;
}

function validar_ruta_modificado() {
    var ruta = document.getElementById('rutaModuloEdit');
    var error = document.getElementById('errorRutaEdit');
    var msj = _validar_valor_ruta(ruta.value);
    if (error) error.innerHTML = msj;
    if (msj !== '') {
        ruta.classList.add('input-error', 'is-invalid');
        ruta.classList.remove('is-valid');
        return false;
    }
    ruta.classList.add('input-valid', 'is-valid');
    ruta.classList.remove('is-invalid');
    return true;
}

// ---------------------- REGISTRAR ----------------------

// funcion para validar el nombre del formulario de registrar
function validar_nombre() {

    var nombre = document.getElementById('nombreModulo');
    var error = document.getElementById('errorModulo');

    error.innerHTML = '';
    nombre.classList.remove('input-error', 'input-valid');

    var valor = nombre.value.trim();

    // si el nombre esta vacio imprime error
    if (valor === '') {
        error.innerHTML = 'Este campo no puede estar vacío.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida la longitud
    if (valor.length < 3 || valor.length > 50) {
        error.innerHTML = 'El nombre del modulo debe tener mínimo 3 y máximo 50 caracteres.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // valida el formato
    if (!regexNombreModulo.test(valor)) {
        error.innerHTML = 'El nombre del modulo no admite caracteres especiales.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    // pasa todas las validaciones
    error.innerHTML = '';
    nombre.classList.add('input-valid', 'is-valid');
    nombre.classList.remove('is-invalid');
    return true;
}

// funcion para validar la descripcion del formulario de registrar
function validar_descripcion() {

    var descripcion = document.getElementById('descripcionModulo');
    var error = document.getElementById('errorDescripcion');

    if (error) error.innerHTML = '';
    descripcion.classList.remove('input-error', 'input-valid');

    var valor = descripcion.value.trim();

    // si esta vacia
    if (valor === '') {
        if (error) error.innerHTML = 'Este campo no puede estar vacío.';
        descripcion.classList.add('input-error', 'is-invalid');
        descripcion.classList.remove('is-valid');
        return false;
    }

    // valida la longitud
    if (valor.length < 5 || valor.length > 255) {
        if (error) error.innerHTML = 'La descripción debe tener mínimo 5 y máximo 255 caracteres.';
        descripcion.classList.add('input-error', 'is-invalid');
        descripcion.classList.remove('is-valid');
        return false;
    }

    // valida el formato
    if (!regexDescripcionModulo.test(valor)) {
        if (error) error.innerHTML = 'La descripción contiene caracteres especiales no permitidos.';
        descripcion.classList.add('input-error', 'is-invalid');
        descripcion.classList.remove('is-valid');
        return false;
    }

    // pasa todas las validaciones
    if (error) error.innerHTML = '';
    descripcion.classList.add('input-valid', 'is-valid');
    descripcion.classList.remove('is-invalid');
    return true;
}

// funcion para validar el formulario de registrar
function validar_formulario() {

    const nombre_valido = validar_nombre();
    const des_valido = validar_descripcion();
    const ruta_valida = validar_ruta();

    if (nombre_valido && des_valido && ruta_valida) {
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

// ---------------------- MODIFICAR ----------------------

// funcion para validar el nombre del formulario de modificar
function validar_nombre_modificado() {

    var nombre = document.getElementById('nombreModuloEdit');
    var error = document.getElementById('errorModuloEdit');

    error.innerHTML = '';
    nombre.classList.remove('input-error', 'input-valid');

    var valor = nombre.value.trim();

    if (valor === '') {
        error.innerHTML = 'Este campo no puede estar vacío.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    if (valor.length < 3 || valor.length > 50) {
        error.innerHTML = 'El nombre del modulo debe tener mínimo 3 y máximo 50 caracteres.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    if (!regexNombreModulo.test(valor)) {
        error.innerHTML = 'El nombre del modulo no admite caracteres especiales.';
        nombre.classList.add('input-error', 'is-invalid');
        nombre.classList.remove('is-valid');
        return false;
    }

    error.innerHTML = '';
    nombre.classList.add('input-valid', 'is-valid');
    nombre.classList.remove('is-invalid');
    return true;
}

// funcion para validar la descripcion del formulario de modificar
function validar_descripcion_modificado() {

    var descripcionEdit = document.getElementById('descripcionModuloEdit');
    var errorEdit = document.getElementById('errorDescripcionEdit');

    if (errorEdit) errorEdit.innerHTML = '';
    descripcionEdit.classList.remove('input-error', 'input-valid');

    var valor = descripcionEdit.value.trim();

    if (valor === '') {
        if (errorEdit) errorEdit.innerHTML = 'Este campo no puede estar vacío.';
        descripcionEdit.classList.add('input-error', 'is-invalid');
        descripcionEdit.classList.remove('is-valid');
        return false;
    }

    if (valor.length < 5 || valor.length > 255) {
        if (errorEdit) errorEdit.innerHTML = 'La descripción debe tener mínimo 5 y máximo 255 caracteres.';
        descripcionEdit.classList.add('input-error', 'is-invalid');
        descripcionEdit.classList.remove('is-valid');
        return false;
    }

    if (!regexDescripcionModulo.test(valor)) {
        if (errorEdit) errorEdit.innerHTML = 'La descripción contiene caracteres especiales no permitidos.';
        descripcionEdit.classList.add('input-error', 'is-invalid');
        descripcionEdit.classList.remove('is-valid');
        return false;
    }

    if (errorEdit) errorEdit.innerHTML = '';
    descripcionEdit.classList.add('input-valid', 'is-valid');
    descripcionEdit.classList.remove('is-invalid');
    return true;
}

// funcion para validar el formulario de modificar
function validar_formulario_modificado() {

    const nombre_valido = validar_nombre_modificado();
    const des_valido = validar_descripcion_modificado();
    const ruta_valida = validar_ruta_modificado();

    if (nombre_valido && des_valido && ruta_valida) {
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
