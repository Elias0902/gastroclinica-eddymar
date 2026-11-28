// VALIDACIONES COMPLETAS PARA FORMULARIO DE CLIENTES

function actualizarContador(input, max){
    var left = max - input.value.length;
    var id = input.id === 'nombreCliente' ? 'contadorNombre' : input.id === 'nombreClienteEdit' ? 'contadorNombreEdit' : null;
    if(!id) return;
    var el = document.getElementById(id);
    if(!el) return;
    el.textContent = left + ' caracteres restantes';
    el.className = 'contador-char' + (left < 10 ? ' danger' : left < 20 ? ' warning' : '');
}

function validar_tipo_rif() {
    const select = document.getElementById("tipo_id");
    const error = document.getElementById("errorRif");
    error.style.color = '#dc3545';
    const tipo = select.value.trim();
    
    if (tipo === "") {
        error.innerHTML = "Seleccione el tipo de RIF.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Tipo válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_rif() {
    const tipoInput = document.getElementById("tipo_id");
    const input = document.getElementById("rifCliente");
    const error = document.getElementById("errorRif");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/\D/g, '');
    const tipo = tipoInput.value.trim();
    const valor = input.value.trim();

    if (tipo === "" || valor === "") {
        error.innerHTML = "Complete tipo y número de RIF.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } 

    let maxLength;
    switch(tipo) {
        case 'V': maxLength = 8; break;
        case 'E': case 'J': case 'G': case 'C': maxLength = 9; break;
        default: maxLength = 12;
    }

    if (valor.length < 1 || valor.length > maxLength) {
        error.innerHTML = `RIF ${tipo} máximo ${maxLength} dígitos.`;
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ RIF válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_nombreCliente() {
    const input = document.getElementById("nombreCliente");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]/g, '');
    const error = document.getElementById("errorCliente");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el nombre del cliente.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "Nombre: 3-100 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_tipo_cliente() {
    const select = document.getElementById("tipoCliente");
    const error = document.getElementById("errorTipoClienteSelect");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Selecciones un tipo de cliente";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Tipo válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_telefono() {
    const input = document.getElementById("tlfCliente");
    const error = document.getElementById("errorTelefono");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/\D/g, '');
    let valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el teléfono.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    if (valor.length < 10 || valor.length > 15) {
        error.innerHTML = "Teléfono: 10-15 dígitos.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Teléfono válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_email() {
    const input = document.getElementById("emailCliente");
    const error = document.getElementById("errorEmail");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el correo.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(valor)) {
        error.innerHTML = "Correo no válido.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Correo válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_sector() {
  var sector = document.getElementById('sectorEntrega');
  var error  = document.getElementById('errorSector');
  error.style.color = '#dc3545';
  error.innerHTML = '';
  sector.classList.remove('is-invalid', 'is-valid');
  if (sector.value === '') {
    error.innerHTML = 'Debe seleccionar un sector.';
    sector.classList.add('is-invalid');
    return false;
  }
  error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Sector válido</span>';
  sector.classList.add('is-valid');
  return true;
}

function validar_direccion() {
    const input = document.getElementById("direccionCliente");
    const error = document.getElementById("errorDireccion");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese la dirección.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else if (valor.length < 5 || valor.length > 200) {
        error.innerHTML = "Dirección: 5-200 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Dirección válida</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_esatdo_cliente() {
    const select = document.getElementById("estadoCliente");
    const error = document.getElementById("errorEstado");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Seleccione un estado de cliente";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Estado válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function comprimirImagenCliente(archivo, cb) {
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

var inputCliente = document.getElementById('imgCliente');
var indicadorCliente = document.getElementById('indicadorCompresionCliente');
if (!indicadorCliente && inputCliente) {
    indicadorCliente = document.createElement('span');
    indicadorCliente.id = 'indicadorCompresionCliente';
    indicadorCliente.style.cssText = 'display:none;margin-top:8px;font-size:13px;font-weight:600;';
    inputCliente.parentNode.appendChild(indicadorCliente);
}
if (inputCliente) {
inputCliente.addEventListener('change', function() {
    var archivo = this.files[0];
    if (!archivo) return;
    var tipos = ["image/jpeg", "image/jpg", "image/png", "image/gif"];
    if (!tipos.includes(archivo.type)) return;
    if (archivo.size <= 5 * 1024 * 1024) return;

    if (indicadorCliente) {
        indicadorCliente.style.display = 'block';
        indicadorCliente.innerHTML = '<i class="fas fa-cog fa-spin" style="color:#dc3545;"></i> Comprimiendo imagen...';
        indicadorCliente.style.color = '#dc3545';
    }

    comprimirImagenCliente(archivo, function(blob) {
        var nuevoFile = new File([blob], archivo.name, { type: blob.type });
        var dt = new DataTransfer();
        dt.items.add(nuevoFile);
        document.getElementById('imgCliente').files = dt.files;
        if (indicadorCliente) {
            indicadorCliente.innerHTML = '<i class="fas fa-check-circle" style="color:#28a745;"></i> Imagen comprimida (' + (blob.size / 1024 / 1024).toFixed(1) + ' MB)';
            indicadorCliente.style.color = '#28a745';
        }
    });
});
}

function validar_img() {
    const input = document.getElementById("imgCliente");
    const error = document.getElementById("errorImagen");
    error.style.color = '#dc3545';
    const archivo = input.files[0];

    if (!archivo) {
        error.innerHTML = "Seleccione imagen.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    const tipo = archivo.type;
    const tiposPermitidos = ["image/jpeg", "image/jpg", "image/png", "image/gif"];

    if (!tiposPermitidos.includes(tipo)) {
        error.innerHTML = "JPG, PNG, GIF solamente.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Imagen válida</span>';
    input.classList.add("is-valid");
    input.classList.remove("is-invalid");
    return true;
}

function validar_formulario() {
    const validations = [
        validar_tipo_rif(),
        validar_rif(),
        validar_nombre(),
        validar_sector(),
        validar_telefono(),
        validar_email(),
        validar_direccion(),
        validar_img()
    ];

    if (document.getElementById("tipoCliente")) validations.push(validar_tipo_cliente());
    if (document.getElementById("estadoCliente")) validations.push(validar_esatdo_cliente());

    if (validations.every(valid => valid === true)) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Corrija los campos marcados.',
            confirmButtonText: 'OK',
            timer: 5000,
            timerProgressBar: true
        });
        return false;
    }
}

// VALIDACIONES COMPLETAS PARA FORMULARIO MODIFICAR CLIENTE

function validar_tipo_id_modificado() {
    const select = document.getElementById("tipo_idEdit");
    const error = document.getElementById("errorRifEdit");
    error.style.color = '#dc3545';
    const tipo = select.value.trim();
    
    if (tipo === "") {
        error.innerHTML = "Seleccione el tipo de RIF.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Tipo válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_rif_modificado() {
    const tipoInput = document.getElementById("tipo_idEdit");
    const input = document.getElementById("rifClienteEdit");
    const error = document.getElementById("errorRifEdit");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/\D/g, '');
    const tipo = tipoInput.value.trim();
    const valor = input.value.trim();

    if (tipo === "" || valor === "") {
        error.innerHTML = "Complete tipo y número de RIF.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } 

    let maxLength;
    switch(tipo) {
        case 'V': maxLength = 8; break;
        case 'E': case 'J': case 'G': case 'C': maxLength = 9; break;
        default: maxLength = 12;
    }

    if (valor.length < 1 || valor.length > maxLength) {
        error.innerHTML = `RIF ${tipo} máximo ${maxLength} dígitos.`;
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ RIF válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_nombre_modificado() {
    const input = document.getElementById("nombreClienteEdit");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]/g, '');
    const error = document.getElementById("errorClienteEdit");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el nombre del cliente.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else if (valor.length < 3 || valor.length > 100) {
        error.innerHTML = "Nombre: 3-100 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Nombre permitido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_tipo_cliente_modificado() {
    const select = document.getElementById("tipoClienteEdit");
    const error = document.getElementById("errorTipoClienteEdit");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Seleccione tipo de cliente.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Tipo válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_telefono_modificado() {
    const input = document.getElementById("tlfClienteEdit");
    const error = document.getElementById("errorTelefonoEdit");
    error.style.color = '#dc3545';
    input.value = input.value.replace(/\D/g, '');
    let valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el teléfono.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    if (valor.length < 10 || valor.length > 15) {
        error.innerHTML = "Teléfono: 10-15 dígitos.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Teléfono válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_email_modificado() {
    const input = document.getElementById("emailClienteEdit");
    const error = document.getElementById("errorEmailEdit");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el correo.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(valor)) {
        error.innerHTML = "Correo no válido.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Correo válido</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_sector_modificado() {
  var sector = document.getElementById('sectorEntregaEdit');
  var error  = document.getElementById('errorSectorEdit');
  error.style.color = '#dc3545';
  error.innerHTML = '';
  sector.classList.remove('is-invalid', 'is-valid');
  if (sector.value === '') {
    error.innerHTML = 'Debe seleccionar un sector.';
    sector.classList.add('is-invalid');
    return false;
  }
  error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Sector válido</span>';
  sector.classList.add('is-valid');
  return true;
}

function validar_direccion_modificado() {
    const input = document.getElementById("direccionClienteEdit");
    const error = document.getElementById("errorDireccionEdit");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese la dirección.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else if (valor.length < 5 || valor.length > 200) {
        error.innerHTML = "Dirección: 5-200 caracteres.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Dirección válida</span>';
        input.classList.add("is-valid");
        input.classList.remove("is-invalid");
        return true;
    }
}

function validar_esatdo_cliente_modificado() {
    const select = document.getElementById("estadoClienteEdit");
    const error = document.getElementById("errorEstadoEdit");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Seleccione estado.";
        select.classList.add("is-invalid");
        select.classList.remove("is-valid");
        return false;
    } else {
        error.innerHTML = '<span style="background:#e7f7f0;color:#1ca672;padding:2px 10px;border-radius:5px;font-weight:600;font-size:.78rem;display:inline-block;">✓ Estado válido</span>';
        select.classList.add("is-valid");
        select.classList.remove("is-invalid");
        return true;
    }
}

function validar_formulario_modificado() {
    const validations = [
        validar_tipo_id_modificado(),
        validar_rif_modificado(),
        validar_nombre_modificado(),
        validar_sector_modificado(),
        validar_telefono_modificado(),
        validar_email_modificado(),
        validar_direccion_modificado()
    ];

    if (document.getElementById("tipoClienteEdit")) validations.push(validar_tipo_cliente_modificado());
    if (document.getElementById("estadoClienteEdit")) validations.push(validar_esatdo_cliente_modificado());

    if (validations.every(valid => valid === true)) {
        return true;
    } else {
        Swal.fire({
            icon: 'warning',
            title: '¡Campos Incorrectos!',
            text: 'Corrija los campos marcados en rojo.',
            confirmButtonText: 'OK',
            timer: 5000,
            timerProgressBar: true
        });
        return false;
    }
}
