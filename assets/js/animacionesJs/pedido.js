// FUNCIONES PARA EL FORM DINAMICO
// se establecen var
let contadorProductos = 0; // para contar los productos agregador
let promocionesActivas = []; // parry para almacenar la promociones activas

//funcion para cargar la promociones por medio de ajax
function cargarPromocion() {

    // peticion ajax
    fetch('index.php?url=promociones&action=obtener_promociones')
        .then(response => response.json()) // response de ajax
        .then(data => { 

            // para debug
            //console.log(data);

            // se almacena las promo 
            promocionesActivas = (data.status && Array.isArray(data.data)) ? data.data : [];
        })
        .catch(error => {

            // msj de error 
            console.error('Error:', error);
            
            // igual de define el arry de promo
            promocionesActivas = [];
        });
}

// funcion para calcular promociones
function recalcularPromociones() {

    // se obtiene el elemento y se aplica un forEach de cantidad 
    document.querySelectorAll('.cantidad-item').forEach(inputCantidad => {
        
        // llama la funcion que actualiza los precio de las filas
        modificarPrecioFila(inputCantidad);
    });
}

// funcion para obtener promo seleccionada del select
function obtenerPromocionSeleccionada() {

    // se obtienen los elementos
    const promoSelect = document.getElementById('promocionId');

    // se define el valor
    const promoId = promoSelect.value;

    // valida si existe la id de la promo
    if (!promoId) return null;

    // retorna las promo activa
    return promocionesActivas.find(p => String(p.id_promocion) === String(promoId)) || null;
}

// funcion para productos perteneciente a promocion
function productoPerteneceAPromocion(productoId, promo) {

    // valida si existen tanto la promo como el producto
    if (!promo || !promo.id_productos) return false;

    // se define los id de los productos
    const ids = String(promo.id_productos).split(',').map(id => id.trim());
    
    // retorna los id
    return ids.includes(String(productoId).trim());
}

// funcion para calcular el precion con la promo
function calcularPrecioConPromocion(cantidad, precioUnitario, promo) {
    
    // se define los valores
    const qty = Number(cantidad) || 0; // cantidad
    const price = Number(precioUnitario) || 0; // precio
    let subtotal = qty * price; // subtotal

    // valida si existe y retornal el subtotal
    if (!promo) return subtotal;

    // se almacena el tipo de promo
    const tipo = String(promo.tipo_descuento || '').trim().toLowerCase();

    // valida el tipo de promo
    if (tipo === '2x1') {

        // se define valor 
        const pagas = Math.ceil(qty / 2);
        
        // se calcula el subtotal
        subtotal = pagas * price;
    } 
    // en caso de ser otro tipo de promo
    else if (tipo === 'porcentaje') {

        //se define valor
        const porcentaje = Number(promo.valor_descuento) || 0;
        
        // se calcula el subtotal
        subtotal = subtotal - (subtotal * porcentaje / 100);
    }

    // retorna el subtotal
    return subtotal;
}

// suncion que muestra un mensaje si el producto es de una promo
function mostrarAlertaPromocion(promo) {
    
    // estructura del msj
    Swal.fire({
        icon: 'info',
        title: '¡Producto en promoción!',
        text: promo.nombre_promocion,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });
}

// Muestra el stock en el badge y lo guarda en el input de cantidad
function cargarPrecioProducto() {
    const productoSelect = document.getElementById('productos');
    const precioInput    = document.getElementById('precioProductoPedido');
    const cantidadInput  = document.getElementById('cantidadProducto');
    const badge          = document.getElementById('stockBadge');
    const errorCant      = document.getElementById('errorCantidad');

    if (!productoSelect || productoSelect.selectedIndex === -1) return;

    const opcion = productoSelect.options[productoSelect.selectedIndex];

    // Asignar el precio unitario base al dataset del input
    precioInput.dataset.precioUnitario = opcion.dataset.precio || '';
    cantidadInput.value = '';
    if (errorCant) errorCant.textContent = '';

    // Si la opción seleccionada es la default ("Seleccione un producto")
    if (!productoSelect.value) {
        badge.textContent        = '—';
        badge.style.background   = '#f0f0f0';
        badge.style.color        = '#888';
        badge.style.borderColor  = '#ddd';
        cantidadInput.dataset.stockDisponible = '';
        modificarPrecioProducto();
        return;
    }

    const stock = parseInt(opcion.dataset.stock ?? '-1');
    cantidadInput.dataset.stockDisponible = stock;

    // Renderizado del badge según nivel de stock
    if (stock === 0) {
        badge.textContent       = 'Por encargo';
        badge.style.background  = '#e7f1ff';
        badge.style.color       = '#0d6efd';
        badge.style.borderColor = '#9ec5fe';
    } else if (stock <= 10) {
        badge.textContent       = stock + ' uds ⚠';
        badge.style.background  = '#fff8e1';
        badge.style.color       = '#b45309';
        badge.style.borderColor = '#fbbf24';
    } else {
        badge.textContent       = stock + ' uds';
        badge.style.background  = '#ecfdf5';
        badge.style.color       = '#15803d';
        badge.style.borderColor = '#86efac';
    }

    modificarPrecioProducto();
}

// Valida en tiempo real que cantidad no supere el stock (selector principal)
function validarCantidadPrincipal() {
    const cantidadInput = document.getElementById('cantidadProducto');
    const badge         = document.getElementById('stockBadge');
    const errorCant     = document.getElementById('errorCantidad');
    const stock         = parseInt(cantidadInput.dataset.stockDisponible ?? '-1');
    const cantidad      = parseInt(cantidadInput.value) || 0;

    if (stock === 0) {
        // Por encargo: se permite cualquier cantidad
        errorCant.textContent = '';
        return;
    }
    if (stock > 0 && cantidad > stock) {
        badge.style.background  = '#fdecea';
        badge.style.color       = '#c62828';
        badge.style.borderColor = '#f5c6cb';
        errorCant.textContent   = `Máximo disponible: ${stock} unidades.`;
        return;
    }
    // Si estaba rojo, volver a color normal
    if (stock > 0 && cantidad > 0 && cantidad <= stock) {
        const esLow = stock <= 10;
        badge.style.background  = esLow ? '#fff8e1' : '#ecfdf5';
        badge.style.color       = esLow ? '#b45309' : '#15803d';
        badge.style.borderColor = esLow ? '#fbbf24' : '#86efac';
        errorCant.textContent   = '';
    }
}

// funcion para modificar precio del producto
function modificarPrecioProducto() {

    // se obtien los vlores
    const cantidadInput = document.getElementById('cantidadProducto');//cantidad
    const precioInput = document.getElementById('precioProductoPedido');//precio

    // se almacena los valores
    const cantidad = parseFloat(cantidadInput.value) || 0;//cantidad
    const precioUnitario = parseFloat(precioInput.dataset.precioUnitario || 0);//precio

    // validad la cantidad y el precio
    if (cantidad > 0 && precioUnitario > 0) {

        //se almacena el precio
        precioInput.value = (cantidad * precioUnitario).toFixed(2);
    } else {

        // se almacena en caso de error igualmente
        precioInput.value = precioUnitario ? precioUnitario.toFixed(2) : '';
    }
}

// funcion para modificar precio de fila
function modificarPrecioFila(inputCantidad) {

    // se obtiene los valores
    const fila = inputCantidad.closest('.row');//fila
    const precioBadge = fila.querySelector('.precio-item');//precio
    const hiddenPrecio = fila.querySelector('input[name="precios[]"]');//precio oculto
    const productoId = fila.querySelector('input[name="productos[]"]').value;// producto

    const cantidad = Number(inputCantidad.value) || 0;// cantidad
    const precioUnitario = Number(inputCantidad.dataset.precioUnitario) || 0;// precio unitario

    const promoId = document.getElementById('promocionId').value;// promo
    const promoSeleccionada = promoId// promo seleccionada
        ? promocionesActivas.find(p => String(p.id_promocion) === String(promoId)) || null
        : null;

    // se define en null
    let promo = null;

    // valida la promo seleccionada
    if (promoSeleccionada && productoPerteneceAPromocion(productoId, promoSeleccionada)) {
        
        // se almacena
        promo = promoSeleccionada;
    }

    // se define nuevo subtotal
    const nuevoSubtotal = calcularPrecioConPromocion(cantidad, precioUnitario, promo);

    // precioa
    precioBadge.textContent = nuevoSubtotal.toFixed(2);
    hiddenPrecio.value = nuevoSubtotal.toFixed(2);

    // llamala funcion modificar subtotal
    modificarSubtotal();
}

//funcion para modificar subtotal
function modificarSubtotal() {

    // lo inicia en cero
    let subtotal = 0;

    // obtiene valores
    document.querySelectorAll('input[name="precios[]"]').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });

    // define valores
    const subtotalInput = document.getElementById('subtotal');
    if (subtotalInput) {
        subtotalInput.value = subtotal.toFixed(2);
    }

    // llama la funcion altualizar total con iva
    modificarTotalConIva();
}

// funcion que actualiza el total si tiene iva o no
function modificarTotalConIva() {

    // se obtiene valores
    const subtotalInput = document.getElementById('subtotal');
    const totalInput = document.getElementById('total');
    const aplicarIva = document.getElementById('aplicarIva');

    // se define
    const subtotal = parseFloat(subtotalInput.value) || 0;
    const iva = 0.16;

    //valida
    if (aplicarIva.checked) {
        totalInput.value = (subtotal * (1 + iva)).toFixed(2);
    } else {
        totalInput.value = subtotal.toFixed(2);
    }
}

// funcion para agregar un producto dinamicamente
function agregarProducto() {

    // se obtiene los valores
    const productoSelect = document.getElementById('productos');
    const cantidadInput = document.getElementById('cantidadProducto');
    const precioInput = document.getElementById('precioProductoPedido');
    const promoSelect = document.getElementById('promocionId');

    // Validar producto y cantidad básica
    if (!productoSelect.value || !cantidadInput.value || cantidadInput.value <= 0) {
        Swal.fire({
            icon: 'error', title: '¡Error!',
            text: 'Por favor, seleccione un producto e ingrese una cantidad válida',
            toast: true, position: 'top-end', showConfirmButton: false,
            timer: 4000, timerProgressBar: true,
        });
        return;
    }

    // Validar stock disponible
    const stockDisp = parseInt(cantidadInput.dataset.stockDisponible ?? '-1');
    const cantPedida = parseInt(cantidadInput.value);
    if (stockDisp === 0) {
        Swal.fire({
            icon: 'error', title: 'Sin stock',
            text: 'Este producto no tiene stock disponible.',
            toast: true, position: 'top-end', showConfirmButton: false,
            timer: 4000, timerProgressBar: true,
        });
        return;
    }
    if (stockDisp > 0 && cantPedida > stockDisp) {
        document.getElementById('errorCantidad').textContent =
            `Cantidad excede el stock. Máximo disponible: ${stockDisp} unidades.`;
        const badge = document.getElementById('stockBadge');
        badge.style.background = '#fdecea';
        badge.style.color       = '#c62828';
        badge.style.borderColor = '#f5c6cb';
        Swal.fire({
            icon: 'warning', title: 'Stock insuficiente',
            text: `Solo hay ${stockDisp} unidades disponibles. Ajusta la cantidad.`,
            toast: true, position: 'top-end', showConfirmButton: false,
            timer: 4500, timerProgressBar: true,
        });
        cantidadInput.focus();
        return;
    }

    // se define
    const contenedor = document.getElementById('contenedorProducto');
    contadorProductos++;

    // elementos dinamicos
    const div = document.createElement('div');
    div.className = 'row mb-3 p-3 border rounded producto-item-row';
    div.id = `producto_${contadorProductos}`;

    const productoId          = productoSelect.value;
    const productoSeleccionado = productoSelect.options[productoSelect.selectedIndex].text;
    const cantidad             = parseFloat(cantidadInput.value) || 0;
    const precioUnitario       = parseFloat(precioInput.dataset.precioUnitario || 0);
    const stockProducto        = parseInt(cantidadInput.dataset.stockDisponible ?? '-1');

    // se almacen al funcion
    const promoSeleccionada = obtenerPromocionSeleccionada();
    let promo = null;

    // valida
    if (promoSeleccionada && productoPerteneceAPromocion(productoId, promoSeleccionada)) {
        promo = promoSeleccionada;
    }

    // se almacena funion
    let subtotal = calcularPrecioConPromocion(cantidad, precioUnitario, promo);

    //valida
    if (promo) {
        mostrarAlertaPromocion(promo);
    }

    // Colores del badge de stock en fila dinámica
    let sBg = '#ecfdf5', sColor = '#15803d', sBorder = '#86efac', sTxt = stockProducto + ' uds';
    if (stockProducto <= 0)  { sBg = '#e7f1ff'; sColor = '#0d6efd'; sBorder = '#9ec5fe'; sTxt = 'Por encargo'; }
    else if (stockProducto <= 10) { sBg = '#fff8e1'; sColor = '#b45309'; sBorder = '#fbbf24'; sTxt = stockProducto + ' uds ⚠'; }

    div.innerHTML = `
        <div class="row align-items-center w-100 g-2">
            <div class="col-md-5">
                <label class="form-label fw-bold text-muted d-block mb-1 small">
                    <i class="fa fa-box me-1 text-danger"></i>Producto:
                </label>
                <input type="hidden" name="productos[]" value="${productoId}">
                <span class="badge bg-primary px-3 py-2" style="font-size:12px;">${productoSeleccionado}</span>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold text-muted d-block mb-1 small">
                    <i class="fa fa-warehouse me-1" style="color:${sColor}"></i>Stock:
                </label>
                <div style="padding:6px 8px;border-radius:8px;font-size:12px;font-weight:700;text-align:center;
                            background:${sBg};color:${sColor};border:1.5px solid ${sBorder};">
                    ${sTxt}
                </div>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold text-muted d-block mb-1 small">
                    <i class="fa fa-cubes me-1 text-success"></i>Cantidad:
                </label>
                <input type="number"
                       name="cantidades[]"
                       class="form-control form-control-sm cantidad-item"
                       min="1"
                       max="${stockProducto > 0 ? stockProducto : 9999}"
                       value="${cantidad}"
                       data-precio-unitario="${precioUnitario}"
                       data-stock="${stockProducto}"
                       data-promo-id="${promo ? promo.id_promocion : ''}"
                       oninput="modificarPrecioFila(this); validarCantidadFila(this)">
                <span class="error-stock-fila text-danger" style="font-size:11px;"></span>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold text-muted d-block mb-1 small">
                    <i class="fa fa-dollar-sign me-1 text-warning"></i>Precio:
                </label>
                <input type="hidden" name="precios[]" value="${subtotal}">
                <span class="badge bg-warning text-dark px-3 py-2 precio-item" style="font-size:13px;">${subtotal.toFixed(2)}</span>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="eliminarProducto(${contadorProductos})">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
    `;

    // contenedor
    contenedor.appendChild(div);

    // se define en vacio
    productoSelect.value = '';
    cantidadInput.value = '';
    precioInput.value = '';
    delete precioInput.dataset.precioUnitario;

    // se defina en vacio
    document.getElementById('errorCantidad').textContent = '';
    document.getElementById('errorPrecio').textContent = '';

    // llama a las funciones
    modificarContadorProductos();
    modificarSubtotal();
}

// funcion para aliminar un producto
function eliminarProducto(id) {

    // se define valor
    const elemento = document.getElementById(`producto_${id}`);
    
    // valida
    if (elemento) {

        //accion de remove
        elemento.remove();

        // llama funcion
        modificarContadorProductos();
        modificarSubtotal();
    }
}

// funion que cuenta los productos
function modificarContadorProductos() {

    // se define valores
    const total = document.querySelectorAll('[id^="producto_"]').length;
    const contadorElement = document.getElementById('contadorProductos');
    
    // valida
    if (contadorElement) {
        contadorElement.textContent = total;
    }
}

// llama la funion que carga las promo
cargarPromocion();

//FUNCION PARA CLIENTES
// funcion para cargar dias de credito del cliente
function cargarCreditoCliente() {
    const select = document.getElementById('clienteId');
    const inputDias = document.getElementById('diasCredito');

    if (!select || !inputDias) return;

    // Obtener la opción que está seleccionada actualmente
    const optionSeleccionada = select.options[select.selectedIndex];

    // Si no hay opción o es la por defecto ("Seleccione un cliente..."), limpiar
    if (!select.value || !optionSeleccionada) {
        inputDias.value = '';
        return;
    }

    // Leer el atributo data-dias de la opción seleccionada
    const dias = optionSeleccionada.dataset.dias;

    // Validar que exista el dato antes de asignarlo
    inputDias.value = (dias !== undefined && dias !== null) ? dias : 0;
}


// funcion carga dias de credito
function cargarDiasCredito() {
    const clienteSelect = document.getElementById('clienteId');
    const diasCreditoInput = document.getElementById('diasCredito');
    if (!clienteSelect || !diasCreditoInput) return;

    const opcion = clienteSelect.options[clienteSelect.selectedIndex];
    diasCreditoInput.value = (opcion && opcion.dataset.dias) || '';
}

// Valida en tiempo real la cantidad de una fila dinámica contra su stock
function validarCantidadFila(input) {
    const stock    = parseInt(input.dataset.stock ?? '-1');
    const cantidad = parseInt(input.value) || 0;
    const errorSpan = input.parentElement.querySelector('.error-stock-fila');
    const badge     = input.closest('.row').querySelector('[style*="border-radius:8px"]');

    if (stock <= 0) return; // stock desconocido o por encargo: no validar contra stock

    if (cantidad > stock) {
        if (errorSpan) errorSpan.textContent = `Máx: ${stock} uds`;
        if (badge) { badge.style.background = '#fdecea'; badge.style.color = '#c62828'; badge.style.borderColor = '#f5c6cb'; }
        input.style.borderColor = '#dc3545';
    } else {
        if (errorSpan) errorSpan.textContent = '';
        input.style.borderColor = '';
        // Restaurar color del badge según nivel de stock
        if (badge) {
            if (stock <= 10) { badge.style.background = '#fff8e1'; badge.style.color = '#b45309'; badge.style.borderColor = '#fbbf24'; }
            else             { badge.style.background = '#ecfdf5'; badge.style.color = '#15803d'; badge.style.borderColor = '#86efac'; }
        }
    }
}

// Bloquear submit si alguna cantidad supera el stock
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formPedido') || document.querySelector('form[action*="pedidos"]');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        let hayError = false;
        document.querySelectorAll('.cantidad-item').forEach(function(input) {
            const stock    = parseInt(input.dataset.stock ?? '-1');
            const cantidad = parseInt(input.value) || 0;
            if (stock > 0 && cantidad > stock) {
                hayError = true;
                input.style.borderColor = '#dc3545';
                const err = input.parentElement.querySelector('.error-stock-fila');
                if (err) err.textContent = `Máx: ${stock} uds`;
            }
        });
        // Validar también el input principal si aún no se ha agregado
        const cantPpal = document.getElementById('cantidadProducto');
        if (cantPpal && cantPpal.value) {
            const stockPpal = parseInt(cantPpal.dataset.stockDisponible ?? '-1');
            if (stockPpal >= 0 && parseInt(cantPpal.value) > stockPpal) {
                hayError = true;
                document.getElementById('errorCantidad').textContent = `Máximo disponible: ${stockPpal} unidades.`;
            }
        }
        if (hayError) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Stock insuficiente',
                text: 'Una o más cantidades superan el stock disponible. Ajusta antes de crear el pedido.',
                confirmButtonColor: '#dc3545'
            });
        }
    });
});

// Lláma la funcion:
document.addEventListener('DOMContentLoaded', cargarCreditoCliente);


// ==========================================
// FUNCIONES PARA EL MODAL DE MODIFICAR PEDIDO
// ==========================================

// Variables específicas para el modal de modificar
let contadorProductosEdit = 0; // Contador específico para modificar
let productosEditAgregados = []; // Almacena productos agregados en editar

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarPromocionesEdit();
});

// 1. CARGAR PROMOCIONES PARA MODIFICAR
function cargarPromocionesEdit() {
    fetch('index.php?url=promociones&action=obtener_promociones')
        .then(response => response.json())
        .then(data => {
            promocionesActivas = (data.status && Array.isArray(data.data)) ? data.data : [];
        })
        .catch(error => {
            console.error('Error cargando promociones:', error);
            promocionesActivas = [];
        });
}

// 2. CARGAR DÍAS DE CRÉDITO PARA MODIFICAR
function cargarDiasCreditoEdit() {
    const clienteSelect = document.getElementById('clienteIdEdit');
    const diasCreditoInput = document.getElementById('diasCreditoEdit');
    
    if (clienteSelect && clienteSelect.value) {
        const opcion = clienteSelect.options[clienteSelect.selectedIndex];
        diasCreditoInput.value = opcion.dataset.dias || '';
    } else {
        diasCreditoInput.value = '';
    }
}

// 3. RECALCULAR PROMOCIONES PARA MODIFICAR
function recalcularPromocionesEdit() {
    document.querySelectorAll('#listaProductosEdit .cantidad-item-edit').forEach(inputCantidad => {
        modificarPrecioFilaEdit(inputCantidad);
    });
}

// 4. OBTENER PROMOCIÓN SELECCIONADA (EDIT)
function obtenerPromocionSeleccionadaEdit() {
    const promoSelect = document.getElementById('promocionIdEdit');
    const promoId = promoSelect.value;
    
    if (!promoId) return null;
    return promocionesActivas.find(p => String(p.id_promocion) === String(promoId)) || null;
}

// 5. VERIFICAR SI PRODUCTO PERTENECE A PROMOCIÓN (EDIT)
function productoPerteneceAPromocionEdit(productoId, promo) {
    if (!promo || !promo.id_productos) return false;
    const ids = String(promo.id_productos).split(',').map(id => id.trim());
    return ids.includes(String(productoId).trim());
}

// 6. CALCULAR PRECIO CON PROMOCIÓN (EDIT)
function calcularPrecioConPromocionEdit(cantidad, precioUnitario, promo) {
    const qty = Number(cantidad) || 0;
    const price = Number(precioUnitario) || 0;
    let subtotal = qty * price;
    
    if (!promo) return subtotal;
    
    const tipo = String(promo.tipo_descuento || '').trim().toLowerCase();
    
    if (tipo === '2x1') {
        const pagas = Math.ceil(qty / 2);
        subtotal = pagas * price;
    } else if (tipo === 'porcentaje') {
        const porcentaje = Number(promo.valor_descuento) || 0;
        subtotal = subtotal - (subtotal * porcentaje / 100);
    }
    
    return subtotal;
}

// 7. CARGAR PRECIO PRODUCTO (EDIT)
// 7. CARGAR PRECIO Y STOCK PRODUCTO (EDIT)
function cargarPrecioProductoEdit() {
    const productoSelect = document.getElementById('productosEdit');
    const precioInput    = document.getElementById('precioProductoEdit');
    const cantidadInput  = document.getElementById('cantidadProductoEdit');
    const badge          = document.getElementById('stockBadgeEdit');
    const errorCant      = document.getElementById('errorCantidadEdit');

    if (!productoSelect || productoSelect.selectedIndex === -1) return;

    const opcion = productoSelect.options[productoSelect.selectedIndex];

    // Limpiar si se selecciona la opción por defecto
    if (!productoSelect.value) {
        delete precioInput.dataset.precioUnitario;
        precioInput.value = '';
        cantidadInput.value = '';
        if (badge) {
            badge.textContent = '—';
            badge.style.background = '#f0f0f0';
            badge.style.color = '#888';
            badge.style.borderColor = '#ddd';
        }
        if (errorCant) errorCant.textContent = '';
        modificarPrecioProductoEdit();
        return;
    }

    // Asignar precio y stock desde los data attributes del option
    const precioBase = parseFloat(opcion.dataset.precio || 0);
    const stock = parseInt(opcion.dataset.stock ?? '-1');

    precioInput.dataset.precioUnitario = precioBase;
    cantidadInput.dataset.stockDisponible = stock;

    // Actualizar la insignia de stock
    if (badge) {
        if (stock === 0) {
            badge.textContent = 'Por encargo';
            badge.style.background = '#e7f1ff';
            badge.style.color = '#0d6efd';
            badge.style.borderColor = '#9ec5fe';
        } else if (stock <= 10) {
            badge.textContent = stock + ' uds ⚠';
            badge.style.background = '#fff8e1';
            badge.style.color = '#b45309';
            badge.style.borderColor = '#fbbf24';
        } else {
            badge.textContent = stock + ' uds';
            badge.style.background = '#ecfdf5';
            badge.style.color = '#15803d';
            badge.style.borderColor = '#86efac';
        }
    }

    modificarPrecioProductoEdit();
}

// 8. MODIFICAR PRECIO PRODUCTO (EDIT)
function modificarPrecioProductoEdit() {
    const cantidadInput = document.getElementById('cantidadProductoEdit');
    const precioInput   = document.getElementById('precioProductoEdit');

    const cantidad = parseFloat(cantidadInput.value) || 0;
    const precioUnitario = parseFloat(precioInput.dataset.precioUnitario || 0);

    if (cantidad > 0 && precioUnitario > 0) {
        precioInput.value = (cantidad * precioUnitario).toFixed(2);
    } else {
        precioInput.value = precioUnitario ? precioUnitario.toFixed(2) : '';
    }
}

// VALIDAR CANTIDAD SEGÚN STOCK (EDIT)
function validarCantidadEdit() {
    const cantidadInput = document.getElementById('cantidadProductoEdit');
    const errorCant     = document.getElementById('errorCantidadEdit');
    const stockMax      = parseInt(cantidadInput.dataset.stockDisponible ?? '-1');
    const val           = parseInt(cantidadInput.value) || 0;

    if (stockMax >= 0 && val > stockMax) {
        if (errorCant) errorCant.textContent = `Stock máximo disponible: ${stockMax}`;
        return false;
    }
    if (errorCant) errorCant.textContent = '';
    return true;
}

// 9. MODIFICAR PRECIO FILA EN LA LISTA (EDIT)
function modificarPrecioFilaEdit(inputCantidad) {
    const fila = inputCantidad.closest('.producto-edit-row');
    if (!fila) return;

    const precioBadge     = fila.querySelector('.precio-item-edit');
    const hiddenPrecio    = fila.querySelector('.precio-hidden-edit');
    const productoIdInput = fila.querySelector('.producto-id-edit');

    const cantidad = Number(inputCantidad.value) || 0;
    const precioUnitario = Number(inputCantidad.dataset.precioUnitario) || 0;
    const productoId = productoIdInput ? productoIdInput.value : '';

    const promoSeleccionada = typeof obtenerPromocionSeleccionadaEdit === 'function' 
        ? obtenerPromocionSeleccionadaEdit() 
        : null;

    let promo = null;
    if (promoSeleccionada && typeof productoPerteneceAPromocionEdit === 'function' && productoPerteneceAPromocionEdit(productoId, promoSeleccionada)) {
        promo = promoSeleccionada;
    }

    const nuevoSubtotal = typeof calcularPrecioConPromocionEdit === 'function'
        ? calcularPrecioConPromocionEdit(cantidad, precioUnitario, promo)
        : (cantidad * precioUnitario);

    if (precioBadge) precioBadge.textContent = nuevoSubtotal.toFixed(2);
    if (hiddenPrecio) hiddenPrecio.value = nuevoSubtotal.toFixed(2);

    modificarSubtotalEdit();
}

// 10. MODIFICAR SUBTOTAL (EDIT)
function modificarSubtotalEdit() {
    let subtotal = 0;
    document.querySelectorAll('#listaProductosEdit .precio-hidden-edit').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });

    const subtotalInput = document.getElementById('subtotalEdit');
    if (subtotalInput) {
        subtotalInput.value = subtotal.toFixed(2);
    }

    modificarTotalConIvaEdit();
}

// 11. MODIFICAR TOTAL CON IVA (EDIT)
function modificarTotalConIvaEdit() {
    const subtotalInput = document.getElementById('subtotalEdit');
    const totalInput    = document.getElementById('totalPedidoEdit');
    const aplicarIva    = document.getElementById('aplicarIvaEdit');

    if (!subtotalInput || !totalInput) return;

    const subtotal = parseFloat(subtotalInput.value) || 0;
    const iva = 0.16;

    if (aplicarIva && aplicarIva.checked) {
        totalInput.value = (subtotal * (1 + iva)).toFixed(2);
    } else {
        totalInput.value = subtotal.toFixed(2);
    }
}

// 12. AGREGAR O MODIFICAR PRODUCTO EN LA LISTA (EDIT)
function agregarProductoEdit() {
    const productoSelect = document.getElementById('productosEdit');
    const cantidadInput  = document.getElementById('cantidadProductoEdit');
    const precioInput    = document.getElementById('precioProductoEdit');

    if (!productoSelect.value || !cantidadInput.value || parseFloat(cantidadInput.value) <= 0) {
        Swal.fire({
            icon: 'error',
            title: '¡Error!',
            text: 'Seleccione un producto e ingrese una cantidad válida.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
        });
        return;
    }

    if (typeof validarCantidadEdit === 'function' && !validarCantidadEdit()) {
        return;
    }

    if (typeof contadorProductosEdit === 'undefined') {
        window.contadorProductosEdit = 0;
    }
    contadorProductosEdit++;

    const contenedor = document.getElementById('listaProductosEdit');
    const productoId = productoSelect.value;
    const productoSeleccionado = productoSelect.options[productoSelect.selectedIndex].text;
    const cantidad = parseFloat(cantidadInput.value) || 0;
    const precioUnitario = parseFloat(precioInput.dataset.precioUnitario || 0);

    const promoSeleccionada = typeof obtenerPromocionSeleccionadaEdit === 'function' 
        ? obtenerPromocionSeleccionadaEdit() 
        : null;

    let promo = null;
    if (promoSeleccionada && typeof productoPerteneceAPromocionEdit === 'function' && productoPerteneceAPromocionEdit(productoId, promoSeleccionada)) {
        promo = promoSeleccionada;
        if (typeof mostrarAlertaPromocionEdit === 'function') {
            mostrarAlertaPromocionEdit(promo);
        }
    }

    const subtotal = typeof calcularPrecioConPromocionEdit === 'function'
        ? calcularPrecioConPromocionEdit(cantidad, precioUnitario, promo)
        : (cantidad * precioUnitario);

    // Verificar si ya existe en el contenedor
    const productoExistente = Array.from(contenedor.children).find(child => 
        child.querySelector('.producto-id-edit')?.value === productoId
    );

    if (productoExistente) {
        const cantidadInputExist = productoExistente.querySelector('.cantidad-item-edit');
        const precioBadgeExist    = productoExistente.querySelector('.precio-item-edit');
        const hiddenPrecioExist   = productoExistente.querySelector('.precio-hidden-edit');

        cantidadInputExist.value = cantidad;
        cantidadInputExist.dataset.precioUnitario = precioUnitario;
        if (precioBadgeExist) precioBadgeExist.textContent = subtotal.toFixed(2);
        if (hiddenPrecioExist) hiddenPrecioExist.value = subtotal.toFixed(2);
    } else {
        const div = document.createElement('div');
        div.className = 'producto-edit-row alert alert-info mb-2 p-3';
        div.id = `productoEdit_${contadorProductosEdit}`;

        div.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div class="flex-grow-1">
                    <strong class="d-block mb-1">${productoSeleccionado}</strong>
                    <input type="hidden" name="productos[]" class="producto-id-edit" value="${productoId}">
                    <div class="input-group input-group-sm" style="max-width: 320px;">
                        <span class="input-group-text">Cant:</span>
                        <input type="number" name="cantidades[]" class="form-control cantidad-item-edit" 
                               value="${cantidad}" min="1" 
                               data-precio-unitario="${precioUnitario}"
                               oninput="modificarPrecioFilaEdit(this)">
                        <span class="input-group-text">Precio: $<span class="precio-item-edit">${subtotal.toFixed(2)}</span></span>
                        <input type="hidden" name="precios[]" class="precio-hidden-edit" value="${subtotal.toFixed(2)}">
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger ms-2" 
                        onclick="removerProductoEdit(this)">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        `;

        contenedor.appendChild(div);
    }

    // Resetear entradas principales del formulario de edición
    productoSelect.value = '';
    cantidadInput.value = '';
    precioInput.value = '';
    delete precioInput.dataset.precioUnitario;

    const badge = document.getElementById('stockBadgeEdit');
    if (badge) {
        badge.textContent = '—';
        badge.style.background = '#f0f0f0';
        badge.style.color = '#888';
        badge.style.borderColor = '#ddd';
    }

    modificarSubtotalEdit();
}

// 13. MOSTRAR ALERTA PROMOCIÓN (EDIT)
function mostrarAlertaPromocionEdit(promo) {
    Swal.fire({
        icon: 'info',
        title: '¡Producto en promoción!',
        text: promo.nombre_promocion,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });
}

// 14. REMOVER PRODUCTO (EDIT)
function removerProductoEdit(button) {
    const fila = button.closest('.producto-edit-row');
    if (fila) {
        fila.remove();
        modificarSubtotalEdit();
    }
}
// 15. FUNCIÓN PRINCIPAL PARA INICIALIZAR TODO EN MODIFICAR
function inicializarModalModificar() {
    contadorProductosEdit = 0;
    document.getElementById('listaProductosEdit').innerHTML = '';
    document.getElementById('subtotalEdit').value = '0.00';
    document.getElementById('totalPedidoEdit').value = '0.00';
    document.getElementById('aplicarIvaEdit').checked = false;
}

// Al final de ObtenerPedido(), después de cargar productos:
//inicializarModalModificar();
// Llamar cargarDiasCreditoEdit() ya está incluido




function agregarProductoPromo() {
    const productoSelect = document.getElementById('productosPromo');
    // Verifica si hay algo seleccionado
    if (!productoSelect.value) {
        Swal.fire({ icon: 'error', title: '¡Error!', text: 'Por favor, seleccione un producto', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        return;
    }

    // Evitar duplicados (Opcional, pero recomendado)
    if (document.querySelector(`input[value="${productoSelect.value}"][name="productos[]"]`)) {
        Swal.fire({ icon: 'warning', title: 'Duplicado', text: 'Este producto ya fue agregado', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        return;
    }

    const contenedor = document.getElementById('contenedorProductos');
    contadorProductos++;
    
    const div = document.createElement('div');
    div.className = 'row mb-3 p-3 border rounded bg-light';
    div.id = `producto_${contadorProductos}`;
    
    const productoSeleccionado = productoSelect.options[productoSelect.selectedIndex].text;
    
    div.innerHTML = `
        <div class="col-md-9">
            <input type="hidden" name="productos[]" value="${productoSelect.value}">
            <span class="badge bg-primary fs-6 px-3 py-2">${productoSeleccionado}</span>
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-danger w-100" onclick="eliminarProducto(${contadorProductos})">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    `;
    
    contenedor.appendChild(div);
    productoSelect.value = ''; // Limpiar select
    modificarContadorProductos();
}

function eliminarProducto(id) {
    const elemento = document.getElementById(`producto_${id}`);
    if (elemento) {
        elemento.remove();
        modificarContadorProductos();
    }
}