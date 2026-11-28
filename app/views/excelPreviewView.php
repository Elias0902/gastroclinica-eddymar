<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Vista Previa — <?php echo htmlspecialchars($_SESSION['excel_preview']['titulo']); ?></title>
    <!-- Aplicar tema antes del render para evitar flash -->
    <script>
        (function() {
            var theme = localStorage.getItem('natys_theme_mode') || 'light';
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.classList.add('dark-mode');
            }
        })();
    </script>
    <?php require_once 'components/links.php'; ?>
    <style>
        /* ── Modo claro ── */
        .preview-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 14px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .preview-toolbar h5 { margin:0; font-weight:700; color:#333; font-size:16px; }
        .preview-toolbar .badge-count {
            background: #cc1d1d; color:#fff;
            border-radius:20px; padding:2px 12px;
            font-size:12px; font-weight:700; margin-left:10px;
        }
        .preview-table-wrapper {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            overflow-x: auto;
        }
        .preview-table { width:100%; border-collapse:collapse; font-size:13px; }
        .preview-table thead tr { background:#cc1d1d; color:#fff; }
        .preview-table th { padding:12px 16px; text-align:left; font-weight:600; white-space:nowrap; }
        .preview-table td { padding:10px 16px; border-bottom:1px solid #f0f0f0; color:#444; }
        .preview-table tbody tr:hover { background:#fff5f5; }
        .preview-table tbody tr:last-child td { border-bottom:none; }

        /* ── Modo oscuro ── */
        .dark-mode .preview-toolbar {
            background: #1e2a35;
            border-color: #2d3d4e;
        }
        .dark-mode .preview-toolbar h5 { color: #e0e0e0; }
        .dark-mode .preview-table-wrapper {
            background: #1e2a35;
            box-shadow: 0 2px 8px rgba(0,0,0,.3);
        }
        .dark-mode .preview-table td {
            border-bottom-color: #2d3d4e;
            color: #cdd5df;
        }
        .dark-mode .preview-table tbody tr:hover { background: #25333f; }
    </style>
</head>
<body>
    <?php require_once 'components/menu.php'; ?>
    <?php require_once 'components/header.php'; ?>

    <div class="container-fluid px-4" style="padding-top: 120px;">
        <div class="page-inner">

            <!-- Breadcrumb -->
            <div class="page-header mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php?url=dashboard"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="index.php?url=reportes_generales">Reportes</a></li>
                        <li class="breadcrumb-item active">Vista Previa — <?php echo htmlspecialchars($_SESSION['excel_preview']['titulo']); ?></li>
                    </ol>
                </nav>
            </div>

            <!-- Toolbar -->
            <div class="preview-toolbar">
                <h5>
                    <i class="fas fa-table me-2" style="color:#cc1d1d;"></i>
                    Reporte de <?php echo htmlspecialchars($_SESSION['excel_preview']['titulo']); ?>
                    <span class="badge-count"><?php echo count($_SESSION['excel_preview']['filas']); ?> registros</span>
                </h5>
                <div style="display:flex;gap:10px;">
                    <a href="index.php?url=reportes&action=excel&tipo=<?php echo urlencode($_SESSION['excel_preview']['tipo']); ?>"
                       class="btn btn-success btn-sm">
                        <i class="fas fa-file-csv me-1"></i> Descargar CSV
                    </a>
                    <a href="javascript:window.close()" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-1"></i> Cerrar
                    </a>
                </div>
            </div>

            <!-- Tabla -->
            <div class="preview-table-wrapper">
                <table class="preview-table">
                    <thead>
                        <tr>
                            <?php foreach($_SESSION['excel_preview']['headers'] as $h): ?>
                                <th><?php echo htmlspecialchars($h); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($_SESSION['excel_preview']['filas'])): ?>
                            <tr>
                                <td colspan="<?php echo count($_SESSION['excel_preview']['headers']); ?>"
                                    style="text-align:center;padding:30px;color:#999;">
                                    No hay registros disponibles.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($_SESSION['excel_preview']['filas'] as $fila): ?>
                                <tr>
                                    <?php foreach($fila as $celda): ?>
                                        <td><?php echo htmlspecialchars((string)$celda); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <?php require_once 'components/footer.php'; ?>
    <?php require_once 'components/scripts.php'; ?>
    <?php unset($_SESSION['excel_preview']); ?>
</body>
</html>
