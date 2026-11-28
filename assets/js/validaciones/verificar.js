// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function () {
    const themeToggle = document.getElementById('themeToggle');
    if (window.themeManager) window.themeManager.sync();
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            if (window.themeManager) window.themeManager.toggle();
        });
    }
});

// Tu función de errores se mantiene igual fuera del listener
function showErr(id, msg) {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = msg; 
        el.style.display = msg ? 'block' : 'none';
    }
}

function togglePw(id, btn) {
    const el = document.getElementById(id);
    const isText = el.type === 'text';
    el.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'fa fa-eye' : 'fa fa-eye-slash';
}

function codigo_valido() {

  var codigo = document.getElementById('codigo'); // El input del código
  var error = document.getElementById('errorCodigo'); // El span/div para el mensaje de error
  var icono = document.getElementById('icono-validacionCodigo'); // El contenedor del ícono

  error.textContent = ''; 
  icono.innerHTML = ''; 
  codigo.classList.remove('input-error', 'input-valid');
  icono.classList.remove('error');
  
  var valor = codigo.value.trim();

  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    codigo.classList.add('input-error');
    codigo.classList.add('is-invalid');  // Borde rojo de Bootstrap
    codigo.classList.remove('is-valid');
    return false;
  }

  if (valor.length > 8) {
    error.textContent = 'El código no puede tener más de 8 caracteres.';
    codigo.classList.add('input-error');
    codigo.classList.add('is-invalid');  // Borde rojo de Bootstrap
    codigo.classList.remove('is-valid');
    return false;
  }

  error.textContent = '';
  codigo.classList.add('input-valid');
  codigo.classList.add('is-valid');    // Borde verde de Bootstrap
  codigo.classList.remove('is-invalid');
  return true;
}

function password_validacion() {

  var password = document.getElementById('password');
  var error = document.getElementById('errorPassword');
  var icono = document.getElementById('icono-validacionPassword');
  error.textContent = ''; //limpia el mensaje de error
  icono.innerHTML = ''; //limpia el icono
  password.classList.remove('input-error' , 'input-valid'),
  icono.classList.remove('error');

  const regexPW= /^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/;
  var valor = password.value.trim();

  // valida si el campo email esta vacio
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    password.classList.add('input-error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 6 || valor.length > 11) {
    error.textContent = 'El password debe tener minimo 6 y maximo 11 caracteres.';
    password.classList.add('input-error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexPW.test(valor)) {
    error.textContent = "El password debe tener un caracter mayuscula y un .  ej: Example12. .";
    password.classList.add('input-error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  password.classList.add('input-valid');
  password.classList.add('is-valid');    // clase bootstrap para borde verde
  password.classList.remove('is-invalid');
  return true;
}

function password_validacion2() {

  var password2 = document.getElementById('password2');
  var error = document.getElementById('errorPassword2');
  var icono = document.getElementById('icono-validacionPassword2');
  error.textContent = ''; //limpia el mensaje de error
  icono.innerHTML = ''; //limpia el icono
  password2.classList.remove('input-error' , 'input-valid'),
  icono.classList.remove('error');

  const regexPW= /^(?=.*[A-Z])(?=.*\.)[a-zA-Z0-9.]{6,}$/;
  var valor = password2.value.trim();

  // valida si el campo email esta vacio
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    password2.classList.add('input-error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 6 || valor.length > 11) {
    error.textContent = 'El password debe tener minimo 6 y maximo 11 caracteres.';
    password2.classList.add('input-error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexPW.test(valor)) {
    error.textContent = "El password debe tener un caracter mayuscula y un .  ej: Example12. .";
    password2.classList.add('input-error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  password2.classList.add('input-valid');
  password2.classList.add('is-valid');    // clase bootstrap para borde verde
  password2.classList.remove('is-invalid');
  return true;
}

function validaciones_formulario_veridicar() {

  const codigo_valido = codigo_validacion();
  const password_valido = password_validacion();
  const password_valido2 = password_validacion2();

  if (codigo_valido && password_valido && password_valido2) {
    return true;
  }else{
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