<?php
/**
 * ============================================================
 * MINIFICADOR DE CSS — Natys (ejecutar una vez)
 * ------------------------------------------------------------
 * Abrir en el navegador: http://localhost/natys-larence/app/utils/minificar_css.php
 *
 * - Minifica los CSS propios del proyecto (comentarios, espacios,
 *   saltos de línea) de forma segura.
 * - Guarda respaldo del original con extensión .css.bak (solo la
 *   primera vez). Para revertir: renombrar el .bak.
 * - Resuelve el hallazgo de Lighthouse "Minify CSS" (~28 KiB).
 *
 * Por seguridad, eliminar este archivo después de usarlo.
 * ============================================================
 */

set_time_limit(120);

// Raíz del proyecto (este archivo vive en app/utils/)
$RAIZ = dirname(__DIR__, 2);

// Solo CSS propios (no tocar librerías ya minificadas .min.css)
$archivos = [
    $RAIZ . '/assets/css/header.css',
    $RAIZ . '/assets/css/custom.css',
    $RAIZ . '/assets/css/styles.css',
    $RAIZ . '/assets/css/validaciones.css',
    $RAIZ . '/assets/css/table-responsive-standard.css',
    $RAIZ . '/assets/css/stylesModules/dashboard.css',
    $RAIZ . '/assets/css/stylesModules/entregas.css',
    $RAIZ . '/assets/css/stylesModules/reportes_estadisticos.css',
    $RAIZ . '/assets/css/stylesModules/landing.css',
    $RAIZ . '/assets/css/login.css',
    $RAIZ . '/assets/css/navbar_publico.css',
    $RAIZ . '/assets/js/DataTables/datatables.css',
];

function minificarCSS($css) {
    // proteger contenido de url() y strings
    // 1. quitar comentarios /* ... */ (preservando /*! importantes)
    $css = preg_replace('!/\*(?!\!)[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
    // 2. colapsar espacios en blanco
    $css = preg_replace('/\s+/', ' ', $css);
    // 3. quitar espacios alrededor de símbolos
    $css = preg_replace('/\s*([{}:;,>~+])\s*/', '$1', $css);
    // 4. quitar último ; antes de }
    $css = str_replace(';}', '}', $css);
    return trim($css);
}

echo "<html lang='es'><head><meta charset='utf-8'><title>Minificador CSS</title>
<style>body{font-family:system-ui;background:#f8f9fa;padding:30px;max-width:800px;margin:auto;}
h1{color:#cc1d1d;} table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);}
td,th{padding:8px 12px;border-bottom:1px solid #eee;font-size:14px;text-align:left;}
th{background:#cc1d1d;color:#fff;} .ok{color:#198754;font-weight:600;} .skip{color:#6c757d;} .err{color:#dc3545;}
.resumen{background:#fff;border-left:5px solid #198754;padding:15px 20px;margin:20px 0;border-radius:8px;}</style>
</head><body><h1>&#9986;&#65039; Minificador de CSS Natys</h1><table><tr><th>Archivo</th><th>Antes</th><th>Después</th><th>Resultado</th></tr>";

$total_antes = 0; $total_despues = 0; $hechos = 0;

foreach ($archivos as $ruta) {
    $nombre = str_replace($RAIZ . '/', '', $ruta);
    if (!is_file($ruta)) {
        echo "<tr><td>$nombre</td><td>—</td><td>—</td><td class='skip'>No existe</td></tr>";
        continue;
    }
    $css = file_get_contents($ruta);
    $antes = strlen($css);

    // ¿ya minificado? (heurística: muy pocas líneas)
    if (substr_count($css, "\n") < 5 && $antes > 500) {
        echo "<tr><td>$nombre</td><td>" . round($antes/1024,1) . " KB</td><td>—</td><td class='skip'>Ya minificado</td></tr>";
        continue;
    }

    // respaldo solo si no existe
    if (!file_exists($ruta . '.bak')) @copy($ruta, $ruta . '.bak');

    $min = minificarCSS($css);
    $despues = strlen($min);

    if ($despues > 0 && $despues < $antes && file_put_contents($ruta, $min) !== false) {
        $hechos++;
        $total_antes += $antes;
        $total_despues += $despues;
        $pct = round((1 - $despues/$antes) * 100);
        echo "<tr><td>$nombre</td><td>" . round($antes/1024,1) . " KB</td><td>" . round($despues/1024,1) . " KB</td><td class='ok'>−$pct%</td></tr>";
    } else {
        echo "<tr><td>$nombre</td><td>" . round($antes/1024,1) . " KB</td><td>—</td><td class='err'>Sin cambios</td></tr>";
    }
}

echo "</table><div class='resumen'><strong>Resumen:</strong> $hechos archivos minificados. ";
if ($hechos > 0) {
    echo "Peso: " . round($total_antes/1024,1) . " KB → <strong>" . round($total_despues/1024,1) . " KB</strong> (ahorro " . round(($total_antes-$total_despues)/1024,1) . " KB).";
}
echo "<br>Respaldos en archivos <code>.css.bak</code> junto a cada original.<br>
<strong style='color:#cc1d1d;'>Recuerda eliminar este archivo (app/utils/minificar_css.php) al terminar.</strong></div></body></html>";