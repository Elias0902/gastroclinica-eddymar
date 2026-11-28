<?php $usuarioLogueadoCarrito = isset($_SESSION['s_usuario']); ?>
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white;">
                <h5 class="modal-title" id="cartModalLabel">
                    <i class="fas fa-shopping-cart me-2"></i>Mi Carrito de Compras
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cartModalBody">
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                    <h5>Tu carrito está vacío</h5>
                    <p class="text-muted">¡Agrega algunos productos para continuar!</p>
                </div>
            </div>
            <div class="modal-footer" id="cartModalFooter" style="display: none;"></div>
        </div>
    </div>
</div>
<script>window.usuarioLogueado = <?php echo $usuarioLogueadoCarrito ? 'true' : 'false'; ?>;</script>
