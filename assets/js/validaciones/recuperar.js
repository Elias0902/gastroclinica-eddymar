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

function email_validacion() {

  var email = document.getElementById('email');
  var error = document.getElementById('errorEmail');
  var icono = document.getElementById('icono-validacionEmail');
  error.textContent = ''; //limpia el mensaje de error

  email.classList.remove('input-error' , 'input-valid');

  const regexEmail= /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  var valor = email.value.trim();

  // valida si el campo email esta vacio
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    email.classList.add('input-error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 7 || valor.length > 60) {
    error.textContent = 'El email debe tener minimo 7 y maximo 60 caracteres.';
    email.classList.add('input-error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexEmail.test(valor)) {
    error.textContent = "El email debe tener un @ y un .com  ej: example@email.com .";
    email.classList.add('input-error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  email.classList.add('input-valid');
  email.classList.add('is-valid');    // clase bootstrap para borde verde
  email.classList.remove('is-invalid');
  return true;
}

function formulario_validaciones_recuperar() {

  const email_valido = email_validacion();

  if (email_valido) {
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