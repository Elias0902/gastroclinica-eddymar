
// funcion para validar nombre del formulario
function validar_nombre() {

  var nombre = document.getElementById('nombreRol');
  var error = document.getElementById('errorRol');

  error.innerHTML = ''; // limpia el mensaje
  //icono.innerHTML = ''; // limpia el icono
  nombre.classList.remove('input-error' , 'input-valid');


  const regex = /^[a-zA-Z\s]+$/;
  var valor = nombre.value.trim();

  // si el nombre esta vacio improme error
  if (valor === '') {
    error.innerHTML = 'Este campo no puede estar vacío.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el nombre cumple con las longitudes de caracteres
  if (valor.length < 5 || valor.length > 20) {
    error.innerHTML = 'El nombre del rol debe tener minimo 5 y maximo 20 caracteres.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regex.test(valor)) {
    error.innerHTML = "El nombre del rol no debe tener catacteres especiales y tampoco numeros  ej:Bebida .";
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones
  error.innerHTML = '';
  nombre.classList.add('input-valid');
  nombre.classList.add('is-valid');    // clase bootstrap para borde verde
  nombre.classList.remove('is-invalid');
  return true;
}

function validar_descripciono() {
  // Capturamos el textarea de descripción y su contenedor de error
  // (Asegúrate de tener un <small id="errorDescripcion"></small> o similar en tu HTML)
  var descripcion = document.getElementById('descripcionRol');
  var error = document.getElementById('errorDescripcion'); // Ajustado para el error de descripción

  if (error) error.innerHTML = ''; // Limpia el mensaje si el elemento existe
  descripcion.classList.remove('input-error', 'input-valid');

  // Expresión regular adaptada para descripciones: 
  // Permite letras, números, espacios, acentos, eñes y signos de puntuación básicos (, . - ( ) : ;)
  const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s,.\-():;"]*$/;
  var valor = descripcion.value.trim();

  // 1. Si la descripción está vacía imprime error
  if (valor === '') {
    if (error) error.innerHTML = 'Este campo no puede estar vacío.';
    descripcion.classList.add('input-error', 'is-invalid'); // Clases de error y Bootstrap
    descripcion.classList.remove('is-valid');
    return false;
  }

  // 2. Valida si la descripción cumple con las longitudes de caracteres
  // Subí el máximo a 150 ya que una descripción suele ser más larga que un nombre
  if (valor.length < 10 || valor.length > 150) {
    if (error) error.innerHTML = 'La descripción del rol debe tener mínimo 10 y máximo 150 caracteres.';
    descripcion.classList.add('input-error', 'is-invalid');
    descripcion.classList.remove('is-valid');
    return false;
  }

  // 3. Valida si el formato es válido y los caracteres especiales admitidos
  if (!regex.test(valor)) {
    if (error) error.innerHTML = 'La descripción contiene caracteres especiales no permitidos (ej. < > / = *).';
    descripcion.classList.add('input-error', 'is-invalid');
    descripcion.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones
  if (error) error.innerHTML = '';
  descripcion.classList.add('input-valid', 'is-valid'); // Clases de éxito y Bootstrap verde
  descripcion.classList.remove('is-invalid');
  return true;
}

// funcion de para validar formulario
function validar_formulario() {

  // almacena el valor
  const nombre_valido = validar_nombre();
  const des_valido = validar_descripciono();

  // valida el resulto y retorna true o false
  if (nombre_valido && des_valido) {

    //retorna true para enviar el form al servidor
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

// funciones para validar el nombre del formulario de modificar
function validar_nombre_modificado() {

  var nombre = document.getElementById('nombreRolEdit');
  var error = document.getElementById('errorRolEdit');

  error.innerHTML = ''; // limpia el mensaje
  nombre.classList.remove('input-error' , 'input-valid');

  const regex = /^[a-zA-Z\s]+$/;
  var valor = nombre.value.trim();

  // si el nombre esta vacio improme error
  if (valor === '') {
    error.innerHTML = 'Este campo no puede estar vacío.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el nombre cumple con las longitudes de caracteres
  if (valor.length < 5 || valor.length > 20) {
    error.innerHTML = 'El nombre del rol debe tener minimo 5 y maximo 20 caracteres.';
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // valida si el formato y es valido y los caracteres especiales admitidos
  if (!regex.test(valor)) {
    error.innerHTML = "El nombre del rol no debe tener catacteres especiales y tampoco numeros  ej:Bebida .";
    nombre.classList.add('input-error');
    nombre.classList.add('is-invalid');  // clase bootstrap para borde rojo
    nombre.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones
  error.innerHTML = '';
  nombre.classList.add('input-valid');
  nombre.classList.add('is-valid');    // clase bootstrap para borde verde
  nombre.classList.remove('is-invalid');
  return true;
}

function validar_descripcion_modificado() {
  // Capturamos el textarea de edición y su respectivo contenedor de error para el modal
  var descripcionEdit = document.getElementById('descripcionRolEdit');
  var errorEdit = document.getElementById('errorDescripcionEdit'); // Asegúrate de crear este ID en tu HTML del modal

  if (errorEdit) errorEdit.innerHTML = ''; // Limpia el mensaje si el elemento existe
  descripcionEdit.classList.remove('input-error', 'input-valid');

  // Expresión regular: Permite letras, números, espacios, acentos, eñes y puntuación básica
  const regex = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s,.\-():;"]*$/;
  var valor = descripcionEdit.value.trim();

  // 1. Si el campo está vacío
  if (valor === '') {
    if (errorEdit) errorEdit.innerHTML = 'Este campo no puede estar vacío.';
    descripcionEdit.classList.add('input-error', 'is-invalid');
    descripcionEdit.classList.remove('is-valid');
    return false;
  }

  // 2. Validación de longitud (mínimo 10, máximo 150 caracteres)
  if (valor.length < 10 || valor.length > 150) {
    if (errorEdit) errorEdit.innerHTML = 'La descripción del rol debe tener mínimo 10 y máximo 150 caracteres.';
    descripcionEdit.classList.add('input-error', 'is-invalid');
    descripcionEdit.classList.remove('is-valid');
    return false;
  }

  // 3. Validación de caracteres no permitidos
  if (!regex.test(valor)) {
    if (errorEdit) errorEdit.innerHTML = 'La descripción contiene caracteres especiales no permitidos (ej. < > / = *).';
    descripcionEdit.classList.add('input-error', 'is-invalid');
    descripcionEdit.classList.remove('is-valid');
    return false;
  }

  // Si pasa todas las validaciones con éxito
  if (errorEdit) errorEdit.innerHTML = '';
  descripcionEdit.classList.add('input-valid', 'is-valid');
  descripcionEdit.classList.remove('is-invalid');
  return true;
}

// funcion paravalidad formulario de modificacion
function validar_formulario_modificado() {

  // almacena el valor
  const nombre_valido = validar_nombre_modificado();
  const des_valido = validar_descripcion_modificado();

  // valida el resulto y retorna true o false
  if (nombre_valido && des_valido) {

    // retorna true en caso de exito
    return true;
    
  }else{

    // maneja los errores
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Por favor corrige los campos.',
      confirmButtonText: 'Aceptar',
      timer: 6000,
      timerProgressBar: true,
    });

    //retorna false en caso de error
    return false;
  }
}



// funcion para validar si quiere eliminar el registro
function EliminarRol(event, id){

  // evitar navegación inmediata
  event.preventDefault(); 

  // se establece URL del enlace
  const url = "index.php?url=roles&action=eliminar&ID=" + id; 

  // confirmacion de la accion
  Swal.fire({
  title: '¿Estás seguro?',
  text: "¡Deseas eliminar el rol. No podrás revertir esto!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonText: 'Sí, eliminar',
  cancelButtonText: 'Cancelar'
}).then((result) => {
  if (result.isConfirmed) {

    // Si confirma, redirige a la URL
      enviarPost(url);
  } 
  else {

    // Aquíse manejar la cancelación si lo deseas
    Swal.fire({
      title: 'Cancelado',
      text: 'Se cancelo la accion.',
      icon: 'info',
      timer: 1800,
      timerProgressBar: true,
    });
  }
});

}