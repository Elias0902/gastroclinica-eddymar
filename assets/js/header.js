// ==============================================
// FUNCIONES DEL MENÚ MÓVIL SUPERPUESTO
// ==============================================

function toggleMobileMenu() {
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    if (mobileMenuOverlay) {
        mobileMenuOverlay.classList.toggle('active');
    }
}

// Conectar SOLO los botones de toggle del menú móvil con el menú móvil
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.nav-toggle-mobile .btn-toggle');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            toggleMobileMenu();
            return false;
        });
    });

    // Cerrar menú al hacer clic fuera del contenido
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', function(e) {
            if (e.target === mobileMenuOverlay) {
                toggleMobileMenu();
            }
        });
    }

    // Prevenir comportamiento por defecto de los botones de toggle en móvil
    if (window.innerWidth <= 991.5) {
        const toggleSidebarBtns = document.querySelectorAll('.toggle-sidebar');
        const sidenavTogglerBtns = document.querySelectorAll('.sidenav-toggler');
        
        toggleSidebarBtns.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                toggleMobileMenu();
                return false;
            });
        });
        
        sidenavTogglerBtns.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                toggleMobileMenu();
                return false;
            });
        });
    }
});

// ==============================================
// FUNCIONES DEL CARRITO PARA EL HEADER (VERSIÓN COMPLETA Y CORREGIDA)
// ==============================================

// Variables globales
let carritoActual = [];
let carritoUpdateInterval = null;
let modalAbierto = false;
let bsModalInstance = null;

// ==============================================
// MODO CARRITO EN BD (usuarios logueados en la tienda)
// Cuando window.USAR_CARRITO_DB === true, el carrito se lee y
// se muta vía CarritoController; los invitados conservan localStorage.
// ==============================================

// Indica si esta página usa el carrito persistente en BD
function usarCarritoDB() {
    return window.USAR_CARRITO_DB === true;
}

// URL base de los endpoints del CarritoController
function carritoEndpoint(action) {
    return 'index.php?url=carrito&action=' + action;
}

// Normaliza los registros de la BD al formato interno del header
function normalizarItems(items) {
    return items.map(function (it) {
        return {
            id_producto: parseInt(it.id_producto),
            nombre: it.nombre_producto,
            precio: parseFloat(it.precio_unitario),
            cantidad: parseInt(it.cantidad),
            stock: parseInt(it.stock),
            img: it.img || null,
            id_detalle_carrito: it.id_detalle_carrito,
            id_carrito: it.id_carrito
        };
    });
}

// Aplica un set de items a la interfaz (contador, dropdown, modal, eventos)
function aplicarCarritoBD(items) {
    carritoActual = normalizarItems(items);
    modificarContadorHeader();
    modificarDropdownSiVisible();
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
    document.dispatchEvent(new CustomEvent('cartUpdated', { detail: { carrito: carritoActual } }));
}

// Migra el carrito de localStorage (invitado) al carrito en BD tras iniciar sesión.
// Solo se ejecuta cuando la BD está vacía y había items guardados como invitado.
function migrarCarritoLocal() {
    var local = [];
    try { local = JSON.parse(localStorage.getItem('carrito_usuario')) || []; } catch (e) {}

    if (!local.length) {
        aplicarCarritoBD([]);
        return;
    }

    var peticiones = local.map(function (it) {
        return fetch(carritoEndpoint('agregar'), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_producto: parseInt(it.id_producto), cantidad: parseInt(it.cantidad) || 1 })
        })
            .then(function (resp) { return resp.json(); })
            .then(function (d) {
                if (!d || !d.status) {
                    mostrarToastHeader((d && d.msj) || 'No se pudo migrar un producto del carrito.', 'error');
                    return false;
                }
                return true;
            })
            .catch(function () { return false; });
    });

    return Promise.all(peticiones).then(function (resultados) {
        if (resultados.every(Boolean)) {
            try { localStorage.removeItem('carrito_usuario'); } catch (e) {}
        }
        syncCarritoBD();
    });
}

// Sincroniza carritoActual desde la BD y repinta toda la interfaz
function syncCarritoBD() {
    return fetch(carritoEndpoint('consultar'))
        .then(function (resp) { return resp.json(); })
        .then(function (data) {
            if (!data || !data.status) return;
            var items = (data.data && data.data.items) || [];
            if (items.length === 0) {
                migrarCarritoLocal();
            } else {
                aplicarCarritoBD(items);
            }
        })
        .catch(function () {});
}

// Ejecuta una mutación en BD, muestra el resultado y refresca el carrito
function carritoBDRequest(action, datos, msjOk) {
    return fetch(carritoEndpoint(action), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
    })
        .then(function (resp) { return resp.json(); })
        .then(function (data) {
            if (data && data.status) {
                mostrarToastHeader(data.msj || msjOk || 'Carrito actualizado.', 'success');
            } else {
                mostrarToastHeader((data && data.msj) || 'Error al actualizar el carrito.', 'error');
            }
            syncCarritoBD();
            return data;
        })
        .catch(function () {
            mostrarToastHeader('Error de conexión al actualizar el carrito.', 'error');
            syncCarritoBD();
        });
}

// Devuelve el carrito actual respetando el modo (usado por otros scripts)
window.obtenerCarritoActual = function () {
    return usarCarritoDB() ? JSON.parse(JSON.stringify(carritoActual || [])) : getCarrito();
};

// Obtener carrito (BD para usuarios logueados, localStorage para invitados)
function getCarrito() {
    if (usarCarritoDB()) {
        return JSON.parse(JSON.stringify(carritoActual || []));
    }
    return JSON.parse(localStorage.getItem('carrito_usuario')) || [];
}

// Guardar carrito y disparar eventos de actualización
function saveCarrito(carrito) {
    if (usarCarritoDB()) {
        carritoActual = carrito;
        modificarContadorHeader();
        document.dispatchEvent(new CustomEvent('cartUpdated', { detail: { carrito: carrito } }));
        modificarDropdownSiVisible();
        if (modalAbierto) {
            modificarContenidoModalSinCerrar();
        }
        return;
    }
    localStorage.setItem('carrito_usuario', JSON.stringify(carrito));
    carritoActual = carrito;
    
    // modificar contador
    modificarContadorHeader();
    
    // Disparar evento global de actualización
    const event = new CustomEvent('cartUpdated', { detail: { carrito: carrito } });
    document.dispatchEvent(event);
    
    // modificar dropdown si está abierto
    modificarDropdownSiVisible();
    
    // modificar modal SOLO si está abierto (SIN CERRARLO)
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
}

// modificar contador del carrito en el header
function modificarContadorHeader() {
    const carrito = getCarrito();
    const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
    const cartBadge = document.getElementById('headerCartCount');
    
    if (cartBadge) {
        if (totalItems > 0) {
            cartBadge.innerText = totalItems;
            cartBadge.style.display = 'flex';
            cartBadge.style.backgroundColor = '#cc1d1d';
        } else {
            cartBadge.innerText = '0';
            cartBadge.style.display = 'flex';
            cartBadge.style.backgroundColor = '#6c757d';
        }
    }
}

// modificar dropdown del carrito si está visible
function modificarDropdownSiVisible() {
    const dropdownMenu = document.getElementById('cartDropdownMenu');
    if (dropdownMenu && dropdownMenu.classList.contains('show')) {
        mostrarCarritoEnHeader();
    }
}

// Función para obtener la ruta correcta de la imagen
function obtenerRutaImagen(img) {
    if (!img) return null;
    
    if (img.startsWith('http://') || img.startsWith('https://')) {
        return img;
    }
    
    if (img.startsWith('assets/img/') || img.startsWith('assets/img/')) {
        return img;
    }
    
    if (img.startsWith('img/')) {
        return 'assets/' + img;
    }
    
    if (img.startsWith('productos/')) {
        return 'assets/img/' + img;
    }
    
    return 'assets/img/productos/' + img;
}

// Función de seguridad para evitar XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Mostrar carrito en el dropdown
function mostrarCarritoEnHeader() {
    const carrito = getCarrito();
    const cartItemsList = document.getElementById('cartItemsList');
    const cartFooter = document.getElementById('cartFooter');
    const headerCartTotal = document.getElementById('headerCartTotal');
    
    if (!cartItemsList) return;
    
    if (carrito.length === 0) {
        cartItemsList.innerHTML = `
            <div class="cart-empty">
                <i class="fas fa-shopping-cart"></i>
                <p>Tu carrito está vacío</p>
                <small>¡Agrega algunos productos!</small>
            </div>
        `;
        if (cartFooter) cartFooter.style.display = 'none';
        return;
    }
    
    if (cartFooter) cartFooter.style.display = 'block';
    
    let html = '';
    let total = 0;
    
    carrito.forEach((item, index) => {
        const subtotal = item.precio * item.cantidad;
        total += subtotal;
        
        const rutaImagen = obtenerRutaImagen(item.img);
        
        let imgHtml = '';
        if (rutaImagen) {
            imgHtml = `<img src="${rutaImagen}" alt="${escapeHtml(item.nombre)}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\\'fas fa-cookie-bite\\'></i>';">`;
        } else {
            imgHtml = '<i class="fas fa-cookie-bite"></i>';
        }
        
        html += `
            <div class="cart-item" data-index="${index}">
                <div class="cart-item-img">
                    ${imgHtml}
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">${escapeHtml(item.nombre)}</div>
                    <div class="cart-item-price">$${item.precio.toFixed(2)} c/u</div>
                </div>
                <div class="cart-item-actions">
                    <button class="cart-qty-btn" onclick="modificarCantidadHeader(${index}, -1, event)">-</button>
                    <input type="number" class="cart-item-qty-input" min="1" value="${item.cantidad}" 
                           onchange="cambiarCantidadDesdeInput(${index}, event)"
                           style="width:45px; text-align:center; border:1px solid #ddd; border-radius:4px; padding:2px 4px; font-size:13px;">
                    <button class="cart-qty-btn" onclick="modificarCantidadHeader(${index}, 1, event)">+</button>
                    <button class="cart-remove-btn" onclick="eliminarDelCarritoHeader(${index}, event)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    cartItemsList.innerHTML = html;
    if (headerCartTotal) headerCartTotal.innerText = `$${total.toFixed(2)}`;
}

// Modificar cantidad desde el header
function modificarCantidadHeader(index, cambio, event) {
    if (event) event.stopPropagation();
    
    const carrito = getCarrito();
    if (!carrito[index]) return;
    
    const item = carrito[index];
    const nuevaCantidad = item.cantidad + cambio;
    
    if (nuevaCantidad < 1) {
        eliminarDelCarritoHeader(index, event);
        return;
    }
    
    // Validar que no exceda 300 cajas totales
    const sumaActual = carrito.reduce(function(s, it) { return s + it.cantidad; }, 0);
    if (cambio > 0 && (sumaActual + 1) > 300) {
        mostrarToastHeader('El total de cajas no puede exceder 300', 'error');
        return;
    }
    
    if (usarCarritoDB()) {
        carritoBDRequest('modificar', { id_producto: item.id_producto, cantidad: nuevaCantidad }, item.nombre + ': ' + nuevaCantidad + ' unidades');
        return;
    }
    
    item.cantidad = nuevaCantidad;
    
    localStorage.setItem('carrito_usuario', JSON.stringify(carrito));
    carritoActual = carrito;
    document.dispatchEvent(new CustomEvent('cartUpdated', { detail: { carrito: carrito } }));
    
    modificarContadorHeader();
    modificarDropdownSiVisible();
    
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
    
    mostrarToastHeader(`${item.nombre}: ${item.cantidad} unidades`, 'success');
}

// Eliminar del carrito desde el header
function eliminarDelCarritoHeader(index, event) {
    if (event) event.stopPropagation();
    
    const carrito = getCarrito();
    const producto = carrito[index];
    const nombreProducto = producto.nombre;
    
    if (usarCarritoDB()) {
        carritoBDRequest('eliminar', { id_producto: producto.id_producto }, '"' + nombreProducto + '" eliminado del carrito');
        return;
    }
    
    carrito.splice(index, 1);
    
    localStorage.setItem('carrito_usuario', JSON.stringify(carrito));
    carritoActual = carrito;
    document.dispatchEvent(new CustomEvent('cartUpdated', { detail: { carrito: carrito } }));
    
    modificarContadorHeader();
    modificarDropdownSiVisible();
    
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
    
    mostrarToastHeader(`"${nombreProducto}" eliminado del carrito`, 'info');
}

// ==============================================
// VACIAR CARRITO CON NOTIFICACIÓN DINÁMICA
// ==============================================

function vaciarCarritoHeader() {
    const carrito = getCarrito();
    const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
    
    if (totalItems === 0) {
        mostrarToastHeader('El carrito ya está vacío', 'info');
        return;
    }
    
    // Crear modal de confirmación dinámico
    const confirmModal = document.createElement('div');
    confirmModal.className = 'modal fade';
    confirmModal.id = 'confirmVaciarModal';
    confirmModal.setAttribute('tabindex', '-1');
    confirmModal.setAttribute('aria-hidden', 'true');
    confirmModal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white; border: none;">
                    <h5 class="modal-title">
                        <i class="fas fa-trash-alt me-2"></i>Vaciar Carrito
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x mb-3" style="color: #cc1d1d;"></i>
                    <h4 class="mb-3">¿Estás seguro?</h4>
                    <p class="mb-0 text-muted">Esta acción eliminará <strong id="itemCountVaciar">${totalItems}</strong> producto(s) de tu carrito.</p>
                    <p class="text-muted small">Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #e5e7eb; justify-content: space-between;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 10px 20px;">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmarVaciarBtn" style="border-radius: 10px; padding: 10px 20px; background: #dc2626; border: none;">
                        <i class="fas fa-trash-alt me-2"></i>Sí, vaciar carrito
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(confirmModal);
    
    // Inicializar el modal
    const modalElement = document.getElementById('confirmVaciarModal');
    let bsModal;
    
    if (typeof bootstrap !== 'undefined') {
        bsModal = new bootstrap.Modal(modalElement);
        bsModal.show();
    } else {
        modalElement.style.display = 'block';
        modalElement.classList.add('show');
        document.body.classList.add('modal-open');
    }
    
    // Evento para confirmar vaciado
    const confirmBtn = document.getElementById('confirmarVaciarBtn');
    confirmBtn.addEventListener('click', function() {
        if (usarCarritoDB()) {
            carritoBDRequest('vaciar', {});
        }
        // Vaciar carrito
        const carritoVacio = [];
        saveCarrito(carritoVacio);
        mostrarCarritoEnHeader();
        if (modalAbierto) {
            modificarContenidoModalSinCerrar();
        }
        
        // Mostrar notificación de éxito dinámica
        mostrarNotificacionExitosa(totalItems);
        
        // Cerrar modal de confirmación
        if (typeof bootstrap !== 'undefined' && bsModal) {
            bsModal.hide();
        } else {
            modalElement.style.display = 'none';
            modalElement.classList.remove('show');
            document.body.classList.remove('modal-open');
        }
        
        // Eliminar el modal del DOM después de cerrarlo
        setTimeout(() => {
            if (modalElement && modalElement.parentNode) {
                modalElement.parentNode.removeChild(modalElement);
            }
        }, 300);
    });
    
    // Evento para cerrar modal sin eliminar
    modalElement.addEventListener('hidden.bs.modal', function() {
        setTimeout(() => {
            if (modalElement && modalElement.parentNode) {
                modalElement.parentNode.removeChild(modalElement);
            }
        }, 300);
    });
}

// Función para mostrar notificación dinámica de éxito al vaciar carrito
function mostrarNotificacionExitosa(totalItems) {
    const notificacion = document.createElement('div');
    notificacion.className = 'toast-notification-dinamica';
    notificacion.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        animation: slideInRight 0.3s ease;
        font-size: 14px;
        min-width: 280px;
    `;
    
    notificacion.innerHTML = `
        <div style="background: rgba(255,255,255,0.2); border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-check-circle" style="font-size: 24px;"></i>
        </div>
        <div style="flex: 1;">
            <strong style="font-size: 16px;">¡Carrito vaciado!</strong>
            <p style="margin: 5px 0 0; font-size: 12px; opacity: 0.9;">Se eliminaron ${totalItems} producto(s) del carrito</p>
        </div>
        <button style="background: none; border: none; color: white; cursor: pointer; font-size: 16px;" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    document.body.appendChild(notificacion);
    
    // Auto-cerrar después de 3 segundos
    setTimeout(() => {
        if (notificacion && notificacion.parentNode) {
            notificacion.style.animation = 'slideOutRight 0.3s ease forwards';
            setTimeout(() => {
                if (notificacion && notificacion.parentNode) {
                    notificacion.parentNode.removeChild(notificacion);
                }
            }, 300);
        }
    }, 3000);
}

// Ir al carrito (abre modal)
function irAlCarrito() {
    const dropdownElement = document.querySelector('.cart-dropdown, .cart-dropdown-publico');
    if (dropdownElement && dropdownElement.parentElement) {
        const bsDropdown = bootstrap.Dropdown.getInstance(dropdownElement.parentElement);
        if (bsDropdown) bsDropdown.hide();
    }
    abrirModalCarrito();
}

// Mostrar toast notificaciones
function mostrarToastHeader(mensaje, tipo = 'success') {
    const existingToast = document.querySelector('.toast-header-custom');
    if (existingToast) existingToast.remove();
    
    const toast = document.createElement('div');
    toast.className = 'toast-header-custom';
    toast.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: ${tipo === 'success' ? '#10b981' : (tipo === 'error' ? '#ef4444' : '#f59e0b')};
        color: white;
        padding: 12px 20px;
        border-radius: 12px;
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        font-size: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    `;
    toast.innerHTML = `<i class="fas ${tipo === 'success' ? 'fa-check-circle' : (tipo === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle')} me-2"></i>${mensaje}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Agregar producto al carrito (función global)
// Acepta un objeto producto, o la firma (id, nombre, precio, stock, imagen)
function agregarAlCarrito(producto, nombre, precio, stock, imagen) {
    if (typeof producto === 'number' || typeof producto === 'string') {
        producto = {
            id_producto: parseInt(producto),
            nombre: nombre,
            precio: parseFloat(precio),
            stock: parseInt(stock),
            cantidad: 1,
            img: imagen || null
        };
    }
    if (!producto || !producto.id_producto) {
        console.error('Producto inválido:', producto);
        mostrarToastHeader('Error: Producto inválido', 'error');
        return;
    }
    producto.cantidad = producto.cantidad || 1;

    if (usarCarritoDB()) {
        carritoBDRequest('agregar', { id_producto: producto.id_producto, cantidad: producto.cantidad }, producto.nombre + ' agregado al carrito');
        return;
    }

    const carrito = getCarrito();
    const existeIndex = carrito.findIndex(item => item.id_producto === producto.id_producto);
    
    let imagenGuardada = producto.img || null;
    if (imagenGuardada && !imagenGuardada.startsWith('assets/')) {
        if (imagenGuardada.startsWith('img/')) {
            imagenGuardada = 'assets/' + imagenGuardada;
        } else if (imagenGuardada.startsWith('productos/')) {
            imagenGuardada = 'assets/img/' + imagenGuardada;
        } else {
            imagenGuardada = 'assets/img/productos/' + imagenGuardada;
        }
    }
    
    if (existeIndex !== -1) {
        const nuevaCantidad = carrito[existeIndex].cantidad + producto.cantidad;
        carrito[existeIndex].cantidad = nuevaCantidad;
        mostrarToastHeader(`Se agregó otro ${producto.nombre} al carrito`, 'success');
    } else {
        carrito.push({
            id_producto: producto.id_producto,
            nombre: producto.nombre,
            precio: producto.precio,
            cantidad: producto.cantidad,
            stock: producto.stock,
            img: imagenGuardada
        });
        mostrarToastHeader(`${producto.nombre} agregado al carrito`, 'success');
    }
    
    saveCarrito(carrito);
    mostrarCarritoEnHeader();
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
}

// ==============================================
// FUNCIONES PARA EL MODAL DEL CARRITO
// ==============================================

function abrirModalCarrito() {
    const modal = document.getElementById('cartModal');
    if (modal) {
        modalAbierto = true;
        
        if (typeof bootstrap !== 'undefined') {
            if (!bsModalInstance) {
                bsModalInstance = new bootstrap.Modal(modal);
            }
            modal.addEventListener('hidden.bs.modal', function() {
                modalAbierto = false;
                bsModalInstance = null;
            }, { once: true });
            bsModalInstance.show();
        } else {
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
        }
        modificarContenidoModalSinCerrar();
    } else {
        window.location.href = 'index.php?url=ecommerce&action=usuarioIndex';
    }
}

function modificarContenidoModalSinCerrar() {
    const carrito = getCarrito();
    const modalBody = document.getElementById('cartModalBody');
    const modalFooter = document.getElementById('cartModalFooter');
    
    if (!modalBody) return;
    
    const scrollContainer = modalBody.parentElement;
    const scrollPosition = scrollContainer ? scrollContainer.scrollTop : 0;
    
    if (carrito.length === 0) {
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h5>Tu carrito está vacío</h5>
                <p class="text-muted">¡Agrega algunos productos para continuar!</p>
                <button class="btn btn-primary mt-3" onclick="cerrarModalCarrito(event)">
                    <i class="fas fa-store me-2"></i>Seguir comprando
                </button>
            </div>
        `;
        if (modalFooter) modalFooter.style.display = 'none';
        return;
    }
    
    if (modalFooter) modalFooter.style.display = 'block';
    
    let html = '<div class="list-group list-group-flush">';
    let total = 0;
    let totalCajas = 0;
    
    carrito.forEach((item, index) => {
        const subtotal = item.precio * item.cantidad;
        total += subtotal;
        totalCajas += item.cantidad;
        
        const rutaImagen = obtenerRutaImagen(item.img);
        let imgHtml = rutaImagen 
            ? `<img src="${rutaImagen}" alt="${escapeHtml(item.nombre)}" class="img-fluid rounded" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\\'fas fa-cookie-bite fa-2x text-muted\\'></i>';">`
            : '<i class="fas fa-cookie-bite fa-2x text-muted"></i>';
        
        html += `
            <div class="list-group-item cart-modal-item" data-index="${index}">
                <div class="row align-items-center">
                    <div class="col-3 col-md-2">
                        <div class="cart-item-img-modal">${imgHtml}</div>
                    </div>
                    <div class="col-5 col-md-6">
                        <h6 class="mb-1">${escapeHtml(item.nombre)}</h6>
                        <small class="text-muted">$${item.precio.toFixed(2)} c/u</small>
                    </div>
                    <div class="col-4 col-md-4">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="modificarCantidadModal(${index}, -1, event)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control form-control-sm cart-qty-input" 
                                   min="1" value="${item.cantidad}" 
                                   onchange="cambiarCantidadDesdeInput(${index}, event)"
                                   style="width: 60px; text-align: center;">
                            <button class="btn btn-sm btn-outline-secondary" onclick="modificarCantidadModal(${index}, 1, event)">
                                <i class="fas fa-plus"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger ms-2" onclick="eliminarDelCarritoModal(${index}, event)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    modalBody.innerHTML = html;
    
    if (modalFooter) {
        const cajasValidas = totalCajas >= 100 && totalCajas <= 300;
        const cajasClass = totalCajas < 100 ? 'text-warning' : (totalCajas > 300 ? 'text-danger' : 'text-success');
        const cajasMsg = totalCajas < 100 ? `Mínimo 100 cajas (faltan ${100 - totalCajas})` : (totalCajas > 300 ? 'Máximo 300 cajas' : '');
        
        const btnPago = (typeof window.usuarioLogueado !== 'undefined' && !window.usuarioLogueado)
            ? `<button class="btn btn-warning btn-lg" onclick="requiereLoginParaPagar(event)">
                    <i class="fas fa-sign-in-alt me-2"></i>Inicia sesión para pagar
               </button>`
            : `<button class="btn btn-success btn-lg" onclick="procesarPago(event)" ${cajasValidas ? '' : 'disabled'}>
                    <i class="fas fa-shopping-cart me-2"></i>Completar Pedido
               </button>`;
        modalFooter.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <h5 class="mb-0">Total:</h5>
                    <small class="${cajasClass} fw-bold">
                        <i class="fas fa-box me-1"></i>${totalCajas} / 300 cajas
                        ${cajasMsg ? '<br><span class="small">' + cajasMsg + '</span>' : ''}
                    </small>
                </div>
                <h5 class="mb-0 text-danger">$${total.toFixed(2)}</h5>
            </div>
            <div class="d-grid gap-2">
                ${btnPago}
                <button class="btn btn-outline-secondary" onclick="cerrarModalCarrito(event)">
                    <i class="fas fa-store me-2"></i>Seguir comprando
                </button>
            </div>
        `;
    }
    
    if (scrollContainer) {
        scrollContainer.scrollTop = scrollPosition;
    }
}

function cambiarCantidadDesdeInput(index, event) {
    if (event) event.stopPropagation();
    const carrito = getCarrito();
    if (!carrito[index]) return;

    const input = event.target;
    let nuevaCantidad = parseInt(input.value);

    if (isNaN(nuevaCantidad) || nuevaCantidad < 1) {
        input.value = carrito[index].cantidad;
        return;
    }

    const diff = nuevaCantidad - carrito[index].cantidad;
    const totalCajas = carrito.reduce(function(sum, item) { return sum + item.cantidad; }, 0) + diff;

    if (totalCajas > 300) {
        mostrarToastHeader('El total de cajas no puede exceder 300', 'error');
        input.value = carrito[index].cantidad;
        return;
    }

    if (usarCarritoDB()) {
        carritoBDRequest('modificar', { id_producto: carrito[index].id_producto, cantidad: nuevaCantidad });
        return;
    }

    carrito[index].cantidad = nuevaCantidad;
    localStorage.setItem('carrito_usuario', JSON.stringify(carrito));
    carritoActual = carrito;

    modificarContadorHeader();
    modificarDropdownSiVisible();
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
}

function validarTotalCajas(carrito) {
    var total = 0;
    for (var i = 0; i < carrito.length; i++) {
        total += carrito[i].cantidad;
    }
    if (total < 100) {
        mostrarToastHeader('El pedido debe tener al menos 100 cajas (faltan ' + (100 - total) + ')', 'warning');
        return false;
    }
    if (total > 300) {
        mostrarToastHeader('El total de cajas no puede exceder 300', 'error');
        return false;
    }
    return true;
}

function modificarCantidadModal(index, cambio, event) {
    if (event) event.stopPropagation();
    modificarCantidadHeader(index, cambio, event);
}

function eliminarDelCarritoModal(index, event) {
    if (event) event.stopPropagation();
    eliminarDelCarritoHeader(index, event);
}

function cerrarModalCarrito(event) {
    if (event) event.stopPropagation();
    modalAbierto = false;
    const modal = document.getElementById('cartModal');
    if (modal) {
        if (typeof bootstrap !== 'undefined' && bsModalInstance) {
            bsModalInstance.hide();
            bsModalInstance = null;
        } else {
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
        }
    }
}

function requiereLoginParaPagar(event) {
    if (event) event.stopPropagation();
    const dropdown = document.querySelector('.cart-dropdown, .cart-dropdown-publico');
    if (dropdown) {
        const toggle = dropdown.previousElementSibling || document.getElementById('cartDropdown');
        if (toggle && typeof bootstrap !== 'undefined') {
            const instance = bootstrap.Dropdown.getInstance(toggle);
            if (instance) instance.hide();
        }
    }
    if (typeof mostrarToastHeader === 'function') {
        mostrarToastHeader('Inicia sesión para proceder al pago', 'warning');
    }
    setTimeout(() => {
        window.location.href = 'index.php?url=autenticator&from=carrito';
    }, 600);
}

function procesarPago(event) {
    if (event) event.stopPropagation();
    if (typeof window.usuarioLogueado !== 'undefined' && !window.usuarioLogueado) {
        requiereLoginParaPagar(event);
        return;
    }
    const carrito = getCarrito();
    if (!validarTotalCajas(carrito)) return;
    cerrarModalCarrito(event);
    if (usarCarritoDB()) {
        window.location.href = 'index.php?url=carrito&action=checkout';
        return;
    }
    // Si el modal de pedidos ya está en la página, abrirlo directamente
    if (document.getElementById('pedidoModal')) {
        setTimeout(abrirPedidoDesdeCarrito, 350);
    } else {
        // Redirigir al módulo de pedidos con parámetro de carrito
        window.location.href = 'index.php?url=pedidos&from=carrito';
    }
}

// Abre el modal de Nuevo Pedido pre-llenado con los productos del carrito
function abrirPedidoDesdeCarrito() {
    const carrito = getCarrito();
    const pedidoModalEl = document.getElementById('pedidoModal');
    if (!pedidoModalEl || !carrito || carrito.length === 0) return;

    // Limpiar filas de productos previas
    document.querySelectorAll('[id^="producto_"]').forEach(function(el) { el.remove(); });
    if (typeof contadorProductos !== 'undefined') contadorProductos = 0;

    const productoSelect = document.getElementById('productos');
    const cantidadInput  = document.getElementById('cantidadProducto');
    const precioInput    = document.getElementById('precioProducto');

    if (productoSelect && cantidadInput && precioInput) {
        carrito.forEach(function(item) {
            const option = productoSelect.querySelector('option[value="' + item.id_producto + '"]');
            if (!option) return; // producto no disponible en el formulario
            productoSelect.value = item.id_producto;
            precioInput.dataset.precioUnitario = option.getAttribute('data-precio') || item.precio;
            cantidadInput.value = item.cantidad;
            if (typeof agregarProducto === 'function') agregarProducto();
        });
    }

    // Auto-completar cliente si el usuario logueado tiene un id_cliente vinculado
    const clienteSelect = document.getElementById('clienteId');
    if (clienteSelect && window.clienteLogueadoId) {
        clienteSelect.value = window.clienteLogueadoId;
        // Cargar días de crédito según el cliente seleccionado
        if (typeof cargarDiasCredito === 'function') cargarDiasCredito();
    }

    // Forzar estado "Pendiente" (id=1)
    const estadoSelect = document.getElementById('estadoPedido');
    if (estadoSelect) estadoSelect.value = '1';

    // Aplicar la promoción elegida en el carrito (si existe)
    const promoSel = document.getElementById('promocionId');
    const promoGuardada = localStorage.getItem('carrito_promocion');
    if (promoSel && promoGuardada) {
        promoSel.value = promoGuardada;
        if (typeof recalcularPromociones === 'function') recalcularPromociones();
    }

    // Mostrar modal
    const modal = new bootstrap.Modal(pedidoModalEl);
    modal.show();
}

// ==============================================
// FUNCIONES DE NOTIFICACIONES
// ==============================================

// Construye la URL correcta para el enlace de notificacion
function construirUrlNotificacion(enlace, notifId = null) {
    if (!enlace || enlace === '#' || enlace === '') return '#';
    if (enlace.startsWith('http://') || enlace.startsWith('https://')) return enlace;
    if (enlace.startsWith('index.php')) {
        const separator = enlace.includes('?') ? '&' : '?';
        return notifId ? enlace + separator + 'notif=' + encodeURIComponent(notifId) : enlace;
    }
    const url = 'index.php?url=' + enlace;
    return notifId ? url + '&notif=' + encodeURIComponent(notifId) : url;
}

function cargarNotificaciones() {
    fetch('index.php?url=notificaciones&action=obtener_header')
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                mostrarNotificaciones(data.data);
            } else {
                mostrarNotificaciones([]);
            }
        })
        .catch(error => {
            console.error('Error al cargar notificaciones:', error);
            mostrarNotificaciones([]);
        });
}

function mostrarNotificaciones(notificaciones) {
    const badge = document.getElementById('notificationBadge');
    const count = document.getElementById('notificationCount');
    const list = document.getElementById('notificationList');
    const noNotif = document.getElementById('noNotifications');

    // Contar solo las no vistas para el badge
    const noVistas = notificaciones.filter(n => n.visto == 1);

    if (badge) {
        badge.textContent = noVistas.length;
        badge.style.display = noVistas.length > 0 ? 'flex' : 'none';
    }
    if (count) count.textContent = noVistas.length;
    if (!list) return;

    list.innerHTML = '';

    if (notificaciones.length === 0) {
        if (noNotif) {
            list.appendChild(noNotif);
            noNotif.style.display = 'block';
        }
        return;
    }

    if (noNotif) noNotif.style.display = 'none';

    notificaciones.forEach(notif => {
        const notifElement = document.createElement('a');
        notifElement.href = construirUrlNotificacion(notif.enlace, notif.id_notificaciones);
        notifElement.className = 'notif-link';
        notifElement.style.display = 'flex';
        notifElement.style.alignItems = 'center';
        notifElement.style.position = 'relative';

        // Resaltar las no vistas
        if (notif.visto == 1) {
            const isDarkMode = document.body.classList.contains('dark-mode');
            if (isDarkMode) {
                notifElement.style.background = 'linear-gradient(135deg, #3a2525 0%, #4a3030 100%)';
                notifElement.style.borderLeft = '4px solid #ff9800';
            } else {
                notifElement.style.background = 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)';
                notifElement.style.borderLeft = '4px solid #cc1d1d';
            }
        }

        // Marcar como vista y navegar al hacer clic en el elemento (no en el boton)
        notifElement.onclick = function(e) {
            if (notif.visto == 1) {
                e.preventDefault();
                marcarComoVista(notif.id_notificaciones, notif.enlace);
            }
        };

        const fecha = new Date(notif.fecha_notificacion);
        const ahora = new Date();
        const diffMs = ahora - fecha;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHoras = Math.floor(diffMins / 60);
        const diffDias = Math.floor(diffHoras / 24);

        let tiempoTexto = '';
        if (diffMins < 1) tiempoTexto = 'Ahora mismo';
        else if (diffMins < 60) tiempoTexto = `Hace ${diffMins} minuto${diffMins > 1 ? 's' : ''}`;
        else if (diffHoras < 24) tiempoTexto = `Hace ${diffHoras} hora${diffHoras > 1 ? 's' : ''}`;
        else tiempoTexto = `Hace ${diffDias} día${diffDias > 1 ? 's' : ''}`;

        // Icono según tipo
        const iconoTipo = {
            'stock': 'fa-boxes', 'pedido': 'fa-shopping-bag', 'compra': 'fa-shopping-cart',
            'produccion': 'fa-industry', 'entrega': 'fa-truck', 'pago': 'fa-dollar-sign',
            'usuario': 'fa-user', 'sistema': 'fa-cog', 'general': 'fa-bell'
        };
        const icono = iconoTipo[notif.tipo_notificacion] || 'fa-bell';

        notifElement.innerHTML = `
            <div class="notif-icon notif-primary" style="position:relative;flex-shrink:0;">
                <i class="fa ${icono}"></i>
                ${notif.visto == 1 ? '<span style="position:absolute;top:-4px;right:-4px;background:#ffc107;color:#333;border-radius:50%;width:14px;height:14px;font-size:8px;display:flex;align-items:center;justify-content:center;font-weight:bold;">!</span>' : ''}
            </div>
            <div class="notif-content" style="flex:1;min-width:0;">
                <span class="block" style="white-space:normal;word-break:break-word;">${notif.descripcion_notificacion}</span>
                <span class="time">${tiempoTexto}</span>
            </div>
        `;

        // Botón marcar como leída (solo para no vistas)
        if (notif.visto == 1) {
            const markBtn = document.createElement('button');
            markBtn.type = 'button';
            markBtn.title = 'Marcar como leída';
            markBtn.innerHTML = '<i class="fa fa-check"></i>';
            markBtn.style.cssText = 'flex-shrink:0;margin-left:6px;background:#28a745;color:white;border:none;border-radius:4px;padding:4px 7px;cursor:pointer;font-size:11px;';
            markBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                soloMarcarComoVista(notif.id_notificaciones);
            });
            notifElement.appendChild(markBtn);
        }

        list.appendChild(notifElement);
    });
}

function marcarComoVista(id, enlace) {
    fetch('index.php?url=notificaciones&action=marcar_vista', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            cargarNotificaciones();
            const url = construirUrlNotificacion(enlace, id);
            if (url && url !== '#') {
                window.location.href = url;
            }
        }
    })
    .catch(error => {
        console.error('Error al marcar como vista:', error);
    });
}

function getQueryParam(name) {
    const params = new URLSearchParams(window.location.search);
    return params.get(name);
}

function cargarAlertaNotificacion() {
    const notifId = getQueryParam('notif');
    if (!notifId) return;

    fetch('index.php?url=notificaciones&action=obtener&ID=' + encodeURIComponent(notifId))
        .then(response => response.json())
        .then(data => {
            if (data.status && data.data) {
                Swal.fire({
                title: 'Notificación',
                    html: `
                        <p>${data.data.descripcion_notificacion}</p>
                        ${data.data.enlace 
                            ? `<p><strong>Destino:</strong> <a href="${data.data.enlace}" class="swal2-styled" style="display:inline-block; text-decoration:none; background-color:#7066e0; padding: 6px 12px; color:white; border-radius:4px;">Visitar enlace</a></p>` 
                            : '<p><em>Sin enlace adjunto</em></p>'
                        }
                    `,
                    icon: 'info',
                    confirmButtonText: 'Entendido',
                    timer: 10000,
                    timerProgressBar: true
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar la alerta de notificación:', error);
        });
}
// Marca como leída sin navegar (para el botón ✓ individual)
function soloMarcarComoVista(id) {
    fetch('index.php?url=notificaciones&action=marcar_vista', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id
    })
    .then(response => response.json())
    .then(data => { if (data.status) cargarNotificaciones(); })
    .catch(error => console.error('Error:', error));
}

// Marca todas las notificaciones del usuario como leídas
function marcarTodasComoVistas() {
    fetch('index.php?url=notificaciones&action=marcar_todo_visto', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(response => response.json())
    .then(data => { if (data.status) cargarNotificaciones(); })
    .catch(error => console.error('Error:', error));
}

// ==============================================
// OTRAS FUNCIONES
// ==============================================

function toggleLanguage() {
    Swal.fire({
        icon: 'info',
        title: 'Selector de Idioma',
        text: 'Funcion en desarrollo. Idiomas disponibles: Español, English.',
        timer: 2000,
        showConfirmButton: false
    });
}

//===========================================================
// SIMULACIONES DE ROL Y VER COMO 
//==============================================================

function simularVista(id_rol, nombre_rol) {
    console.log('=== DIAGNÓSTICO JAVASCRIPT ===');
    console.log('Intentando simular rol - ID:', id_rol, 'Nombre:', nombre_rol);
    const isDark = document.body.classList.contains('dark-mode');
    const swalDark = isDark ? { background: '#1a1f2e', color: '#e7e9f0' } : {};

    // Cerrar el modal si está abierto
    const modal = document.getElementById('verComoModal');
    if (modal) {
        const bsModal = bootstrap.Modal.getInstance(modal);
        if (bsModal) {
            bsModal.hide();
        }
    }

    const formData = 'id_rol=' + id_rol + '&nombre_rol=' + encodeURIComponent(nombre_rol);
    console.log('Datos a enviar:', formData);

    // Llamar al endpoint PHP para simular el rol
    fetch('index.php?url=autenticator&action=simular_rol', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData
    })
    .then(response => {
        console.log('Respuesta del servidor - Status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
        if (data.status) {
            Swal.fire({
                icon: 'success',
                title: 'Vista simulada',
                text: data.msj,
                timer: 2000,
                showConfirmButton: false,
                ...swalDark
            }).then(() => {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else if (data.tiene_permiso_dashboard) {
                    location.reload();
                } else {
                    window.location.href = 'index.php?url=ecommerce';
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.msj,
                ...swalDark
            });
        }
    })
    .catch(error => {
        console.error('Error al simular rol:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al simular la vista: ' + error.message
        });
    });
}

function abrirModalVerComo() {
    const modal = document.getElementById('verComoModal');
    if (modal) {
        if (typeof bootstrap !== 'undefined') {
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        } else {
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
        }
    }
}

function restaurarRolOriginal() {
    const isDark = document.body.classList.contains('dark-mode');
    const swalDark = isDark ? { background: '#1a1f2e', color: '#e7e9f0' } : {};

    Swal.fire({
        title: '¿Volver a tu rol original?',
        text: 'Esto restaurará tu vista al rol original',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#cc1d1d',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, volver',
        cancelButtonText: 'Cancelar',
        ...swalDark
    }).then((result) => {
        if (result.isConfirmed) {
            // Llamar al endpoint PHP para restaurar el rol
            fetch('index.php?url=autenticator&action=restaurar_rol', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Rol restaurado',
                        text: data.msj,
                        timer: 1500,
                        showConfirmButton: false,
                        ...swalDark
                    }).then(() => {
                        // Recargar la página para aplicar los permisos originales
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.msj,
                        ...swalDark
                    });
                }
            })
            .catch(error => {
                console.error('Error al restaurar rol:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al restaurar el rol original'
                });
            });
        }
    });
}

function toggleSubmenu(event, submenuId) {
    event.stopPropagation();
    const submenu = document.getElementById(submenuId);
    if (!submenu) return;

    if (submenu.classList.contains('active')) {
        submenu.classList.add('closing');
        setTimeout(() => {
            submenu.classList.remove('active', 'closing');
        }, 250);
    } else {
        submenu.classList.add('active');
    }
}

function toggleTheme() {
    if (window.themeManager) {
        window.themeManager.toggle();
    } else {
        const isDark = !document.body.classList.contains('dark-mode');
        document.documentElement.classList.toggle('dark-mode', isDark);
        document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        document.body.classList.toggle('dark-mode', isDark);
        document.body.classList.toggle('clinic-dark', isDark);
        localStorage.setItem('natys_theme_mode', isDark ? 'dark' : 'light');
    }

    const isDarkMode = document.body.classList.contains('dark-mode');
    
    const themeBtn = document.querySelector('.theme-toggle-nav i');
    if (themeBtn) {
        themeBtn.className = isDarkMode ? 'fas fa-sun' : 'fas fa-moon';
    }
    
    const dropdownMenu = document.getElementById('cartDropdownMenu');
    if (dropdownMenu && dropdownMenu.classList.contains('show')) {
        mostrarCarritoEnHeader();
    }
    if (modalAbierto) {
        modificarContenidoModalSinCerrar();
    }
}

// Iniciar monitoreo de cambios en tiempo real
function iniciarMonitoreoCarrito() {
    if (carritoUpdateInterval) clearInterval(carritoUpdateInterval);
    
    carritoUpdateInterval = setInterval(() => {
        const carritoActualStorage = getCarrito();
        if (JSON.stringify(carritoActualStorage) !== JSON.stringify(carritoActual)) {
            carritoActual = carritoActualStorage;
            modificarContadorHeader();
            modificarDropdownSiVisible();
            if (modalAbierto) {
                modificarContenidoModalSinCerrar();
            }
        }
    }, 500);
}

function detenerMonitoreoCarrito() {
    if (carritoUpdateInterval) {
        clearInterval(carritoUpdateInterval);
        carritoUpdateInterval = null;
    }
}

// Agregar estilos adicionales para las animaciones del modal de vaciado
const styleNotificacion = document.createElement('style');
styleNotificacion.textContent = `
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .toast-notification-dinamica {
        backdrop-filter: blur(10px);
    }
    
    body.dark-mode .modal-content {
        background: #181d2d !important;
    }
    
    body.dark-mode .modal-footer {
        border-top-color: #2a3041 !important;
    }
    
    body.dark-mode .modal-body .text-muted {
        color: #9ca3af !important;
    }
    
    body.dark-mode .btn-outline-secondary {
        color: #e7e9f0;
        border-color: #4a5568;
    }
    
    body.dark-mode .btn-outline-secondary:hover {
        background: #2a3041;
        color: white;
    }
`;
document.head.appendChild(styleNotificacion);

// ==============================================
// INICIALIZACIÓN
// ==============================================

document.addEventListener('DOMContentLoaded', function() {
    if (usarCarritoDB()) {
        syncCarritoBD();
    } else {
        carritoActual = getCarrito();
    }
    modificarContadorHeader();
    iniciarMonitoreoCarrito();
    cargarNotificaciones();
    
    const cartDropdown = document.getElementById('cartDropdown');
    if (cartDropdown) {
        cartDropdown.addEventListener('click', function() {
            setTimeout(() => mostrarCarritoEnHeader(), 100);
        });
    }
    
    window.addEventListener('storage', function(e) {
        if (e.key === 'carrito_usuario') {
            const nuevoCarrito = JSON.parse(e.newValue) || [];
            carritoActual = nuevoCarrito;
            modificarContadorHeader();
            modificarDropdownSiVisible();
            if (modalAbierto) {
                modificarContenidoModalSinCerrar();
            }
        }
    });
    
    document.addEventListener('cartUpdated', function(e) {
        carritoActual = e.detail?.carrito || getCarrito();
        modificarContadorHeader();
        if (modalAbierto) {
            modificarContenidoModalSinCerrar();
        }
    });
    
    document.addEventListener('openCartModal', function() {
        abrirModalCarrito();
    });
    
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'class') {
                const dropdownMenu = document.getElementById('cartDropdownMenu');
                if (dropdownMenu && dropdownMenu.classList.contains('show')) {
                    mostrarCarritoEnHeader();
                }
            }
        });
    });
    observer.observe(document.body, { attributes: true });
});

document.addEventListener('click', function(e) {
    const submenus = document.querySelectorAll('.submenu-panel.active');
    submenus.forEach(function(submenu) {
        if (!submenu.contains(e.target) && !e.target.closest('.has-submenu')) {
            submenu.classList.add('closing');
            setTimeout(() => {
                submenu.classList.remove('active', 'closing');
            }, 250);
        }
    });
});

if (typeof $ !== 'undefined') {
    $(document).on('hidden.bs.dropdown', '.dropdown', function () {
        const submenus = document.querySelectorAll('.submenu-panel');
        submenus.forEach(function(submenu) {
            submenu.classList.remove('active', 'closing');
        });
    });
}

window.addEventListener('beforeunload', function() {
    detenerMonitoreoCarrito();
});

setInterval(cargarNotificaciones, 30000);

// Cargar alerta de contexto de notificación cuando se accede desde un enlace de notificación
document.addEventListener('DOMContentLoaded', function() {
    cargarAlertaNotificacion();
});