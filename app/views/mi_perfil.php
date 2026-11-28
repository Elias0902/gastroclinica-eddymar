<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Larense C.A</title>
    <?php
    require_once 'components/links.php';
    ?>
    <link rel="stylesheet" href="assets/css/perfil.css">
</head>
<body>
    <?php
    require_once 'components/menu.php';
    require_once 'components/header.php';

    // Datos base
    $rol_usuario = $_SESSION['s_usuario']['id_rol_usuario'] ?? 0;
    $tiene_datos   = (!empty($datos_cliente) && is_array($datos_cliente)) || (!empty($cliente) && is_array($cliente));
    $tiene_credito = !empty($credito_info);

    // Ruta de la imagen de perfil
    $ruta_imagen = 'assets/img/perfiles/default.png';
    if (!empty($usuario['img_usuario'])) {
        $ruta_imagen = $usuario['img_usuario'];
        if (strpos($ruta_imagen, 'assets/') === 0) {
            $ruta_imagen = 'assets/' . substr($ruta_imagen, 7);
        }
        if (!file_exists($ruta_imagen)) {
            $ruta_imagen = 'assets/img/perfiles/default.png';
        }
    }
    $ruta_imagen_v = $ruta_imagen . '?v=' . time();
    ?>

    <!-- Espaciado superior para evitar choque con header -->
    <div style="padding-top: 60px;"></div>

    <div class="container-fluid px-4">
      <div class="page-inner">
        <div class="perfil-grid">

            <!-- ════════ MINI SIDEBAR ════════ -->
            <aside class="perfil-sidebar">

                <!-- Perfil compacto (horizontal) -->
                <div class="perfil-sidebar-head">
                    <div class="profile-avatar-container">
                        <img src="<?php echo $ruta_imagen_v; ?>"
                             alt="Foto de perfil"
                             class="perfil-avatar-sm"
                             id="imagenPerfil"
                             onclick="verImagenGrande(this.src)"
                             style="cursor: pointer;">
                        <div class="avatar-overlay" onclick="toggleAvatarOptions()">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div class="avatar-options" id="avatarOptions">
                            <div class="avatar-option" onclick="seleccionarImagen()">
                                <i class="fas fa-upload"></i>
                                <span>Cambiar imagen</span>
                            </div>
                            <?php if (!empty($usuario['img_usuario']) && $usuario['img_usuario'] != 'assets/img/perfiles/default.png'): ?>
                            <div class="avatar-option delete-option" onclick="eliminarImagen()">
                                <i class="fas fa-trash"></i>
                                <span>Eliminar imagen</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="perfil-id">
                        <?php if (isset($usuario) && is_array($usuario) && !empty($usuario)): ?>
                        <h2 class="perfil-name" title="<?php echo htmlspecialchars($usuario['nombre_usuario']); ?>"><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></h2>
                        <span class="profile-role"><?php echo htmlspecialchars($usuario['nombre_rol']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Navegación de secciones -->
                <nav class="perfil-nav" id="perfilNav">
                    <button type="button" class="perfil-nav-item active" data-target="panel-perfil">
                        <i class="fas fa-user"></i> <span>Mi Perfil</span>
                    </button>
                    <?php if ($tiene_datos): ?>
                    <button type="button" class="perfil-nav-item" data-target="panel-datos">
                        <i class="fas fa-id-card"></i> <span>Datos Personales</span>
                    </button>
                    <?php endif; ?>
                    <?php if ($tiene_credito): ?>
                    <button type="button" class="perfil-nav-item" data-target="panel-credito">
                        <i class="fas fa-coins"></i> <span>Cr&eacute;dito y Balance</span>
                    </button>
                    <?php endif; ?>
                    <button type="button" class="perfil-nav-item" data-target="panel-seguridad">
                        <i class="fas fa-shield-alt"></i> <span>Seguridad</span>
                    </button>
                </nav>

                <button id="iniciarTour" class="perfil-help-btn" title="Ayuda / Recorrido guiado">
                    <i class="fa fa-question"></i> <span>Ayuda</span>
                </button>
            </aside>

            <!-- ════════ PANELES DE CONTENIDO ════════ -->
            <section class="perfil-paneles">

                <!-- ─── Panel: Mi Perfil ─── -->
                <div class="perfil-panel profile-card active" id="panel-perfil">
                    <div class="security-card-header">
                        <div class="security-card-icon" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%);">
                            <i class="fas fa-user" style="color:#fff;"></i>
                        </div>
                        <div class="security-card-title">
                            <h3>Mi Perfil</h3>
                            <p>Informaci&oacute;n de tu cuenta</p>
                        </div>
                    </div>

                    <?php if (isset($usuario) && is_array($usuario) && !empty($usuario)): ?>
                    <div class="profile-body">
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-user"></i></div>
                            <div class="info-content">
                                <div class="info-label">Nombre de Usuario</div>
                                <div class="info-value"><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div class="info-content">
                                <div class="info-label">Correo Electronico</div>
                                <div class="info-value"><?php echo htmlspecialchars($usuario['email_usuario']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-id-badge"></i></div>
                            <div class="info-content">
                                <div class="info-label">Rol</div>
                                <div class="info-value"><?php echo htmlspecialchars($usuario['nombre_rol']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-clock"></i></div>
                            <div class="info-content">
                                <div class="info-label">Ultimo acceso</div>
                                <div class="info-value"><?php echo htmlspecialchars(date('Y-m-d h:i:s A', strtotime($usuario['fecha_bitacora']))); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="profile-body"><p class="text-muted">No hay registros.</p></div>
                    <?php endif; ?>

                    <div class="profile-actions">
                        <button class="btn btn-profile btn-password" onclick="abrirModalPassword()">
                            <i class="fas fa-lock"></i> Cambiar Contrase&ntilde;a
                        </button>
                        <button class="btn btn-profile btn-password" onclick="abrirModalEmail()">
                            <i class="fas fa-envelope"></i> Cambiar Correo
                        </button>
                        <?php if ($rol_usuario == 3): ?>
                            <a href="index.php?url=ecommerce" class="btn btn-profile btn-back">
                                <i class="fas fa-arrow-left"></i> Volver al Inicio
                            </a>
                        <?php else: ?>
                            <a href="index.php?url=dashboard" class="btn btn-profile btn-back">
                                <i class="fas fa-arrow-left"></i> Volver al Inicio
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ─── Panel: Datos Personales ─── -->
                <?php if ($tiene_datos): ?>
                <div class="perfil-panel profile-card" id="panel-datos">
                    <div class="security-card-header">
                        <div class="security-card-icon" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <i class="fas fa-user-tie" style="color:#fff;"></i>
                        </div>
                        <div class="security-card-title">
                            <h3>Datos Personales</h3>
                            <p>Informaci&oacute;n del cliente vinculado</p>
                        </div>
                    </div>

                    <?php if ($rol_usuario == 3 && !empty($cliente) && is_array($cliente)): ?>
                    <div class="security-list">
                        <div class="security-item">
                            <div class="security-item-icon email"><i class="fas fa-id-card"></i></div>
                            <div class="security-item-content">
                                <h4>Tipo de Identificacion</h4>
                                <p><?php echo htmlspecialchars($cliente['tipo_id'] ?? ''); ?></p>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon phone"><i class="fas fa-user"></i></div>
                            <div class="security-item-content">
                                <h4>Nombre del Cliente</h4>
                                <p><?php echo htmlspecialchars($cliente['nombre_cliente'] ?? ''); ?></p>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon email"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="security-item-content">
                                <h4>Direccion</h4>
                                <p><?php echo htmlspecialchars($cliente['direccion_cliente'] ?? ''); ?></p>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon phone"><i class="fas fa-phone"></i></div>
                            <div class="security-item-content">
                                <h4>Telefono</h4>
                                <p><?php echo htmlspecialchars($cliente['tlf_cliente'] ?? ''); ?></p>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon phone"><i class="fas fa-info-circle"></i></div>
                            <div class="security-item-content">
                                <h4>Estado</h4>
                                <p><?php echo htmlspecialchars($cliente['estado_cliente'] ?? ''); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php elseif (!empty($datos_cliente) && is_array($datos_cliente)): ?>
                    <div class="security-list">
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #6c757d 0%, #495057 100%);">
                                <i class="fas fa-id-card" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>RIF</h4>
                                <p><?php echo htmlspecialchars(($datos_cliente['tipo_id'] ?? '') . '-' . ($datos_cliente['id_cliente'] ?? '')); ?></p>
                            </div>
                            <div class="security-item-status status-verified"><i class="fas fa-check-circle"></i> VERIFICADO</div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%);">
                                <i class="fas fa-user" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>Nombre</h4>
                                <p><?php echo htmlspecialchars($datos_cliente['nombre_cliente'] ?? ''); ?></p>
                            </div>
                            <div class="security-item-status status-verified"><i class="fas fa-check-circle"></i> VERIFICADO</div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%);">
                                <i class="fas fa-map-marker-alt" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>Direcci&oacute;n</h4>
                                <p><?php echo htmlspecialchars($datos_cliente['direccion_cliente'] ?? 'No registrada'); ?></p>
                            </div>
                            <div class="security-item-status status-verified"><i class="fas fa-check-circle"></i> VERIFICADO</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- ─── Panel: Crédito y Balance ─── -->
                <?php if ($tiene_credito): ?>
                <div class="perfil-panel profile-card" id="panel-credito">
                    <div class="security-card-header">
                        <div class="security-card-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="fas fa-coins" style="color:#fff;"></i>
                        </div>
                        <div class="security-card-title">
                            <h3>Cr&eacute;dito y Balance</h3>
                            <p>Tu cr&eacute;dito asignado y saldo pendiente</p>
                        </div>
                    </div>
                    <div class="security-list">
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                <i class="fas fa-calendar-day" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>D&iacute;as de Cr&eacute;dito</h4>
                                <p><?php echo e((int)$credito_info['dias_credito']); ?> d&iacute;as<?php echo $credito_info['tipo'] ? ' &middot; ' . htmlspecialchars($credito_info['tipo']) : ''; ?></p>
                            </div>
                            <div class="security-item-status <?php echo $credito_info['dias_credito'] > 0 ? 'status-verified' : ''; ?>">
                                <?php if ($credito_info['dias_credito'] > 0): ?><i class="fas fa-check-circle"></i> ACTIVO<?php else: ?><i class="fas fa-times-circle"></i> SIN CR&Eacute;DITO<?php endif; ?>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                                <i class="fas fa-wallet" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>Balance (saldo pendiente)</h4>
                                <p>$<?php echo number_format($credito_info['saldo_pendiente'], 2); ?></p>
                            </div>
                            <div class="security-item-status <?php echo $credito_info['saldo_pendiente'] > 0 ? '' : 'status-verified'; ?>">
                                <?php echo $credito_info['saldo_pendiente'] > 0 ? '<i class=\'fas fa-clock\'></i> POR PAGAR' : '<i class=\'fas fa-check-circle\'></i> AL D&Iacute;A'; ?>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-item-icon" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                                <i class="fas fa-file-invoice-dollar" style="color:#fff;"></i>
                            </div>
                            <div class="security-item-content">
                                <h4>Cuentas a Cr&eacute;dito</h4>
                                <p><?php echo e((int)$credito_info['cuentas_activas']); ?> activa(s)<?php if ($credito_info['cuentas_vencidas'] > 0): ?> &middot; <strong style="color:#dc3545;"><?php echo e((int)$credito_info['cuentas_vencidas']); ?> vencida(s)</strong><?php endif; ?></p>
                            </div>
                            <div class="security-item-status <?php echo $credito_info['cuentas_vencidas'] > 0 ? '' : 'status-verified'; ?>">
                                <?php echo $credito_info['cuentas_vencidas'] > 0 ? '<i class=\'fas fa-exclamation-triangle\'></i> VENCIDAS' : '<i class=\'fas fa-check-circle\'></i> OK'; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ─── Panel: Seguridad ─── -->
                <div class="perfil-panel profile-card" id="panel-seguridad">
                    <div class="security-card-header">
                        <div class="security-card-icon" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <i class="fas fa-shield-alt" style="color:#fff;"></i>
                        </div>
                        <div class="security-card-title">
                            <h3>Seguridad</h3>
                            <p>Metodos de verificacion</p>
                        </div>
                    </div>
                    <div class="security-list">
                        <div class="security-item">
                            <div class="security-item-icon email"><i class="fas fa-envelope"></i></div>
                            <div class="security-item-content">
                                <h4>Email Verification</h4>
                                <?php if (isset($usuario) && is_array($usuario) && !empty($usuario)): ?>
                                <p><?php echo htmlspecialchars($usuario['email_usuario']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="security-item-status status-verified"><i class="fas fa-check-circle"></i> VERIFIED</div>
                        </div>
                        <div class="security-item security-item-disabled">
                            <div class="security-item-icon phone disabled"><i class="fas fa-mobile-alt"></i></div>
                            <div class="security-item-content">
                                <h4>Phone Verification <i class="fas fa-lock text-muted ms-1" style="font-size:0.7rem;"></i></h4>
                                <p>Vincula tu numero movil para mayor seguridad &mdash; <strong>Proximamente disponible</strong></p>
                            </div>
                            <div class="security-item-status status-coming-soon"><i class="fas fa-hourglass-half"></i> PROXIMAMENTE</div>
                        </div>
                        <div class="security-item security-item-disabled">
                            <div class="security-item-icon twofa disabled"><i class="fas fa-shield-alt"></i></div>
                            <div class="security-item-content">
                                <h4>Autenticacion en Dos Pasos (2FA) <i class="fas fa-lock text-muted ms-1" style="font-size:0.7rem;"></i></h4>
                                <p>Anade una capa extra de seguridad a tu cuenta &mdash; <strong>Proximamente disponible</strong></p>
                            </div>
                            <div class="security-item-status status-coming-soon"><i class="fas fa-hourglass-half"></i> PROXIMAMENTE</div>
                        </div>
                    </div>
                </div>

            </section>
        </div>
      </div>
    </div>

    <!-- Modal Cambiar Contraseña -->
    <div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-lock me-2"></i>Cambiar Contraseña
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formCambiarPassword">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contraseña Actual</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_actual" id="password_actual" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_actual')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nueva Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_nueva" id="password_nueva" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_nueva')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimo 6 caracteres, una mayuscula y un punto</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirmar Nueva Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_confirmar" id="password_confirmar" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmar')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cambiar Correo -->
    <div class="modal fade" id="modalEmail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-envelope me-2"></i>Cambiar Correo Electr&oacute;nico
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formCambiarEmail">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo Actual</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($usuario['email_usuario'] ?? ''); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nuevo Correo</label>
                            <input type="email" class="form-control" name="email_nuevo" id="email_nuevo" placeholder="usuario@correo.com" required>
                            <small class="text-muted">Este ser&aacute; tu nuevo correo para iniciar sesi&oacute;n</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Contrase&ntilde;a Actual</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password_actual" id="password_actual_email" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_actual_email')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Por seguridad, confirma tu contrase&ntilde;a</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-save">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ver Imagen Grande -->
    <div class="modal fade" id="modalImagenGrande" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-image me-2"></i>Foto de Perfil
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <img id="imagenGrande" src="" alt="Foto de perfil grande" class="rounded-circle mb-3" style="width: min(400px, 70vw); height: min(400px, 70vw); object-fit: cover; object-position: center;">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-primary" onclick="seleccionarImagen(); bootstrap.Modal.getInstance(document.getElementById('modalImagenGrande')).hide();">
                            <i class="fas fa-upload me-2"></i>Cambiar imagen
                        </button>
                        <?php
                        if (!empty($usuario['img_usuario']) && $usuario['img_usuario'] != 'assets/img/perfiles/default.png'):
                        ?>
                        <button type="button" class="btn btn-danger" onclick="eliminarImagen(); bootstrap.Modal.getInstance(document.getElementById('modalImagenGrande')).hide();">
                            <i class="fas fa-trash me-2"></i>Eliminar imagen
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Input oculto para seleccionar imagen -->
    <input type="file" id="inputImagen" accept="image/*" style="display: none;" onchange="subirImagen(this)">

    <!-- El footer debe ir DENTRO de .main-panel (scripts.php cierra ese div) -->
    <?php require_once 'components/footer.php'; ?>

    <?php require_once 'components/scripts.php'; ?>

    <script src="assets/js/ajax/mi_perfil_ajax.js"></script>

    <!-- Navegación por pestañas del perfil -->
    <script>
    (function () {
        const nav = document.getElementById('perfilNav');
        if (!nav) return;
        const botones = nav.querySelectorAll('.perfil-nav-item');
        const paneles = document.querySelectorAll('.perfil-paneles .perfil-panel');

        function activar(targetId) {
            if (!targetId || !document.getElementById(targetId)) return;
            botones.forEach(b => b.classList.toggle('active', b.dataset.target === targetId));
            paneles.forEach(p => p.classList.toggle('active', p.id === targetId));
        }

        botones.forEach(btn => {
            btn.addEventListener('click', function () {
                activar(this.dataset.target);
                try { history.replaceState(null, '', '#' + this.dataset.target); } catch (e) {}
            });
        });

        // Abrir la sección indicada por el hash (#panel-...) al cargar
        const hashInicial = (window.location.hash || '').replace('#', '');
        if (hashInicial) activar(hashInicial);

        // Cambiar de pestaña si el hash cambia (ej. clic desde el dropdown del header
        // estando ya en esta página)
        window.addEventListener('hashchange', function () {
            activar((window.location.hash || '').replace('#', ''));
        });
    })();
    </script>
</body>
</html>
