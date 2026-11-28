// ── Tema oscuro ──────────────────────────────────────────────────────────────
// El tema lo gestiona por completo theme-manager.js (misma lógica que la landing).
// El botón usa onclick="toggleTheme()" y la clave de localStorage 'natys_theme_mode'.
// No se duplica la lógica aquí para evitar el doble toggle que rompía el botón.

// ── Cambio de pestaña ────────────────────────────────────────────────────────
function showTab(name) {
    document.querySelectorAll('.tab-view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    const idx = { login: 0, register: 1, recover: 2 }[name] ?? 0;
    document.querySelectorAll('.tab-btn')[idx].classList.add('active');
}

// Abrir pestaña según acción en URL
(function () {
    const p = new URLSearchParams(location.search);
    const a = p.get('action');
    if (a === 'register') showTab('register');
    else if (a === 'recuperar') showTab('recover');
})();

// ── Mostrar/ocultar contraseña ───────────────────────────────────────────────
function togglePw(id, btn) {
    const el = document.getElementById(id);
    const isText = el.type === 'text';
    el.type = isText ? 'password' : 'text';
    btn.querySelector('i').className = isText ? 'fa fa-eye' : 'fa fa-eye-slash';
}

// ── Acceso rápido para pruebas ─────────────────────────────────────────────────
function quickLogin(username, password) {
    document.getElementById('usernameLogin').value = username;
    document.getElementById('passwordLogin').value = password;
    const dev = document.getElementById('dev_login');
    if (dev) dev.value = '1';
    completarCaptchaMath();
    document.querySelector('#tab-login form').submit();
}

// Herramienta local de desarrollo. No usar en producción: completa credenciales
// de prueba y solicita al servidor omitir el captcha solo desde localhost.
function quickLoginGastro() {
    quickLogin('@superusuario', 'Sailearmas090205.');
}

// ── Validaciones de login ────────────────────────────────────────────────────
function username_validacion_login() {

  var username = document.getElementById('usernameLogin');
  var error = document.getElementById('errorUsernameLogin');
  var icono = document.getElementById('icono-validacionUsernameLogin');
  //error.textContent = ''; // limpia el mensaje
  //icono.innerHTML = ''; // limpia el icono
  username.classList.remove('input-error' , 'input-valid');
  icono.classList.remove('error');

  const regex = /^[a-zA-Z0-9@_]+$/;
  var valor = username.value.trim();

  // si el usuario esta vacio improme error
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    username.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    username.classList.add('is-invalid');  // clase bootstrap para borde rojo
    username.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones
  error.textContent = '';
  username.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  username.classList.add('is-valid');    // clase bootstrap para borde verde
  username.classList.remove('is-invalid');
  return true;
}

function username_validacion_register() {

  var username = document.getElementById('usernameRegister');
  var error = document.getElementById('errorUsernameRegister');
  var icono = document.getElementById('icono-validacionUsernameRegister');
  //error.textContent = ''; // limpia el mensaje
  //icono.innerHTML = ''; // limpia el icono
  username.classList.remove('input-error' , 'input-valid');
  icono.classList.remove('error');

  const regex = /^[a-zA-Z0-9@_]+$/;
  var valor = username.value.trim();

  // si el usuario esta vacio improme error
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    username.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    username.classList.add('is-invalid');  // clase bootstrap para borde rojo
    username.classList.remove('is-valid');
    return false;
  }

  // valida si el usuario cumple con las longitudes de caracteres
  if (valor.length < 5 || valor.length > 20) {
    error.textContent = 'El usuario debe tener minimo 5 y maximo 20 caracteres.';
    username.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    username.classList.add('is-invalid');  // clase bootstrap para borde rojo
    username.classList.remove('is-valid');
    return false;
  }

  // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regex.test(valor) || !valor.includes('@') || !valor.includes('_')) {
    error.textContent = "El usuario solo debe tener un @ y/o un _  ej:@usuario_123 .";
    username.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    username.classList.add('is-invalid');  // clase bootstrap para borde rojo
    username.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones
  error.textContent = '';
  username.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  username.classList.add('is-valid');    // clase bootstrap para borde verde
  username.classList.remove('is-invalid');
  return true;
}

// Variable global para llevar el control del número correlativo
var ultimoNumeroUsuario = 0;

function generateUsernameFromEmail() {
  var email = document.getElementById('email');
  var username = document.getElementById('usernameRegister');

  if (!email || !username) return;

  var emailValue = email.value.trim();
  
  if (emailValue !== '') {
    var emailParts = emailValue.split('@');
    if (emailParts.length === 2 && emailParts[0].length > 0) {
      // Obtener la parte antes del @
      var rawUsername = emailParts[0];
      
      // Extraer solo la parte alfabética (solo letras) al inicio
      var matchLetras = rawUsername.match(/^[a-zA-Z]+/);
      var baseUsername = matchLetras ? matchLetras[0] : '';
      
      // Si no encuentra letras, intentar tomar todo pero limpiar números al inicio
      if (baseUsername === '') {
        // Limpiar caracteres no válidos y mantener solo letras
        baseUsername = rawUsername
          .toLowerCase()
          .replace(/[^a-z]/g, '') // Solo letras, elimina números y símbolos
          .replace(/^[._]/, '');
      }
      
      // Si después de limpiar queda vacío, usar un valor por defecto
      if (baseUsername === '') {
        baseUsername = 'usuario';
      }
      
      // Convertir a minúsculas
      baseUsername = baseUsername.toLowerCase();
      
      // Incrementar el número correlativo
      ultimoNumeroUsuario++;
      
      // Formatear el número con 2 dígitos (01, 02, 03...)
      var numeroFormateado = String(ultimoNumeroUsuario).padStart(2, '0');
      
      // Agregar @ al inicio y el número correlativo al final
      username.value = '@' + baseUsername + '_' + numeroFormateado;
      
      // Disparar validación si existe
      if (typeof username_validacion_register === 'function') {
        username_validacion_register();
      }
    } else {
      username.value = '';
    }
  } else {
    username.value = '';
  }
}

// Función para reiniciar el contador
function resetearContadorUsuario() {
  ultimoNumeroUsuario = 0;
}

function email_validacion() {

  var email = document.getElementById('email');
  var error = document.getElementById('errorEmail');
  var icono = document.getElementById('icono-validacionEmail');
  error.textContent = ''; //limpia el mensaje de error
  icono.innerHTML = ''; //limpia el icono
  email.classList.remove('input-error' , 'input-valid'),
  icono.classList.remove('error');

  const regexEmail= /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  var valor = email.value.trim();

  // valida si el campo email esta vacio
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    email.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 7 || valor.length > 60) {
    error.textContent = 'El email debe tener minimo 7 y maximo 60 caracteres.';
    email.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexEmail.test(valor)) {
    error.textContent = "El email debe tener un @ y un .com  ej: example@email.com .";
    email.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    email.classList.add('is-invalid');  // clase bootstrap para borde rojo
    email.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  email.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  email.classList.add('is-valid');    // clase bootstrap para borde verde
  email.classList.remove('is-invalid');
  return true;
}

function password_validacion_login() {

  var password = document.getElementById('passwordLogin');
  var error = document.getElementById('errorPasswordLogin');
  var icono = document.getElementById('icono-validacionPasswordLogin');
  error.textContent = ''; //limpia el mensaje de error
  icono.innerHTML = ''; //limpia el icono
  password.classList.remove('input-error' , 'input-valid'),
  icono.classList.remove('error');

  var valor = password.value;

  // valida si el campo email esta vacio
  if (valor === '') {
    error.textContent = 'Este campo no puede estar vacío.';
    password.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  password.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  password.classList.add('is-valid');    // clase bootstrap para borde verde
  password.classList.remove('is-invalid');
  return true;
}

function password_validacion_register() {

  var password = document.getElementById('password');
  var error = document.getElementById('errorPasswordRegister');
  var icono = document.getElementById('icono-validacionPasswordRegister');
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
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 6 || valor.length > 11) {
    error.textContent = 'El password debe tener minimo 6 y maximo 11 caracteres.';
    password.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexPW.test(valor)) {
    error.textContent = "El password debe tener un caracter mayuscula y un .  ej: Example12. .";
    password.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  password.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  password.classList.add('is-valid');    // clase bootstrap para borde verde
  password.classList.remove('is-invalid');
  return true;
}

function password2_validacion_register() {

  var password2 = document.getElementById('password2');
  var error = document.getElementById('errorPassword2Register');
  var icono = document.getElementById('icono-validacionPassword2Register');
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
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

  if (valor.length < 6 || valor.length > 11) {
    error.textContent = 'El password debe tener minimo 6 y maximo 11 caracteres.';
    password2.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

    // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regexPW.test(valor)) {
    error.textContent = "El password debe tener un caracter mayuscula y un .  ej: Example12. .";
    password2.classList.add('input-error');
    icono.innerHTML = '<i class="fa fa-times"></i>'; // ícono X
    icono.classList.add('error');
    password2.classList.add('is-invalid');  // clase bootstrap para borde rojo
    password2.classList.remove('is-valid');
    return false;
  }

    // Si pasa todas las validaciones
  error.textContent = '';
  password2.classList.add('input-valid');
  icono.innerHTML = '<i class="fa fa-check"></i>'; // ícono tilde
  icono.classList.remove('error');
  password2.classList.add('is-valid');    // clase bootstrap para borde verde
  password2.classList.remove('is-invalid');
  return true;
}

function formulario_validaciones_register() {

  const username_valido = username_validacion_register();
  const password_valido = password_validacion_register();
  const password2_valido = password2_validacion_register();
  const email_valido = email_validacion();

  if (username_valido && password_valido && password2_valido && email_valido) {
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

function enviarLogin() {
  const username_valido = username_validacion_login();
  const password_valido = password_validacion_login();

  if (!username_valido || !password_valido) {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Por favor corrige los campos.',
      confirmButtonText: 'Aceptar',
      timer: 6000,
      timerProgressBar: true,
    });
    return;
  }

  document.querySelector('#tab-login form').submit();
}

// ── Login con Google (popup) ─────────────────────────────────────────────────
let _googlePopup = null;

function googleLoginPopup() {
    const w = 500, h = 600;
    const left = (screen.width  - w) / 2;
    const top  = (screen.height - h) / 2;
    _googlePopup = window.open(
        'index.php?url=autenticator&action=google_login&popup=1',
        'google_oauth',
        `width=${w},height=${h},left=${left},top=${top},toolbar=no,menubar=no,scrollbars=yes`
    );

    // Verificar si el popup fue bloqueado
    if (!_googlePopup) {
        alert('El navegador bloqueó la ventana emergente. Permite los popups para este sitio e intenta de nuevo.');
        return;
    }

    // Escuchar mensaje de éxito desde el popup
    window.addEventListener('message', function handler(e) {
        if (e.origin !== window.location.origin) return;
        if (e.data && e.data.type === 'google_auth_success') {
            window.removeEventListener('message', handler);
            Swal.fire({
                icon: 'success',
                title: '¡Bienvenido!',
                text: e.data.nombre ? '¡Hola, ' + e.data.nombre + '! Acceso con Google exitoso.' : '¡Acceso con Google exitoso!',
                confirmButtonText: 'Entrar',
                confirmButtonColor: '#cc1d1d',
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: true,
                allowOutsideClick: false,
            }).then(() => {
                window.location.href = e.data.redirect;
            });
        }
    });
}

// ── Captcha matemático ────────────────────────────────────────────────────────
// Resuelve el captcha leyendo la operación mostrada (usado en modo dev / quick login)
function completarCaptchaMath() {
    const opEl = document.getElementById('math-captcha-op');
    const input = document.getElementById('captcha_respuesta');
    if (!opEl || !input) return;

    const texto = opEl.textContent.replace(/[?=]/g, '').trim();
    const m = texto.match(/(-?\d+)\s*([+\-×])\s*(-?\d+)/);
    if (!m) return;

    const a = parseInt(m[1], 10);
    const b = parseInt(m[3], 10);
    const res = (m[2] === '+' || m[2] === '×') ? a + b : a - b;
    input.value = res;

    const box = document.getElementById('captcha-login-math');
    if (box) box.classList.remove('captcha-error');
}

// Refresca el captcha vía AJAX
function refrescarCaptchaMath() {
    const btn = document.getElementById('math-captcha-refresh');
    if (btn) btn.disabled = true;

    fetch('index.php?url=autenticator&action=captcha_math_refresh', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (!data || data.status !== true) return;
        const opEl = document.getElementById('math-captcha-op');
        const token = document.getElementById('captcha_token');
        if (opEl) opEl.textContent = data.a + ' ' + data.op + ' ' + data.b + ' = ?';
        if (token) token.value = data.token;
        const input = document.getElementById('captcha_respuesta');
        if (input) input.value = '';
        const box = document.getElementById('captcha-login-math');
        if (box) box.classList.remove('captcha-error');
        // En modo dev se re-resuelve automáticamente
        if (typeof applyDevMode === 'function' && localStorage.getItem('dev_mode') === 'true') {
            completarCaptchaMath();
        }
    })
    .catch(() => {})
    .finally(() => {
        if (btn) btn.disabled = false;
    });
}

function initLoginCaptchaMath() {
    const refreshBtn = document.getElementById('math-captcha-refresh');
    if (refreshBtn && !refreshBtn._initialized) {
        refreshBtn._initialized = true;
        refreshBtn.addEventListener('click', refrescarCaptchaMath);
    }

    const input = document.getElementById('captcha_respuesta');
    if (input && !input._initialized) {
        input._initialized = true;
        input.addEventListener('input', function () {
            const box = document.getElementById('captcha-login-math');
            if (box) box.classList.remove('captcha-error');
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLoginCaptchaMath);
} else {
    initLoginCaptchaMath();
}

