<?php /* Anti-caché: refuerza los headers no-store para el historial del navegador */ ?>
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />
    <script>
      // Si la página se restaura desde el bfcache (botón atrás/adelante), se
      // recarga para que el servidor reevalúe la sesión: si cerraste sesión te
      // manda al login, y si sigues logueado evita ver pantallas cacheadas raras.
      (function () {
        window.addEventListener('pageshow', function (e) {
          if (e.persisted) { window.location.reload(); }
        });
      })();
    </script>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link rel="stylesheet" href="assets/css/tablas-moviles.css" />
    <script src="assets/js/tablas-moviles.js" defer></script>
    <?php if (function_exists('csrfToken')): ?><meta name="csrf-token" content="<?= htmlspecialchars(csrfToken()) ?>" /><?php endif; ?>
    <?php /* Meta description global (SEO) — solo si la vista no define una propia */ ?>
    <meta name="description" content="Dra. Eddymar Pérez Martos. Ginecología y Obstetricia en Barquisimeto." />
    <link rel="icon" type="image/png" href="assets/img/gastroclinica/logo.png?v=1" />
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/gastroclinica/logo.png?v=1" />
    <link rel="apple-touch-icon" href="assets/img/gastroclinica/logo.png?v=1" />

    <!-- Preconnect a CDNs (performance) -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Font Awesome (diferido: no bloquea el primer render) -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      media="print" onload="this.media='all'"
    />
    <noscript>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    </noscript>

    <!-- Theme Critical Script - Previene parpadeo de modo claro (debe ser síncrono) -->
    <script src="assets/js/theme-critical.js?v=2"></script>

    <!-- Fuentes (siempre por HTTPS y diferidas; sin webfont.js: −13 KiB de JS) -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
          media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/fonts.min.css" media="print" onload="this.media='all'">
    <noscript>
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
      <link rel="stylesheet" href="assets/css/fonts.min.css">
    </noscript>

    <!-- CSS Files (críticos: layout y tema) -->
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap/css/bootstrap.min.css">
    <!-- CSS Personalizados -->
    <link rel="stylesheet" href="assets/css/custom.css?v=8" />

    <!-- CSS no críticos (diferidos: SweetAlert2, DataTables, demo, driver) -->
    <link href="assets/css/sweetalert2.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" type="text/css" href="assets/js/DataTables/datatables.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="assets/css/demo.css" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="assets/css/driver/driver.css?v=2" media="print" onload="this.media='all'" />
    <noscript>
      <link href="assets/css/sweetalert2.min.css" rel="stylesheet">
      <link rel="stylesheet" href="assets/js/DataTables/datatables.css">
      <link rel="stylesheet" href="assets/css/demo.css" />
      <link rel="stylesheet" href="assets/css/driver/driver.css?v=2" />
    </noscript>
