function actualizarContador(input, max){
    var left = max - input.value.length;
    var id = input.id === 'nombreProveedor' ? 'contadorNombre' : input.id === 'nombreProveedorEdit' ? 'contadorNombreEdit' : null;
    if(!id) return;
    var el = document.getElementById(id);
    if(!el) return;
    el.textContent = left + ' caracteres restantes';
    el.className = 'contador-char' + (left < 10 ? ' danger' : left < 20 ? ' warning' : '');
}

function validar_tipo_id() {
    const select = document.getElementById("tipo_id");
    const error = document.getElementById("errorIdProveedor");
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Debe seleccionar un tipo de RIF.";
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

function validar_id_proveedor() {
    const input = document.getElementById("id_proveedor");
    const error = document.getElementById("errorIdProveedor");
    error.style.color = '#dc3545';

    input.value = input.value.replace(/\D/g, '');
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Ingrese el número de RIF.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    if (valor.length < 8 || valor.length > 9) {
        error.innerHTML = "Debe contener entre 8 y 9 dígitos.";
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

function validar_nombre_proveedor() {
    const input = document.getElementById("nombreProveedor");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]/g, '');
    const error = document.getElementById("errornombreProveedor");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "" || valor.length < 3 || valor.length > 100) {
        error.innerHTML = "El nombre debe tener entre 3 y 100 caracteres.";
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

function validar_direccion() {
    const input = document.getElementById("direccionProveedor");
    const error = document.getElementById("errorDireccionProveedor");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar la dirección del proveedor.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    } else if (valor.length < 5 || valor.length > 200) {
        error.innerHTML = "La dirección debe tener entre 5 y 200 caracteres.";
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

function validar_telefono() {
    const input = document.getElementById("tlfProveedor");
    input.value = input.value.replace(/\D/g, '');
    const error = document.getElementById("errorTlfProveedor");
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar el teléfono del proveedor.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    const telefonoRegex = /^(0251|0212|0412|0414|0416|0422|0424|0426)\d{7}$/;
    if (!telefonoRegex.test(valor)) {
        error.innerHTML = "Teléfono inválido (ej: 04121234567).";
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
    const input = document.getElementById("emailProveedor");
    const error = document.getElementById("errorEmailProveedor");
    error.style.color = '#dc3545';
    const valor = input.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (valor === "" || !emailRegex.test(valor)) {
        error.innerHTML = "El email debe tener un formato válido.";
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

function validar_formulario() {
    const validaciones = [
        validar_tipo_id(),
        validar_id_proveedor(),
        validar_nombre_proveedor(),
        validar_direccion(),
        validar_telefono(),
        validar_email()
    ];

    if (validaciones.every(Boolean)) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Corrija los campos marcados en rojo.',
        });
        return false;
    }
}

function validar_tipo_id_modificado() {
    const select = document.getElementById("tipo_idEdit");
    const error = document.getElementById("errorIdProveedorEdit");
    if (!select || !error) return true;
    error.style.color = '#dc3545';
    const valor = select.value;

    if (valor === "") {
        error.innerHTML = "Debe seleccionar un tipo de RIF.";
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

function validar_id_proveedor_modificado() {
    const input = document.getElementById("id_proveedorEdit");
    const error = document.getElementById("errorIdProveedorEdit");
    if (!input || !error) return true;
    error.style.color = '#dc3545';
    input.value = input.value.replace(/\D/g, '');
    const valor = input.value.trim();

    if (valor === "" || valor.length < 8 || valor.length > 9) {
        error.innerHTML = "Debe contener entre 8 y 9 dígitos.";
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
    const input = document.getElementById("nombreProveedorEdit");
    input.value = input.value.replace(/[^a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]/g, '');
    const error = document.getElementById("errorProveedorEdit");
    if (!input || !error) return true;
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "" || valor.length < 3 || valor.length > 100) {
        error.innerHTML = "Entre 3 y 100 caracteres.";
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

function validar_direccion_modificada() {
    const input = document.getElementById("direccionProveedorEdit");
    const error = document.getElementById("errorDireccionProveedorEdit");
    if (!input || !error) return true;
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "" || valor.length < 5 || valor.length > 200) {
        error.innerHTML = "Dirección entre 5 y 200 caracteres.";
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

function validar_telefono_modificado() {
    const input = document.getElementById("tlfProveedorEdit");
    input.value = input.value.replace(/\D/g, '');
    const error = document.getElementById("errorTlfProveedorEdit");
    if (!input || !error) return true;
    error.style.color = '#dc3545';
    const valor = input.value.trim();

    if (valor === "") {
        error.innerHTML = "Debe ingresar el teléfono.";
        input.classList.add("is-invalid");
        input.classList.remove("is-valid");
        return false;
    }

    const telefonoRegex = /^(0251|0212|0412|0414|0416|0422|0424|0426)\d{7}$/;
    if (!telefonoRegex.test(valor)) {
        error.innerHTML = "Teléfono inválido (ej: 04121234567).";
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
    const input = document.getElementById("emailProveedorEdit");
    const error = document.getElementById("errorEmailProveedorEdit");
    if (!input || !error) return true;
    error.style.color = '#dc3545';
    const valor = input.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (valor === "" || !emailRegex.test(valor)) {
        error.innerHTML = "Email inválido.";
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

function validar_formulario_modificado() {
    const validaciones = [
        validar_tipo_id_modificado(),
        validar_id_proveedor_modificado(),
        validar_nombre_modificado(),
        validar_direccion_modificada(),
        validar_telefono_modificado(),
        validar_email_modificado()
    ];

    if (validaciones.every(Boolean)) {
        return true;
    } else {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Corrija los campos marcados en rojo.',
        });
        return false;
    }
}
