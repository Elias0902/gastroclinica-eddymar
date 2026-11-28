function actualizarContador(input, max){
    var el = input.nextElementSibling;
    while (el && !el.classList.contains('contador-char')) {
        el = el.nextElementSibling;
    }
    if (!el) return;
    var left = max - input.value.length;
    var span = el.querySelector('span');
    if (span) span.textContent = left;
    el.style.color = left < 10 ? '#dc3545' : left < 20 ? '#ff8c00' : '#888';
}

function validar_nombre() {
    const input = document.getElementById("nombreProducto");
    const error = document.getElementById("errorNombreProducto");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de producto.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "El nombre debe tener entre 3 y 100 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_categoria() {
    const select = document.getElementById("nombreCategoriaSelect");
    const error = document.getElementById("errorCategoriaSelect");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Debe seleccionar una categoría.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_precio() {
    const input = document.getElementById("precioProducto");
    const error = document.getElementById("errorPrecio");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^0-9.,]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar un precio.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const num = parseFloat(valor.replace(",", "."));

    if (isNaN(num) || num <= 0) {
        error.innerHTML = "El precio debe ser un número mayor que cero.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_stock() {
    const input = document.getElementById("stockProducto");
    const error = document.getElementById("errorStock");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^0-9.,]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar el stock.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const num = parseInt(valor, 10);

    if (isNaN(num) || num < 0) {
        error.innerHTML = "El stock debe ser un número entero no negativo.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha() {
    const input = document.getElementById("fechaRegistroProducto");
    const error = document.getElementById("errorFechaRegistro");
    error.style.color = '#dc3545';
    const valor = input.value;

    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de registro.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const fecha = new Date(valor);
    const ahora = new Date();

    if (isNaN(fecha.getTime()) || fecha > ahora) {
        error.innerHTML = "La fecha de registro no puede ser futura.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha_vencimiento() {
    const input = document.getElementById("fechaVencimientoProducto");
    const fechaRegistro = document.getElementById("fechaRegistroProducto");
    const error = document.getElementById("errorFechaVencimiento");
    error.style.color = '#dc3545';
    const valor = input.value;

    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de vencimiento.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const fechaV = new Date(valor);
    const fechaR = fechaRegistro.value ? new Date(fechaRegistro.value) : null;

    if (isNaN(fechaV.getTime())) {
        error.innerHTML = "Fecha de vencimiento no válida.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    if (fechaR && fechaV < fechaR) {
        error.innerHTML = "La fecha de vencimiento no puede ser anterior a la fecha de registro.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function comprimirImagenProducto(archivo, cb) {
    var lector = new FileReader();
    lector.onload = function(e) {
        var img = new Image();
        img.onload = function() {
            var maxDim = 1920, ancho = img.width, alto = img.height;
            if (ancho > maxDim || alto > maxDim) {
                var ratio = Math.min(maxDim / ancho, maxDim / alto);
                ancho = Math.round(ancho * ratio);
                alto = Math.round(alto * ratio);
            }
            var canvas = document.createElement('canvas');
            canvas.width = ancho;
            canvas.height = alto;
            canvas.getContext('2d').drawImage(img, 0, 0, ancho, alto);
            var calidad = 0.9;
            var mime = archivo.type === 'image/png' ? 'image/jpeg' : archivo.type;
            (function intentar() {
                canvas.toBlob(function(blob) {
                    if (blob && blob.size <= 5 * 1024 * 1024) { cb(blob); }
                    else if (calidad > 0.1) { calidad -= 0.1; intentar(); }
                    else { cb(blob); }
                }, mime, calidad);
            })();
        };
        img.src = e.target.result;
    };
    lector.readAsDataURL(archivo);
}

var inputProducto = document.getElementById('imagenProducto');
var indicadorProducto = document.getElementById('indicadorCompresion');
if (!indicadorProducto && inputProducto) {
    indicadorProducto = document.createElement('span');
    indicadorProducto.id = 'indicadorCompresion';
    indicadorProducto.style.cssText = 'display:none;margin-top:8px;font-size:13px;font-weight:600;';
    inputProducto.parentNode.appendChild(indicadorProducto);
}
if (inputProducto) {
inputProducto.addEventListener('change', function() {
    var archivo = this.files[0];
    if (!archivo) return;
    var tipos = ["image/jpeg", "image/jpg", "image/png", "image/gif"];
    if (!tipos.includes(archivo.type)) return;
    if (archivo.size <= 5 * 1024 * 1024) return;

    if (indicadorProducto) {
        indicadorProducto.style.display = 'block';
        indicadorProducto.innerHTML = '<i class="fas fa-cog fa-spin" style="color:#dc3545;"></i> Comprimiendo imagen...';
        indicadorProducto.style.color = '#dc3545';
    }

    comprimirImagenProducto(archivo, function(blob) {
        var nuevoFile = new File([blob], archivo.name, { type: blob.type });
        var dt = new DataTransfer();
        dt.items.add(nuevoFile);
        document.getElementById('imagenProducto').files = dt.files;
        if (indicadorProducto) {
            indicadorProducto.innerHTML = '<i class="fas fa-check-circle" style="color:#28a745;"></i> Imagen comprimida (' + (blob.size / 1024 / 1024).toFixed(1) + ' MB)';
            indicadorProducto.style.color = '#28a745';
        }
    });
});
}

function validar_imagen() {
    const input = document.getElementById("imagenProducto");
    const error = document.getElementById("errorImagen");
    error.style.color = '#dc3545';
    const archivo = input.files[0];

    if (!archivo) {
        error.innerHTML = "Debe seleccionar al menos una imagen.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const tipo = archivo.type;
    const tiposPermitidos = ["image/jpeg", "image/jpg", "image/png", "image/gif"];

    if (!tiposPermitidos.includes(tipo)) {
        error.innerHTML = "Solo se permiten imágenes (jpg, jpeg, png, gif).";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
    error.style.color = '';
    input.classList.add("is-valid");
    input.classList.remove("is-invalid");
    input.classList.add('input-valid');
    input.style.background = '#e7f7f0';
    return true;
}

function validar_formulario() {
    const nombre = validar_nombre();
    const categoria = validar_categoria();
    const precio = validar_precio();
    const stock = validar_stock();
    const fecha = validar_fecha();
    const fechaVencimiento = validar_fecha_vencimiento();
    const imagen = validar_imagen();

    if (nombre && categoria && precio && stock && fecha && fechaVencimiento && imagen) {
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
    const input = document.getElementById("nombreProductoEdit");
    const error = document.getElementById("errorProductoEdit");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar un nombre de producto.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "El nombre debe tener entre 3 y 100 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_categoria_modificado() {
    const select = document.getElementById("nombreCategoriaEdit");
    const error = document.getElementById("errorCategoriaEdit");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Debe seleccionar una categoría.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_precio_modificado() {
    const input = document.getElementById("precioProductoEdit");
    const error = document.getElementById("errorPrecioEdit");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^0-9.,]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar un precio.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const num = parseFloat(valor.replace(",", "."));

    if (isNaN(num) || num <= 0) {
        error.innerHTML = "El precio debe ser un número mayor que cero.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_stock_modificado() {
    const input = document.getElementById("stockProductoEdit");
    const error = document.getElementById("errorStockEdit");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/[^0-9.,]/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar el stock.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const num = parseInt(valor, 10);

    if (isNaN(num) || num < 0) {
        error.innerHTML = "El stock debe ser un número entero no negativo.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha_modificado() {
    const input = document.getElementById("fechaRegistroProductoEdit");
    const error = document.getElementById("errorFechaRegistroEdit");
    error.style.color = '#dc3545';
    const valor = input.value;

    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de registro.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const fecha = new Date(valor);
    const ahora = new Date();

    if (isNaN(fecha.getTime()) || fecha > ahora) {
        error.innerHTML = "La fecha de registro no puede ser futura.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_fecha_vencimiento_modificado() {
    const input = document.getElementById("fechaVencimientoProductoEdit");
    const fechaRegistro = document.getElementById("fechaRegistroProductoEdit");
    const error = document.getElementById("errorFechaVencimientoEdit");
    error.style.color = '#dc3545';
    const valor = input.value;

    if (valor === "") {
        error.innerHTML = "Debe ingresar la fecha de vencimiento.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    const fechaV = new Date(valor);
    const fechaR = fechaRegistro.value ? new Date(fechaRegistro.value) : null;

    if (isNaN(fechaV.getTime())) {
        error.innerHTML = "Fecha de vencimiento no válida.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    }

    if (fechaR && fechaV < fechaR) {
        error.innerHTML = "La fecha de vencimiento no puede ser anterior a la fecha de registro.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        input.classList.remove('input-valid');
        input.style.background = '';
        return false;
    } else {
        error.innerHTML = '<span style="background:#28a745;color:#fff;padding:2px 10px;border-radius:10px;font-size:12px;">✓ Correcto</span>';
        error.style.color = '';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        input.classList.add('input-valid');
        input.style.background = '#e7f7f0';
        return true;
    }
}

function validar_formulario_modificado() {
    const nombre = validar_nombre_modificado();
    const categoria = validar_categoria_modificado();
    const precio = validar_precio_modificado();
    const stock = validar_stock_modificado();
    const fecha = validar_fecha_modificado();
    const fechaVencimiento = validar_fecha_vencimiento_modificado();

    if (nombre && categoria && precio && stock && fecha && fechaVencimiento) {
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
