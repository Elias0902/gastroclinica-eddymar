// funcion para validar el nombre del permiso del formulario de registrar
function validar_nombre_permiso() {

  var nombre = document.getElementById('nombrePermiso');
  var error = document.getElementById('errorPermiso');

  if (error) error.innerHTML = ''; // limpia el mensaje
  nombre.classList.remove('input-error', 'input-valid');

  const regex = /^[a-zA-Z\s]+$/;
  var valor = nombre.value.trim();

  // si el nombre esta vacio imprime error
  if (valor === '') {
    if (error) error.innerHTML = 'Este campo no puede estar vacío.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el nombre cumple con las longitudes de caracteres
  if (valor.length < 3 || valor.length > 30) {
    if (error) error.innerHTML = 'El nombre del permiso debe tener mínimo 3 y máximo 30 caracteres.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el formato es valido y los caracteres especiales admitidos
  if (!regex.test(valor)) {
    if (error) error.innerHTML = 'El nombre del permiso no debe tener caracteres especiales ni números.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // si pasa todas las validaciones
  if (error) error.innerHTML = '';
  nombre.classList.add('input-valid');
  nombre.classList.add('is-valid');    // clase bootstrap para borde verde
  nombre.classList.remove('is-invalid');
  return true;
}

// funcion para validar el nombre del permiso del formulario de modificar
function validar_nombre_permiso_edit() {

  var nombre = document.getElementById('nombrePermisoEdit');
  var error = document.getElementById('errorPermisoEdit');

  if (error) error.innerHTML = ''; // limpia el mensaje
  nombre.classList.remove('input-error', 'input-valid');

  const regex = /^[a-zA-Z\s]+$/;
  var valor = nombre.value.trim();

  // si el nombre esta vacio imprime error
  if (valor === '') {
    if (error) error.innerHTML = 'Este campo no puede estar vacío.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el nombre cumple con las longitudes de caracteres
  if (valor.length < 3 || valor.length > 30) {
    if (error) error.innerHTML = 'El nombre del permiso debe tener mínimo 3 y máximo 30 caracteres.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el formato es valido y los caracteres especiales admitidos
  if (!regex.test(valor)) {
    if (error) error.innerHTML = 'El nombre del permiso no debe tener caracteres especiales ni números.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // si pasa todas las validaciones
  if (error) error.innerHTML = '';
  nombre.classList.add('input-valid');
  nombre.classList.add('is-valid');    // clase bootstrap para borde verde
  nombre.classList.remove('is-invalid');
  return true;
}

// funcion para validar el tipo de permiso del formulario de registrar
function validar_tipo_permiso() {

  var tipo = document.getElementById('tipoPermiso');
  var error = document.getElementById('errorTipoPermiso');

  if (!tipo) return true;

  if (error) error.innerHTML = ''; // limpia el mensaje
  tipo.classList.remove('input-error', 'input-valid');

  if (tipo.value !== 'CRUD' && tipo.value !== 'Especial') {
    if (error) error.innerHTML = 'Seleccione un tipo de permiso válido.';
    tipo.classList.add('input-error');
    tipo.classList.add('is-invalid');  // clase bootstrap para borde rojo
    tipo.classList.remove('is-valid');
    return false;
  }

  if (error) error.innerHTML = '';
  tipo.classList.add('input-valid');
  tipo.classList.add('is-valid');    // clase bootstrap para borde verde
  tipo.classList.remove('is-invalid');
  return true;
}

// funcion para validar el tipo de permiso del formulario de modificar
function validar_tipo_permiso_edit() {

  var tipo = document.getElementById('tipoPermisoEdit');
  var error = document.getElementById('errorTipoPermisoEdit');

  if (!tipo) return true;

  if (error) error.innerHTML = ''; // limpia el mensaje
  tipo.classList.remove('input-error', 'input-valid');

  if (tipo.value !== 'CRUD' && tipo.value !== 'Especial') {
    if (error) error.innerHTML = 'Seleccione un tipo de permiso válido.';
    tipo.classList.add('input-error');
    tipo.classList.add('is-invalid');  // clase bootstrap para borde rojo
    tipo.classList.remove('is-valid');
    return false;
  }

  if (error) error.innerHTML = '';
  tipo.classList.add('input-valid');
  tipo.classList.add('is-valid');    // clase bootstrap para borde verde
  tipo.classList.remove('is-invalid');
  return true;
}