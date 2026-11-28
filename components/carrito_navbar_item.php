<?php
$usuarioLogueadoCarrito = isset($_SESSION['s_usuario']);
?>
<li class="nav-item dropdown carrito-nav-item">
    <a class="nav-link dropdown-toggle cart-icon-publico position-relative" href="#" id="cartDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Mi carrito">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge-publico" id="headerCartCount">0</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end cart-dropdown cart-dropdown-publico animated fadeIn" aria-labelledby="cartDropdown" id="cartDropdownMenu">
        <li>
            <div class="cart-header cart-header-publico">
                <span><i class="fas fa-shopping-cart me-2"></i>Mi Carrito</span>
                <button type="button" class="btn-vaciar btn-vaciar-publico" onclick="vaciarCarritoHeader()">
                    <i class="fas fa-trash-alt me-1"></i>Vaciar
                </button>
            </div>
        </li>
        <li>
            <div class="cart-items cart-items-publico" id="cartItemsList">
                <div class="cart-empty-publico">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Tu carrito está vacío</p>
                    <small>¡Agrega algunos productos!</small>
                </div>
            </div>
        </li>
        <li>
            <div style="padding: 8px 12px;">
                <a href="index.php?url=carrito" class="btn-cart-checkout btn-cart-checkout-publico" style="display:block;text-align:center;text-decoration:none;">
                    <i class="fas fa-shopping-bag me-2"></i>Ver carrito
                </a>
            </div>
        </li>
        <li>
            <div class="cart-footer cart-footer-publico" id="cartFooter" style="display: none;">
                <div class="cart-total cart-total-publico">
                    <span>Total:</span>
                    <span id="headerCartTotal">$0.00</span>
                </div>
            </div>
        </li>
    </ul>
</li>
