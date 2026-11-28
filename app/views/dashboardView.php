<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Larense CA Natys 2026</title>
    <?php
    require_once 'components/links.php';
    ?>
    <link rel="stylesheet" href="assets/css/stylesModules/dashboard.css" />
</head>
<body>
    <?php
    require_once 'components/menu.php';
    require_once 'components/header.php';
    ?>
    
    <main class="container">
        <div class="page-inner">
            <!-- Header Moderno -->
            <div class="page-header-modern">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1 class="fw-bold mb-2 h2">Dashboard</h1>
                        <p class="mb-0" style="opacity:.95;">Gestión integral de la empresa Larense C.A</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <button id="tour-btn-exportar" class="btn btn-light btn-modern" onclick="exportarReporteDashboard()">
                            <i class="fas fa-file-chart-line me-2"></i>Exportar Reporte
                        </button>
                        <button id="tour-btn-ayuda" onclick="iniciarTour()" class="btn btn-dark shadow-sm ms-2" style="border-radius: 50%; width: 42px; height: 42px;" title="Ayuda / Recorrido guiado"><i class="fa fa-question"></i></button>
                    </div>
                </div>
            </div>

            <?php
            // Helper para pintar la tendencia (flecha, color y valor) según los datos reales
            $renderTrend = function ($arr, $spanId) {
                $positivo = $arr['positivo'] ?? true;
                $neutro   = $arr['neutro'] ?? false;
                $cls   = $neutro ? 'trend-neutral' : ($positivo ? 'trend-up' : 'trend-down');
                $arrow = $neutro ? 'minus' : ($positivo ? 'up' : 'down');
                echo '<small class="' . $cls . '"><i class="fas fa-arrow-' . $arrow . ' me-1"></i><span id="' . $spanId . '">' . htmlspecialchars($arr['pct'] ?? '0%') . '</span> <span class="trend-caption">vs mes anterior</span></small>';
            };
            ?>

            <!-- Tarjetas de Estadísticas Modernas -->
            <div class="row mb-4" id="tour-tarjetas-stats">
                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card stat-card-1 stat-card-link" role="button" tabindex="0" onclick="location.href='index.php?url=clientes'" title="Ver clientes">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">Total Clientes</p>
                                    <div class="stat-number h3" id="visitantesTotales"><?php echo number_format($statTotalClientes); ?></div>
                                    <?php $renderTrend($trendClientesArr, 'trendVisitantes'); ?>
                                </div>
                                <div class="icon-big">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card stat-card-2 stat-card-link" role="button" tabindex="0" onclick="location.href='index.php?url=usuarios'" title="Ver usuarios">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">Total Usuarios</p>
                                    <div class="stat-number h3" id="suscriptores"><?php echo number_format($statTotalUsuarios); ?></div>
                                    <?php $renderTrend($trendUsuariosArr, 'trendSuscriptores'); ?>
                                </div>
                                <div class="icon-big">
                                    <i class="fas fa-user-check fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card stat-card-3 stat-card-link" role="button" tabindex="0" onclick="location.href='index.php?url=pagos'" title="Ver pagos">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">Ventas Totales</p>
                                    <div class="stat-number h3" id="ventasTotales">$<?php echo $statVentasTotalesFormato; ?></div>
                                    <?php $renderTrend($trendVentasArr, 'trendVentas'); ?>
                                </div>
                                <div class="icon-big">
                                    <i class="fas fa-shopping-cart fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 mb-3">
                    <div class="card stat-card-4 stat-card-link" role="button" tabindex="0" onclick="location.href='index.php?url=pedidos'" title="Ver pedidos">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="stat-label">Total Pedidos</p>
                                    <div class="stat-number h3" id="ordenesActivas"><?php echo number_format($statTotalPedidos); ?></div>
                                    <?php $renderTrend($trendPedidosArr, 'trendOrdenes'); ?>
                                </div>
                                <div class="icon-big">
                                    <i class="fas fa-clipboard-list fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gráficos y Usuarios -->
            <div class="row">
                <div class="col-md-8 mb-4">
                    <div class="card" id="tour-grafico">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="card-title fw-bold mb-1 h5">Estadísticas de Usuarios</h2>
                                    <p class="text-muted small mb-0">Evolución mensual de usuarios activos</p>
                                </div>
                                <div>
                                    <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteEstadisticasUsuarios()">
                                        <i class="fas fa-chart-bar me-1"></i>Ver Reporte
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="min-height: 375px">
                                <canvas id="pedidosMensualesChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card" id="tour-online">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="card-title fw-bold mb-1 h5">Usuarios en Línea</h2>
                                    <p class="text-muted small mb-0">Tiempo real <i class="fas fa-circle text-success" style="font-size: 8px; animation: pulse 2s infinite;"></i></p>
                                </div>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteUsuariosOnline()">
                                    <i class="fas fa-chart-pie me-1"></i>Ver Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <h1 class="fw-bold text-success display-3" id="usuariosOnline"><?php echo $statTotalUsuarios; ?></h1>
                                <p class="text-muted mb-3">Usuarios registrados en el sistema</p>
                            </div>
                            <?php
                            $rolIconos = [
                                'admin' => ['icon' => 'fa-user-shield', 'color' => 'danger'],
                                'vendedor' => ['icon' => 'fa-shopping-cart', 'color' => 'success'],
                                'repartidor' => ['icon' => 'fa-truck', 'color' => 'info'],
                            ];
                            foreach ($usuariosPorRol as $ur):
                                $rolKey = strtolower($ur['rol']);
                                $cfg = ['icon' => 'fa-user', 'color' => 'secondary'];
                                foreach ($rolIconos as $k => $v) { if (strpos($rolKey, $k) !== false) { $cfg = $v; break; } }
                            ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 rounded dash-role-row">
                                <div class="d-flex align-items-center">
                                    <div class="bg-<?php echo e($cfg['color']); ?> rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;">
                                        <i class="fas <?php echo $cfg['icon']; ?> text-white" style="font-size:.8rem;"></i>
                                    </div>
                                    <small class="fw-bold"><?php echo htmlspecialchars($ur['rol']); ?></small>
                                </div>
                                <span class="badge bg-<?php echo e($cfg['color']); ?>"><?php echo e($ur['total']); ?></span>
                            </div>
                            <?php endforeach; ?>
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Actualizado: <span id="lastUpdate"><?php echo date('H:i:s'); ?></span>
                                    <i id="dashRefreshSpinner" class="fas fa-sync-alt ms-1" style="display:none;" title="Actualizando..."></i>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 4 Cards del mismo tamaño -->
            <div class="row" id="tour-cards">
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Categorías de Clientes</h2>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteCategoriasClientes()">
                                    <i class="fas fa-chart-bar me-1"></i>Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                            // Calcular total de clientes para el porcentaje
                            $totalClientes = 0;
                            foreach ($categoriasOrdenadas as $cat) {
                                $totalClientes += intval($cat['total_clientes'] ?? 0);
                            }
                            $totalClientes = max($totalClientes, 1);

                            foreach ($categoriasOrdenadas as $categoria):
                                $color = $categoria['color_config']['color'] ?? '#6c757d';
                                $bg = $categoria['color_config']['bg'] ?? '#6c757d';
                                $cantidad = intval($categoria['total_clientes'] ?? 0);
                                $porcentaje = round(($cantidad / $totalClientes) * 100);
                                $nombre = htmlspecialchars($categoria['categoria'] ?? 'Sin nombre');
                                // Texto negro o blanco según luminosidad del fondo (contraste accesible)
                                $hex = ltrim($bg, '#');
                                if (strlen($hex) === 3) { $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2]; }
                                $lum = (0.299 * hexdec(substr($hex, 0, 2))
                                      + 0.587 * hexdec(substr($hex, 2, 2))
                                      + 0.114 * hexdec(substr($hex, 4, 2))) / 255;
                                $textColor = ($lum > 0.55) ? '#000' : '#fff';
                            ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold" style="color: <?php echo $color; ?>;"><?php echo $nombre; ?></span>
                                    <span class="badge" style="background-color: <?php echo $bg; ?>; color: <?php echo $textColor; ?>;"><?php echo $cantidad; ?></span>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar" style="width: <?php echo $porcentaje; ?>%; background-color: <?php echo $bg; ?>"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Galleta Más Vendida</h2>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteGalletaMasVendida()">
                                    <i class="fas fa-chart-bar me-1"></i>Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <?php
                                $imagenGalleta = $galletaTop['imagen'] ?? null;
                                $nombreGalleta = htmlspecialchars($galletaTop['nombre'] ?? 'Sin datos');
                                $categoriaGalleta = htmlspecialchars($galletaTop['categoria'] ?? '-');
                                ?>
                                <?php if ($imagenGalleta): ?>
                                    <img src="app/utils/thumb.php?src=<?php echo urlencode($imagenGalleta); ?>&w=160" alt="<?php echo $nombreGalleta; ?>" class="mb-3" loading="lazy" decoding="async" width="80" height="80" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);" onerror="this.onerror=null;this.parentNode.innerHTML='<i class=\'fas fa-cookie-bite fa-3x text-warning mb-3\'></i>'">
                                <?php else: ?>
                                    <i class="fas fa-cookie-bite fa-3x text-warning mb-3"></i>
                                <?php endif; ?>
                                <h3 class="fw-bold h4"><?php echo $nombreGalleta; ?></h3>
                                <p class="text-muted small"><?php echo $categoriaGalleta; ?></p>
                            </div>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="fw-bold text-success h5"><?php echo number_format($galletaTop['unidades'] ?? 0); ?></div>
                                    <small class="text-muted">Unidades</small>
                                </div>
                                <div class="col-6">
                                    <div class="fw-bold text-primary h5">$<?php echo $galletaTop['ingresos'] ?? '0.00'; ?></div>
                                    <small class="text-muted">Ingresos</small>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="badge bg-success"><?php echo $galletaTop['variacion'] ?? '+0%'; ?> vs mes anterior</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Roles y Permisos</h2>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteRolesPermisos()">
                                    <i class="fas fa-chart-bar me-1"></i>Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 pb-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h3 class="mb-0 fw-bold h6">Administrador</h3>
                                        <small class="text-muted">Control Total</small>
                                    </div>
                                    <i class="fas fa-user-shield text-danger"></i>
                                </div>
                            </div>
                            <div class="mb-3 pb-2 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h3 class="mb-0 fw-bold h6">Vendedor</h3>
                                        <small class="text-muted">Ventas y Pagos</small>
                                    </div>
                                    <i class="fas fa-shopping-cart text-success"></i>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h3 class="mb-0 fw-bold h6">Repartidor</h3>
                                        <small class="text-muted">Entrega</small>
                                    </div>
                                    <i class="fas fa-truck text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Ventas por Categoría</h2>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteVentasCategorias()">
                                    <i class="fas fa-chart-bar me-1"></i>Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                            $bsColors = ['warning', 'primary', 'success', 'info', 'danger', 'secondary'];
                            if (!empty($ventasPorCategoria)):
                                $maxVentas = max(array_column($ventasPorCategoria, 'total'));
                                $maxVentas = max($maxVentas, 1);
                                foreach ($ventasPorCategoria as $idx => $vc):
                                    $color = $bsColors[$idx % count($bsColors)];
                                    $pct = round(($vc['total'] / $maxVentas) * 100);
                            ?>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-<?php echo $color; ?>"><?php echo htmlspecialchars($vc['categoria']); ?></span>
                                    <span class="badge bg-<?php echo $color; ?>"><?php echo number_format($vc['total']); ?></span>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-<?php echo $color; ?>" style="width: <?php echo $pct; ?>%"></div>
                                </div>
                            </div>
                            <?php endforeach; else: ?>
                            <div class="text-center text-muted py-3">
                                <small>Sin ventas registradas</small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mapa y Distribución -->
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="card" id="tour-mapa">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="card-title fw-bold mb-1 h5">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        Pedidos por Dirección
                                    </h2>
                                    <p class="text-muted small mb-0">Top direcciones de entrega registradas</p>
                                </div>

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table table-modern align-middle">
                                            <thead class="table-head-soft">
                                                <tr>
                                                    <th style="border-top: none;">Dirección de Entrega</th>
                                                    <th class="text-end" style="border-top: none;">Pedidos</th>
                                                    <th class="text-end" style="border-top: none;">%</th>
                                                    <th style="width:120px; border-top: none;"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $bsColsDist = ['primary','success','info','warning','danger','secondary','dark'];
                                                $totalPedDir = array_sum(array_column($pedidosPorDireccion, 'total'));
                                                $totalPedDir = max($totalPedDir, 1);
                                                if (!empty($pedidosPorDireccion)):
                                                    foreach ($pedidosPorDireccion as $idx => $pd):
                                                        if ($idx >= 6) break;
                                                        $pct = round(($pd['total'] / $totalPedDir) * 100, 1);
                                                        $col = $bsColsDist[$idx % count($bsColsDist)];
                                                ?>
                                                <tr>
                                                    <td><span class="dir-cell" title="<?php echo htmlspecialchars($pd['direccion']); ?>"><?php echo htmlspecialchars($pd['direccion']); ?></span></td>
                                                    <td class="text-end fw-bold"><?php echo e($pd['total']); ?></td>
                                                    <td class="text-end text-muted"><?php echo $pct; ?>%</td>
                                                    <td><div class="progress" style="height:8px;"><div class="progress-bar bg-<?php echo $col; ?>" style="width:<?php echo $pct; ?>%"></div></div></td>
                                                </tr>
                                                <?php endforeach; else: ?>
                                                <tr><td colspan="4" class="text-center text-muted py-3">Sin entregas registradas</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php if (count($pedidosPorDireccion) > 6): ?>
                                    <div class="text-center mt-2">
                                        <button class="btn btn-sm btn-outline-danger px-3" data-bs-toggle="modal" data-bs-target="#modalTodasDirecciones">
                                            <i class="fas fa-list me-1"></i>Ver todas (<?php echo count($pedidosPorDireccion); ?>)
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <div id="barquisimetoMap" class="map-frame"></div>
                                    <div class="text-center mt-3">
                                        <button class="btn btn-sm btn-outline-primary px-3" onclick="resetMap()">
                                            <i class="fas fa-sync-alt me-1"></i>Restablecer Vista
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal: Todas las direcciones -->
            <?php if (!empty($pedidosPorDireccion) && count($pedidosPorDireccion) > 6): ?>
            <style>
                .dir-cell { display:block; max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
                .modal-dir th { background:#f8f9fa; font-size:0.85rem; text-transform:uppercase; letter-spacing:0.5px; color:#6c757d; border-bottom:2px solid #dee2e6; }
                .modal-dir td { vertical-align:middle; }
                .modal-dir .progress { height:8px; border-radius:4px; background:#e9ecef; }
                .modal-dir .progress-bar { border-radius:4px; }
            </style>
            <div class="modal fade" id="modalTodasDirecciones" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content" style="border-radius:12px;">
                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%); color: white; border-radius:12px 12px 0 0;">
                            <h5 class="modal-title" id="modalTodasDireccionesLabel">
                                <i class="fas fa-map-marker-alt me-2"></i>Todas las Direcciones de Entrega
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div class="table-responsive">
                                <table class="table modal-dir mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-3" style="width:50px;">#</th>
                                            <th>Dirección de Entrega</th>
                                            <th class="text-end">Pedidos</th>
                                            <th class="text-end">%</th>
                                            <th style="width:140px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pedidosPorDireccion as $idx => $pd):
                                            $pct = round(($pd['total'] / $totalPedDir) * 100, 1);
                                            $col = $bsColsDist[$idx % count($bsColsDist)];
                                        ?>
                                        <tr>
                                            <td class="text-muted ps-3"><?php echo $idx + 1; ?></td>
                                            <td><span class="dir-cell" style="max-width:300px;" title="<?php echo htmlspecialchars($pd['direccion']); ?>"><?php echo htmlspecialchars($pd['direccion']); ?></span></td>
                                            <td class="text-end fw-bold"><?php echo e($pd['total']); ?></td>
                                            <td class="text-end text-muted"><?php echo $pct; ?>%</td>
                                            <td><div class="progress"><div class="progress-bar bg-<?php echo $col; ?>" style="width:<?php echo $pct; ?>%"></div></div></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top:1px solid #eee;">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Nuevos Clientes y Transacciones -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card" id="tour-nuevos-clientes">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Nuevos Clientes</h2>
                                <a href="index.php?url=clientes" class="btn btn-sm btn-outline-primary btn-modern">
                                    <i class="fas fa-users me-1"></i>Ver clientes
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <?php if (!empty($ultimosClientes)): ?>
                                <?php $contador = 0; foreach ($ultimosClientes as $cliente): $contador++; $esNuevo = ($contador === 1); ?>
                                    <?php
                                    $nombre = htmlspecialchars($cliente['nombre_cliente'] ?? 'Sin nombre');
                                    $tipoCliente = htmlspecialchars($cliente['nombre_tipo_cliente'] ?? 'Cliente');
                                    $imagen = $cliente['img_cliente'] ?? null;
                                    $iniciales = '';
                                    $nombreParts = explode(' ', $nombre);
                                    foreach ($nombreParts as $part) {
                                        if (!empty($part)) { $iniciales .= strtoupper(substr($part, 0, 1)); if (strlen($iniciales) >= 2) break; }
                                    }
                                    if (strlen($iniciales) < 1) $iniciales = 'CL';
                                    ?>
                                <div class="d-flex align-items-center p-2 mb-2" style="background: <?php echo $esNuevo ? '#e8f4fd' : '#f8f9fa'; ?>; border-radius: 10px; border-left: <?php echo $esNuevo ? '3px solid #177dff' : '3px solid transparent'; ?>;">
                                    <?php if ($imagen): ?>
                                        <img src="app/utils/thumb.php?src=<?php echo urlencode($imagen); ?>&w=80" alt="<?php echo $nombre; ?>" loading="lazy" decoding="async" width="40" height="40" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; margin-right: 12px;" onerror="this.onerror=null;this.style.display='none';this.insertAdjacentHTML('afterend','<div class=&quot;d-flex align-items-center justify-content-center fw-bold&quot; style=&quot;width:40px;height:40px;border-radius:8px;background:#6c757d;color:#fff;font-size:0.85rem;margin-right:12px;&quot;><?php echo $iniciales; ?></div>')">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; border-radius: 8px; background: #6c757d; color: #fff; font-size: 0.85rem; margin-right: 12px;"><?php echo $iniciales; ?></div>
                                    <?php endif; ?>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center">
                                            <?php if ($esNuevo): ?>
                                            <span class="badge bg-primary me-2" style="font-size: 0.6rem;">NUEVO</span>
                                            <?php endif; ?>
                                            <span class="fw-bold" style="font-size: 0.9rem;"><?php echo $nombre; ?></span>
                                        </div>
                                        <small class="text-muted"><?php echo $tipoCliente; ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-3"><small>No hay clientes registrados</small></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 mb-4">
                    <div class="card" id="tour-transacciones">
                        <div class="card-header bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2 class="card-title fw-bold mb-0 h5">Historial de Transacciones</h2>
                                <button class="btn btn-sm btn-outline-danger btn-modern" onclick="reporteTransacciones()">
                                    <i class="fas fa-chart-bar me-1"></i>Ver Reporte
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-modern mb-0">
                                    <thead>
                                        <tr>
                                            <th>Número de Pago</th>
                                            <th class="text-end">Fecha y Hora</th>
                                            <th class="text-end">Monto</th>
                                            <th class="text-end">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($pagosRecientes)):
                                            $contadorPago = 0;
                                            foreach ($pagosRecientes as $pago):
                                                if ($contadorPago >= 6) break;
                                                $contadorPago++;
                                                $estado = $pago['nombre_estado'] ?? 'Completado';
                                                $esCompletado = stripos($estado, 'completado') !== false || stripos($estado, 'aprobado') !== false;
                                                $estadoClass = $esCompletado ? 'status-completed' : 'status-pending';
                                                $icono = $esCompletado ? 'fa-check-circle text-success' : 'fa-clock text-warning';
                                                $idPago = $pago['id_pago'] ?? $pago['pago'] ?? 'N/A';
                                                $monto = $pago['monto_pago'] ?? $pago['Monto'] ?? '0.00';
                                                $fecha = $pago['fecha_pago'] ?? $pago['fecha'] ?? '';
                                                $fechaFmt = $fecha ? date('d M Y, g:ia', strtotime($fecha)) : '—';
                                        ?>
                                        <tr>
                                            <th><i class="fas <?php echo $icono; ?> me-2"></i>Pago #<?php echo htmlspecialchars($idPago); ?></th>
                                            <td class="text-end"><?php echo $fechaFmt; ?></td>
                                            <td class="text-end fw-bold">$<?php echo number_format(floatval($monto), 2); ?></td>
                                            <td class="text-end"><span class="status-badge <?php echo $estadoClass; ?>"><?php echo htmlspecialchars($estado); ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                        <?php else: ?>
                                        <tr><td colspan="4" class="text-center text-muted py-3">Sin transacciones registradas</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php if (!empty($pagosRecientes)): ?>
                            <div class="text-center py-2">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTodasTransacciones">
                                    <i class="fas fa-list me-1"></i>Ver todas (<?php echo count($pagosRecientes); ?>)
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal: Todas las transacciones -->
            <?php if (!empty($pagosRecientes)): ?>
            <div class="modal fade" id="modalTodasTransacciones" tabindex="-1" aria-labelledby="modalTodasTransaccionesLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header" style="background: linear-gradient(135deg, #cc1d1d 0%, #8b1515 100%); color: white;">
                            <h2 class="modal-title h5" id="modalTodasTransaccionesLabel">
                                <i class="fas fa-receipt me-2"></i>Historial de Transacciones
                            </h2>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Número de Pago</th>
                                            <th class="text-end">Fecha y Hora</th>
                                            <th class="text-end">Monto</th>
                                            <th class="text-end">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $numPago = 0; foreach ($pagosRecientes as $pago):
                                            $numPago++;
                                            $estado = $pago['nombre_estado'] ?? 'Completado';
                                            $esCompletado = stripos($estado, 'completado') !== false || stripos($estado, 'aprobado') !== false;
                                            $estadoClass = $esCompletado ? 'status-completed' : 'status-pending';
                                            $icono = $esCompletado ? 'fa-check-circle text-success' : 'fa-clock text-warning';
                                            $idPago = $pago['id_pago'] ?? $pago['pago'] ?? 'N/A';
                                            $monto = $pago['monto_pago'] ?? $pago['Monto'] ?? '0.00';
                                            $fecha = $pago['fecha_pago'] ?? $pago['fecha'] ?? '';
                                            $fechaFmt = $fecha ? date('d M Y, g:ia', strtotime($fecha)) : '—';
                                        ?>
                                        <tr>
                                            <td class="text-muted"><?php echo $numPago; ?></td>
                                            <td><i class="fas <?php echo $icono; ?> me-2"></i>Pago #<?php echo htmlspecialchars($idPago); ?></td>
                                            <td class="text-end"><?php echo $fechaFmt; ?></td>
                                            <td class="text-end fw-bold">$<?php echo number_format(floatval($monto), 2); ?></td>
                                            <td class="text-end"><span class="status-badge <?php echo $estadoClass; ?>"><?php echo htmlspecialchars($estado); ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="api/DolarApi.js"></script>
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jsvectormap/world.js eliminados: no se usan en el dashboard (ahorro 132 KiB) -->
    <script src="assets/js/sweetalert2.min.js"></script>

    <!-- el arhovo de la ayuda interactiva el tour-->    
    <script src="assets/js/driver/tour_dashboard.js"></script>


    <!-- Inactivity Timer Config -->
    <?php require_once __DIR__ . '/../../config/timeout.php'; printInactivityTimerScript(); ?>

     <!-- Notificaciones -->
    <script src="assets/js/notificacionGlobal.js"></script>

    
    <script src="assets/js/kaiadmin.min.js"></script>
    <script src="assets/js/setting-demo.js" defer></script>
    <script src="assets/js/demo.js" defer></script>
    
    <!-- Theme Manager (IMPORTANTE: para el modo oscuro; defer porque theme-critical ya evita el parpadeo) -->
    <script src="assets/js/theme-manager.js?v=2" defer></script>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS (defer: no bloquea el parseo de la página) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
    <!-- Leaflet Heat Plugin -->
    <script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js" defer></script>
    
    <script>
        $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
        });
        
        // Mapa Interactivo con direcciones reales de pedidos
        var map;
        var heatmapLayer;
        var heatData = [];

        // Direcciones reales desde la BD
        var direccionesPedidos = <?php echo json_encode($pedidosPorDireccion); ?>;
        var coloresMap = ['#4285F4','#34A853','#FBBC05','#17A2B8','#DC3545','#6C757D','#28A745'];

        function initMap() {
            var barquisimetoCenter = [10.0667, -69.3333];
            map = L.map('barquisimetoMap').setView(barquisimetoCenter, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors | Larense C.A',
                maxZoom: 18,
            }).addTo(map);

            if (direccionesPedidos.length === 0) return;

            // Geocodificar cada dirección única con Nominatim (con delay para respetar rate limit)
            direccionesPedidos.forEach(function(item, idx) {
                setTimeout(function() {
                    var query = encodeURIComponent(item.direccion + ', Barquisimeto, Lara, Venezuela');
                    fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + query + '&limit=1')
                        .then(r => r.json())
                        .then(function(data) {
                            if (!data || data.length === 0) return;
                            var lat = parseFloat(data[0].lat);
                            var lon = parseFloat(data[0].lon);
                            var color = coloresMap[idx % coloresMap.length];

                            var customIcon = L.divIcon({
                                className: 'custom-marker',
                                html: `<div style="background-color:${color};color:white;border-radius:50%;width:30px;height:30px;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:12px;border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,.3);">${item.total}</div>`,
                                iconSize: [30, 30], iconAnchor: [15, 15]
                            });

                            var marker = L.marker([lat, lon], {icon: customIcon}).addTo(map);
                            marker.bindPopup(`
                                <div style="text-align:center;min-width:160px;">
                                    <h6 style="margin:0;color:${color};font-weight:bold;">${item.direccion}</h6>
                                    <p style="margin:5px 0;">Pedidos: <strong>${item.total}</strong></p>
                                </div>
                            `);
                            heatData.push([lat, lon, 0.8]);
                        })
                        .catch(function(){});
                }, idx * 1100); // 1.1s entre cada request a Nominatim
            });

            heatmapLayer = L.heatLayer(heatData, {
                radius: 25, blur: 15, maxZoom: 17,
                gradient: {0.0:'blue', 0.5:'yellow', 1.0:'red'}
            });
        }
        
        function resetMap() {
            if (map) {
                map.setView([10.0667, -69.3333], 12);
            }
        }
        
        var heatmapVisible = false;
        function toggleHeatmap() {
            if (!map || !heatmapLayer) return;
            if (heatmapVisible) {
                map.removeLayer(heatmapLayer);
                heatmapVisible = false;
            } else {
                heatmapLayer.addTo(map);
                heatmapVisible = true;
            }
        }
        
        function animateNumber(elementId, start, end, duration, prefix = '', suffix = '') {
            const element = document.getElementById(elementId);
            if (!element) return;
            const range = end - start;
            const increment = range / (duration / 16);
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                    current = end;
                    clearInterval(timer);
                }
                element.textContent = prefix + Math.floor(current).toLocaleString() + suffix;
                element.classList.add('updating');
                setTimeout(() => element.classList.remove('updating'), 500);
            }, 16);
        }
        
        function updateDynamicData() {
            const visitantesActuales = parseInt(document.getElementById('visitantesTotales')?.textContent.replace(/,/g, '') || '1294');
            const nuevosVisitantes = visitantesActuales + Math.floor(Math.random() * 10) - 3;
            animateNumber('visitantesTotales', visitantesActuales, nuevosVisitantes, 1000);
            
            const trendVisitantes = (Math.random() * 20 - 5).toFixed(1);
            const trendElement = document.getElementById('trendVisitantes');
            if (trendElement) {
                trendElement.textContent = (trendVisitantes > 0 ? '+' : '') + trendVisitantes + '%';
                trendElement.className = trendVisitantes > 0 ? 'trend-up' : 'trend-down';
            }
            
            const suscriptoresActuales = parseInt(document.getElementById('suscriptores')?.textContent.replace(/,/g, '') || '1303');
            const nuevosSuscriptores = suscriptoresActuales + Math.floor(Math.random() * 5) - 2;
            animateNumber('suscriptores', suscriptoresActuales, nuevosSuscriptores, 1000);
            
            const ventasActuales = parseInt(document.getElementById('ventasTotales')?.textContent.replace(/[$,]/g, '') || '1345');
            const nuevasVentas = ventasActuales + Math.floor(Math.random() * 100) - 30;
            animateNumber('ventasTotales', ventasActuales, nuevasVentas, 1000, '$');
            
            const ordenesActuales = parseInt(document.getElementById('ordenesActivas')?.textContent.replace(/,/g, '') || '576');
            const nuevasOrdenes = ordenesActuales + Math.floor(Math.random() * 8) - 4;
            animateNumber('ordenesActivas', ordenesActuales, nuevasOrdenes, 1000);
            
            const usuariosActuales = parseInt(document.getElementById('usuariosOnline')?.textContent || '17');
            const nuevosUsuarios = Math.max(5, usuariosActuales + Math.floor(Math.random() * 6) - 3);
            animateNumber('usuariosOnline', usuariosActuales, nuevosUsuarios, 800);
        }
        
        function updateLastUpdate() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-VE', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            });
            const lastUpdateSpan = document.getElementById('lastUpdate');
            if (lastUpdateSpan) {
                lastUpdateSpan.textContent = timeString;
            }
        }
        
        function showDynamicNotification() {
            const notifications = [
                { type: 'success', icon: 'fa-shopping-cart', message: 'Nueva venta realizada' },
                { type: 'info', icon: 'fa-user-plus', message: 'Nuevo usuario registrado' },
                { type: 'warning', icon: 'fa-exclamation-triangle', message: 'Stock bajo en productos' },
                { type: 'success', icon: 'fa-check-circle', message: 'Pedido completado' },
                { type: 'info', icon: 'fa-chart-line', message: 'Meta de ventas alcanzada' }
            ];
            
            const notification = notifications[Math.floor(Math.random() * notifications.length)];
            
            const notificationEl = document.createElement('div');
            notificationEl.className = `alert alert-${notification.type} alert-dismissible fade show position-fixed`; 
            notificationEl.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; animation: slideInRight 0.3s ease-out;';
            notificationEl.innerHTML = `
                <i class="fas ${notification.icon} me-2"></i>
                <strong>Notificación:</strong> ${notification.message}
                <small class="d-block mt-1">${new Date().toLocaleTimeString('es-VE')}</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notificationEl);
            
            setTimeout(() => {
                if (notificationEl.parentNode) {
                    notificationEl.remove();
                }
            }, 5000);
        }
        
        // Función para cargar estadísticas del dashboard vía AJAX
        function cargarEstadisticasDashboard(auto = false) {
            // Muestra el indicador de actualización
            const spinner = document.getElementById('dashRefreshSpinner');
            if (spinner) { spinner.style.display = 'inline-block'; spinner.classList.add('fa-spin'); }

            $.ajax({
                url: 'index.php?url=dashboard&ajax=estadisticas',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status && response.data) {
                        const data = response.data;

                        // modificar tarjetas principales
                        modificarTarjetaEstadistica('visitantesTotales', data.visitantes_totales, '', '');
                        modificarTarjetaEstadistica('suscriptores', data.suscriptores, '', '');
                        modificarTarjetaEstadistica('ventasTotales', data.ventas_totales, '$', '');
                        modificarTarjetaEstadistica('ordenesActivas', data.ordenes_activas, '', '');

                        // modificar tendencias
                        modificarTendencia('trendVisitantes', data.trend_visitantes);
                        modificarTendencia('trendSuscriptores', data.trend_suscriptores);
                        modificarTendencia('trendVentas', data.trend_ventas);
                        modificarTendencia('trendOrdenes', data.trend_ordenes);

                        // modificar usuarios online
                        modificarTarjetaEstadistica('usuariosOnline', data.suscriptores, '', '');

                        // modificar sección de roles y permisos (si la función existe)
                        if (typeof modificarRolesPermisos === 'function') {
                            modificarRolesPermisos(data.total_admins, data.total_repartidores, data.total_vendedores);
                        }

                        // Tabla de distribución ya viene del PHP server-side, no se actualiza vía AJAX

                        // modificar tabla de transacciones
                        modificarTablaTransacciones(data.pagos_recientes);

                        // Marca la hora de la última actualización
                        updateLastUpdate();
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error al cargar estadísticas:', error);
                },
                complete: function() {
                    if (spinner) {
                        setTimeout(function() {
                            spinner.classList.remove('fa-spin');
                            spinner.style.display = 'none';
                        }, 500);
                    }
                }
            });
        }

        function modificarTarjetaEstadistica(elementId, valor, prefijo, sufijo) {
            const elemento = document.getElementById(elementId);
            if (elemento) {
                const nuevo = prefijo + valor + sufijo;
                // Si cambió el valor, resalta brevemente la tarjeta
                if (elemento.textContent !== nuevo) {
                    elemento.textContent = nuevo;
                    elemento.classList.add('stat-updated');
                    setTimeout(() => elemento.classList.remove('stat-updated'), 900);
                }
            }
        }

        function modificarTendencia(elementId, valor) {
            const elemento = document.getElementById(elementId);
            if (elemento) {
                const txt = (valor || '0%').trim();
                const esNegativo = txt.startsWith('-');
                const esNeutro = txt === '0%';
                const cls = esNeutro ? 'trend-neutral' : (esNegativo ? 'trend-down' : 'trend-up');
                const arrow = esNeutro ? 'minus' : (esNegativo ? 'down' : 'up');
                elemento.parentElement.className = cls;
                elemento.parentElement.innerHTML = `<i class="fas fa-arrow-${arrow} me-1"></i><span id="${elementId}">${txt}</span> <span class="trend-caption">vs mes anterior</span>`;
            }
        }
        
        function modificarTablaDistribucion(entregasPorZona, totalEntregas) {
            // Buscar la tabla de distribución geográfica
            const cards = document.querySelectorAll('.card');
            let tbody = null;
            
            cards.forEach(card => {
                const title = card.querySelector('h5');
                if (title && title.textContent.includes('Distribución Geográfica')) {
                    tbody = card.querySelector('.table-modern tbody');
                }
            });
            
            if (!tbody || !entregasPorZona || Object.keys(entregasPorZona).length === 0) return;
            
            const colores = ['primary', 'success', 'info', 'warning', 'danger', 'secondary', 'dark'];
            let html = '';
            let colorIndex = 0;
            
            Object.entries(entregasPorZona).forEach(([zona, cantidad]) => {
                const porcentaje = totalEntregas > 0 ? ((cantidad / totalEntregas) * 100).toFixed(1) : 0;
                const color = colores[colorIndex % colores.length];
                
                html += `
                    <tr>
                        <td>${zona}</td>
                        <td class="text-end fw-bold">${cantidad}</td>
                        <td class="text-end">${porcentaje}%</td>
                        <td class="text-end">
                            <div class="progress">
                                <div class="progress-bar bg-${color}" style="width: ${porcentaje}%"></div>
                            </div>
                        </td>
                    </tr>
                `;
                colorIndex++;
            });
            
            tbody.innerHTML = html;
        }
        
        function modificarMapaConDatosReales(entregasPorZona) {
            if (!entregasPorZona || Object.keys(entregasPorZona).length === 0) return;
            
            const coordenadasZonas = {
                'El Cují': [10.0833, -69.3167],
                'Santa Rosa': [10.0667, -69.3333],
                'Juan de Villegas': [10.0500, -69.3500],
                'Concepción': [10.0800, -69.3200],
                'Unión': [10.0700, -69.3400],
                'Tamaca': [10.0900, -69.3100],
                'Agua Viva': [10.1000, -69.3000],
                'Otra': [10.0667, -69.3333]
            };
            
            const coloresZonas = {
                'El Cují': '#4285F4',
                'Santa Rosa': '#34A853',
                'Juan de Villegas': '#FBBC05',
                'Concepción': '#17A2B8',
                'Unión': '#DC3545',
                'Tamaca': '#6C757D',
                'Agua Viva': '#28A745',
                'Otra': '#999999'
            };
            
            // Limpiar marcadores existentes
            if (typeof map !== 'undefined' && map) {
                map.eachLayer(function(layer) {
                    if (layer instanceof L.Marker || layer instanceof L.Circle) {
                        map.removeLayer(layer);
                    }
                });
                
                // Agregar nuevos marcadores con datos reales
                let totalEntregas = Object.values(entregasPorZona).reduce((a, b) => a + b, 0);
                
                Object.entries(entregasPorZona).forEach(([zona, cantidad]) => {
                    const coords = coordenadasZonas[zona] || coordenadasZonas['Otra'];
                    const color = coloresZonas[zona] || coloresZonas['Otra'];
                    
                    const customIcon = L.divIcon({
                        className: 'custom-marker',
                        html: `<div style="background-color: ${color}; color: white; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.3);">${cantidad}</div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });
                    
                    const marker = L.marker(coords, {icon: customIcon}).addTo(map);
                    
                    const porcentaje = totalEntregas > 0 ? ((cantidad / totalEntregas) * 100).toFixed(1) : 0;
                    marker.bindPopup(`
                        <div style="text-align: center; min-width: 150px;">
                            <h6 style="margin: 0; color: ${color}; font-weight: bold;">${zona}</h6>
                            <p style="margin: 5px 0; font-size: 14px;">Entregas: <strong>${cantidad}</strong></p>
                            <small style="color: #666;">${porcentaje}% del total</small>
                        </div>
                    `);
                    
                    // Agregar círculo de cobertura
                    L.circle(coords, {
                        color: color,
                        fillColor: color,
                        fillOpacity: 0.1,
                        radius: cantidad * 10
                    }).addTo(map);
                });
            }
        }
        
        function modificarTablaTransacciones(pagosRecientes) {
            // Buscar la tarjeta de historial de transacciones
            const cards = document.querySelectorAll('.card');
            let tbody = null;
            
            cards.forEach(card => {
                const title = card.querySelector('h5');
                if (title && title.textContent.includes('Historial de Transacciones')) {
                    tbody = card.querySelector('tbody');
                }
            });
            
            if (!tbody || !pagosRecientes || pagosRecientes.length === 0) return;
            
            let html = '';
            pagosRecientes.forEach(pago => {
                const fecha = new Date(pago.fecha_pago || pago.fecha || 'now');
                const fechaFormateada = fecha.toLocaleDateString('es-VE', { 
                    day: '2-digit', 
                    month: 'short', 
                    year: 'numeric' 
                }) + ', ' + fecha.toLocaleTimeString('es-VE', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
                
                const estado = pago.nombre_estado || 'Completado';
                const estadoClass = estado.toLowerCase() === 'completado' ? 'status-completed' : 'status-pending';
                
                html += `
                    <tr>
                        <th><i class="fas fa-${estado.toLowerCase() === 'completado' ? 'check-circle text-success' : 'clock text-warning'} me-2"></i>Payment #${pago.pago || pago.Pago || 'N/A'}</th>
                        <td class="text-end">${fechaFormateada}</td>
                        <td class="text-end fw-bold">$${pago.monto_pago || pago.Monto || '0.00'}</td>
                        <td class="text-end"><span class="status-badge ${estadoClass}">${estado}</span></td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar estadísticas reales del dashboard
            cargarEstadisticasDashboard();

            // Inicializar el mapa SOLO cuando sea visible (performance:
            // evita geocodificar con Nominatim durante la carga inicial)
            var mapaEl = document.getElementById('barquisimetoMap');
            var mapaIniciado = false;
            function iniciarMapaSeguro() {
                if (mapaIniciado) return;
                if (typeof L === 'undefined') { setTimeout(iniciarMapaSeguro, 300); return; }
                mapaIniciado = true;
                initMap();
            }
            if (mapaEl && 'IntersectionObserver' in window) {
                var mapObserver = new IntersectionObserver(function(entries) {
                    if (entries[0].isIntersecting) {
                        iniciarMapaSeguro();
                        mapObserver.disconnect();
                    }
                }, { rootMargin: '200px' });
                mapObserver.observe(mapaEl);
            } else if (mapaEl) {
                setTimeout(iniciarMapaSeguro, 1500);
            }
            
            updateLastUpdate();

            // Auto-actualización en tiempo real (cada 30s), con datos reales del backend.
            // Se pausa cuando la pestaña no está visible para no gastar recursos.
            var dashRefreshMs = 30000;
            var dashRefreshTimer = setInterval(function() {
                if (!document.hidden) {
                    cargarEstadisticasDashboard(true);
                }
            }, dashRefreshMs);

            // Al volver a la pestaña, refresca de inmediato
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    cargarEstadisticasDashboard(true);
                }
            });

            document.querySelectorAll('.stat-card-1, .stat-card-2, .stat-card-3, .stat-card-4').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Inicializar gráfico de estadísticas (con soporte de modo claro/oscuro)
            var ctxPedidos = document.getElementById('pedidosMensualesChart')?.getContext('2d');
            if (ctxPedidos) {
                var pedidosPorMes = <?php echo json_encode(array_values($pedidosPorMes)); ?>;
                var c = dashChartColors();
                window.dashChart = new Chart(ctxPedidos, {
                    type: 'line',
                    data: {
                        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                        datasets: [{
                            label: 'Pedidos por mes',
                            data: pedidosPorMes,
                            borderColor: '#cc1d1d',
                            backgroundColor: 'rgba(204, 29, 29, 0.12)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#cc1d1d',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: { color: c.text, font: { size: 13 } }
                            },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, color: c.ticks },
                                grid: { color: c.grid }
                            },
                            x: {
                                ticks: { color: c.ticks },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }
        });

        // Devuelve los colores del gráfico según el tema activo (claro/oscuro)
        function dashChartColors() {
            const dark = document.body.classList.contains('dark-mode') ||
                         document.documentElement.classList.contains('dark-mode');
            return dark
                ? { text: '#e7e9f0', ticks: '#9ca3af', grid: 'rgba(255,255,255,0.08)' }
                : { text: '#555555', ticks: '#888888', grid: 'rgba(0,0,0,0.05)' };
        }

        // Actualiza los colores del gráfico cuando cambia el tema.
        // El theme-manager llama a updateChartsTheme() automáticamente.
        function updateChartsTheme() {
            if (!window.dashChart) return;
            const c = dashChartColors();
            const ch = window.dashChart;
            ch.options.plugins.legend.labels.color = c.text;
            ch.options.scales.y.ticks.color = c.ticks;
            ch.options.scales.y.grid.color = c.grid;
            ch.options.scales.x.ticks.color = c.ticks;
            ch.update('none');
        }

        // Respaldo: también reacciona al evento themeChanged que dispara el theme-manager
        window.addEventListener('themeChanged', updateChartsTheme);
        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);
    </script>

<!-- Librerías PDF: carga perezosa tras load (solo se usan al exportar reportes) -->
<script>
(function () {
    var libsPdfCargadas = false;
    function cargarLibsPDF() {
        if (libsPdfCargadas) return;
        libsPdfCargadas = true;
        ['https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js',
         'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'].forEach(function (src) {
            var s = document.createElement('script');
            s.src = src;
            document.head.appendChild(s);
        });
    }
    window.addEventListener('load', function () {
        if ('requestIdleCallback' in window) {
            requestIdleCallback(cargarLibsPDF, { timeout: 5000 });
        } else {
            setTimeout(cargarLibsPDF, 2000);
        }
    });
})();
</script>

<!-- Reportes individuales del Dashboard -->
<script src="assets/js/dashboard_reportes.js" defer></script>

<!-- Ayuda interactiva (recorrido guiado): librería driver.js + tour del dashboard -->
<script src="assets/js/driver/driver.js" defer></script>
<script src="assets/js/driver/tour_dashboard.js" defer></script>

<script>
// ── Datos PHP serializados para el reporte ───────────────────────────────────
const _dashData = {
    totalClientes:       <?php echo (int)$statTotalClientes; ?>,
    totalUsuarios:       <?php echo (int)$statTotalUsuarios; ?>,
    ventasTotales:       <?php echo (float)$statVentasTotales; ?>,
    totalPedidos:        <?php echo (int)$statTotalPedidos; ?>,
    pedidosPorMes:       <?php echo json_encode(array_values($pedidosPorMes)); ?>,
    pedidosPorDir:       <?php echo json_encode(array_slice($pedidosPorDireccion, 0, 8)); ?>,
    ventasCat:           <?php echo json_encode(array_slice($ventasPorCategoria, 0, 6)); ?>,
    usuariosPorRol:      <?php echo json_encode($usuariosPorRol); ?>,
    categoriasClientes:  <?php echo json_encode($categoriasOrdenadas ?? []); ?>,
    galletaTop:          <?php echo json_encode($galletaTop ?? []); ?>,
    pagosRecientes:      <?php echo json_encode($pagosRecientes ?? []); ?>
};

const _meses = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];

// ── Genera conclusiones automáticas ─────────────────────────────────────────
function generarConclusiones(d) {
    const c = [];

    // Mes pico
    const maxPedidos = Math.max(...d.pedidosPorMes);
    const mesPico    = _meses[d.pedidosPorMes.indexOf(maxPedidos)];
    if (maxPedidos > 0)
        c.push(`📈 El mes con mayor volumen de pedidos fue <strong>${mesPico}</strong> con <strong>${maxPedidos} pedidos</strong>, representando el pico de actividad del año.`);

    // Dirección top
    if (d.pedidosPorDir.length > 0) {
        const topDir = d.pedidosPorDir[0];
        const pct = d.totalPedidos > 0 ? ((topDir.total / d.totalPedidos) * 100).toFixed(1) : 0;
        c.push(`📍 La dirección de entrega más frecuente es <strong>"${topDir.direccion}"</strong> con ${topDir.total} pedidos (${pct}% del total), lo que sugiere concentración de clientes en esa zona.`);
    }

    // Relación pedidos/clientes
    if (d.totalClientes > 0) {
        const ratio = (d.totalPedidos / d.totalClientes).toFixed(1);
        c.push(`🛒 Con <strong>${d.totalPedidos} pedidos</strong> y <strong>${d.totalClientes} clientes</strong>, el promedio es de <strong>${ratio} pedidos por cliente</strong>.`);
    }

    // Ventas
    const ticketProm = d.totalPedidos > 0 ? (d.ventasTotales / d.totalPedidos).toFixed(2) : 0;
    c.push(`💰 Las ventas totales acumuladas son <strong>$${d.ventasTotales.toFixed(2)}</strong> con un ticket promedio de <strong>$${ticketProm}</strong> por pedido.`);

    // Categoría top
    if (d.ventasCat.length > 0)
        c.push(`🏆 La categoría con más ventas es <strong>${d.ventasCat[0].categoria}</strong> con ${d.ventasCat[0].total} unidades vendidas.`);

    // Meses sin actividad
    const mesesSinPedidos = d.pedidosPorMes.filter(v => v === 0).length;
    if (mesesSinPedidos > 0)
        c.push(`⚠️ Se detectaron <strong>${mesesSinPedidos} meses sin pedidos registrados</strong>. Se recomienda revisar estrategias comerciales en esos periodos.`);

    return c;
}

// ── Función principal de exportación ────────────────────────────────────────
async function exportarReporteDashboard() {

    const btn = document.querySelector('[onclick="exportarReporteDashboard()"]');
    const textoOrig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generando...';
    btn.disabled = true;

    try {
        const d = _dashData;
        const conclusiones = generarConclusiones(d);
        const fechaHoy = new Date().toLocaleDateString('es-VE', { year:'numeric', month:'long', day:'numeric' });

        // ── Construir el div temporal ────────────────────────────────────────
        const tmpDiv = document.createElement('div');
        tmpDiv.style.cssText = 'position:absolute;top:-9999px;left:-9999px;background:#fff;width:210mm;font-family:Arial,Helvetica,sans-serif;';

        // Header corporativo
        tmpDiv.innerHTML = `
        <div style="background:linear-gradient(135deg,#cc1d1d,#8b1515);color:white;padding:18px 24px;display:flex;justify-content:space-between;align-items:center;">
            <div style="display:flex;align-items:center;gap:14px;">
                <div style="font-size:32px;font-weight:900;letter-spacing:-1px;">N</div>
                <div>
                    <div style="font-size:17px;font-weight:bold;">La Larense de Alimentos C.A.</div>
                    <div style="font-size:11px;opacity:.85;">Natys · Sistema de Gestión</div>
                </div>
            </div>
            <div style="text-align:right;font-size:10px;opacity:.9;">
                <div>RIF: J-12345678-0</div>
                <div>Barquisimeto, Estado Lara</div>
            </div>
        </div>

        <!-- Título -->
        <div style="text-align:center;padding:20px 24px 10px;">
            <h2 style="color:#2c3e50;font-size:20px;margin:0 0 6px;">Reporte Estadístico del Dashboard</h2>
            <p style="color:#7f8c8d;font-size:12px;margin:0;">${fechaHoy}</p>
            <div style="width:50px;height:3px;background:#cc1d1d;margin:10px auto 0;"></div>
        </div>

        <!-- KPIs -->
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;padding:16px 24px;">
            <div style="background:#f8f9fa;border-radius:10px;padding:14px;text-align:center;border-top:3px solid #cc1d1d;">
                <div style="font-size:22px;font-weight:bold;color:#cc1d1d;">${d.totalClientes}</div>
                <div style="font-size:11px;color:#666;margin-top:4px;">Total Clientes</div>
            </div>
            <div style="background:#f8f9fa;border-radius:10px;padding:14px;text-align:center;border-top:3px solid #17a2b8;">
                <div style="font-size:22px;font-weight:bold;color:#17a2b8;">${d.totalUsuarios}</div>
                <div style="font-size:11px;color:#666;margin-top:4px;">Total Usuarios</div>
            </div>
            <div style="background:#f8f9fa;border-radius:10px;padding:14px;text-align:center;border-top:3px solid #28a745;">
                <div style="font-size:22px;font-weight:bold;color:#28a745;">$${d.ventasTotales.toFixed(2)}</div>
                <div style="font-size:11px;color:#666;margin-top:4px;">Ventas Totales</div>
            </div>
            <div style="background:#f8f9fa;border-radius:10px;padding:14px;text-align:center;border-top:3px solid #ffc107;">
                <div style="font-size:22px;font-weight:bold;color:#e0a800;">${d.totalPedidos}</div>
                <div style="font-size:11px;color:#666;margin-top:4px;">Total Pedidos</div>
            </div>
        </div>

        <!-- Pedidos por mes -->
        <div style="padding:0 24px 16px;">
            <h3 style="font-size:14px;color:#2c3e50;border-bottom:2px solid #eee;padding-bottom:6px;margin-bottom:10px;">Pedidos por Mes</h3>
            <div style="display:grid;grid-template-columns:repeat(12,1fr);gap:4px;align-items:flex-end;height:70px;">
                ${d.pedidosPorMes.map((v,i) => {
                    const max = Math.max(...d.pedidosPorMes, 1);
                    const h   = Math.round((v / max) * 60);
                    return `<div style="display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:70px;">
                        <div style="font-size:8px;color:#888;margin-bottom:2px;">${v||''}</div>
                        <div style="width:100%;background:${v===max?'#cc1d1d':'#e8eaed'};border-radius:3px 3px 0 0;height:${h||4}px;"></div>
                        <div style="font-size:7px;color:#999;margin-top:3px;">${_meses[i]}</div>
                    </div>`;
                }).join('')}
            </div>
        </div>

        <!-- Top Direcciones -->
        <div style="padding:0 24px 16px;">
            <h3 style="font-size:14px;color:#2c3e50;border-bottom:2px solid #eee;padding-bottom:6px;margin-bottom:10px;">Top Direcciones de Entrega</h3>
            <table style="width:100%;border-collapse:collapse;font-size:11px;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:6px 8px;text-align:left;color:#555;">#</th>
                        <th style="padding:6px 8px;text-align:left;color:#555;">Dirección</th>
                        <th style="padding:6px 8px;text-align:center;color:#555;">Pedidos</th>
                        <th style="padding:6px 8px;text-align:center;color:#555;">%</th>
                    </tr>
                </thead>
                <tbody>
                    ${d.pedidosPorDir.map((pd,i) => {
                        const pct = d.totalPedidos > 0 ? ((pd.total/d.totalPedidos)*100).toFixed(1) : 0;
                        return `<tr style="border-bottom:1px solid #f0f0f0;">
                            <td style="padding:5px 8px;color:#999;">${i+1}</td>
                            <td style="padding:5px 8px;color:#333;">${pd.direccion}</td>
                            <td style="padding:5px 8px;text-align:center;font-weight:bold;color:#cc1d1d;">${pd.total}</td>
                            <td style="padding:5px 8px;text-align:center;color:#666;">${pct}%</td>
                        </tr>`;
                    }).join('')}
                </tbody>
            </table>
        </div>

        <!-- Conclusiones -->
        <div style="padding:0 24px 20px;">
            <h3 style="font-size:14px;color:#2c3e50;border-bottom:2px solid #cc1d1d;padding-bottom:6px;margin-bottom:12px;">Conclusiones y Análisis</h3>
            <div style="background:#fff8f8;border-left:4px solid #cc1d1d;border-radius:0 8px 8px 0;padding:14px 16px;">
                ${conclusiones.map(c => `<p style="font-size:11px;color:#444;margin:0 0 8px;line-height:1.6;">${c}</p>`).join('')}
            </div>
        </div>

        <!-- Footer -->
        <div style="background:#f8f9fa;border-top:2px solid #cc1d1d;padding:10px 24px;font-size:9px;color:#888;display:flex;justify-content:space-between;">
            <span>📅 Generado: ${new Date().toLocaleString()}</span>
            <span>🏢 La Larense de Alimentos C.A. — Natys</span>
            <span>📄 Documento confidencial</span>
        </div>`;

        document.body.appendChild(tmpDiv);

        await new Promise(r => setTimeout(r, 400));

        const canvas = await html2canvas(tmpDiv, {
            scale: 2,
            backgroundColor: '#ffffff',
            logging: false,
            useCORS: true
        });

        document.body.removeChild(tmpDiv);

        const imgData  = canvas.toDataURL('image/png');
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({ orientation:'p', unit:'mm', format:'a4' });

        const pdfW  = 190;
        const pdfH  = (canvas.height * pdfW) / canvas.width;
        const pageH = 277;
        let y = 10, rem = pdfH;

        pdf.addImage(imgData, 'PNG', 10, y, pdfW, pdfH);
        rem -= pageH;
        while (rem > 0) {
            pdf.addPage();
            y = 10 - (pdfH - rem);
            pdf.addImage(imgData, 'PNG', 10, y, pdfW, pdfH);
            rem -= pageH;
        }

        const fecha = new Date().toISOString().slice(0,10);
        pdf.save(`dashboard_reporte_${fecha}.pdf`);

        mostrarNotificacion('Reporte generado correctamente', 'success');

    } catch (err) {
        console.error(err);
        mostrarNotificacion('Error al generar el reporte: ' + err.message, 'error');
    } finally {
        btn.innerHTML = textoOrig;
        btn.disabled = false;
    }
}
</script>
</body>
</html>