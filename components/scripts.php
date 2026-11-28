<!-- End Custom template -->
    </div>

    <?php require_once __DIR__ . '/../config/timeout.php'; ?>

    <!-- Theme Manager Global (defer: theme-critical ya evita el parpadeo) -->
    <script src="assets/js/theme-manager.js?v=2" defer></script>

    <!-- API DOLLAR -->
    <script src="api/DolarApi.js"></script>

    <!-- core componetns -->
    <script src="components/scripts.js"></script>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    
    <!-- Inicialización explícita de dropdowns -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar todos los dropdowns de Bootstrap
        var dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
        dropdowns.forEach(function(dropdown) {
            new bootstrap.Dropdown(dropdown);
        });
    });
    </script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

       <!-- Chart JS (la versión UMD se carga abajo: plugin/chart.js/chart.min.js) -->
    <script src="assets/js/charts/charts.js"></script>
    <!-- Exportación PDF (diferidos: solo se usan al exportar) -->
    <script src="assets/js/charts/html2canvas.min.js" defer></script>
    <script src="assets/js/charts/jspdf.umd.min.js" defer></script>
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline (diferido: solo gráficas demo del dashboard) -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js" defer></script>

    <!-- Chart Circle (diferido) -->
    <script src="assets/js/plugin/chart-circle/circles.min.js" defer></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify (diferido) -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js" defer></script>

    <!-- jQuery Vector Maps (solo si existe el mapa en la página) -->
    <script>
    if (document.getElementById('world-map') || document.querySelector('.jvectormap-container')) {
        ['assets/js/plugin/jsvectormap/jsvectormap.min.js', 'assets/js/plugin/jsvectormap/world.js'].forEach(function(src) {
            var s = document.createElement('script'); s.src = src; document.head.appendChild(s);
        });
    }
    </script>

    <!-- Sweet Alert -->
    <script src="assets/js/sweetalert2.min.js"></script>

    <!-- Notificaciones -->
    <script src="assets/js/notificacionGlobal.js"></script>

   <!-- DRIVER JS (diferido: tours guiados) -->
    <script src="assets/js/driver/driver.js" defer></script>

    <!-- Inactivity Timer Config -->
    <?php printInactivityTimerScript(); ?>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods (solo dashboard) -->
    <script>
    if (document.getElementById('lineChart')) {
        var demoScript = document.createElement('script');
        demoScript.src = 'assets/js/setting-demo.js';
        document.head.appendChild(demoScript);

        var demo2Script = document.createElement('script');
        demo2Script.src = 'assets/js/demo.js?v=2';
        demo2Script.onload = function() {
            if (typeof $ !== 'undefined' && $.fn.sparkline) {
                $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
                    type: "line", height: "70", width: "100%", lineWidth: "2",
                    lineColor: "#177dff", fillColor: "rgba(23, 125, 255, 0.14)"
                });
                $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
                    type: "line", height: "70", width: "100%", lineWidth: "2",
                    lineColor: "#f3545d", fillColor: "rgba(243, 84, 93, .14)"
                });
                $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
                    type: "line", height: "70", width: "100%", lineWidth: "2",
                    lineColor: "#ffa534", fillColor: "rgba(255, 165, 52, .14)"
                });
            }
        };
        document.head.appendChild(demo2Script);
    }
    </script>

   <script>
   $(function () {
      // $(".datatable").DataTable();

      // Verificar si DataTable ya está inicializado para evitar reinitialización
      if ($.fn.DataTable.isDataTable('#add-row')) {
         // Destruir la instancia existente antes de crear una nueva
         $('#add-row').DataTable().destroy();
      }

      // Quitar filas placeholder "No hay registros" con colspan:
      // DataTables no soporta colspan en tbody (error _DT_CellIndex).
      // Al quitarlas, DataTables muestra su propio mensaje "No hay datos".
      $('#add-row tbody tr').filter(function () {
         return $(this).find('td[colspan]').length > 0;
      }).remove();

      $("#add-row").DataTable({
         "language": {
            "url": "assets/js/DataTables/spanish.json",
            'info': true,
         },
         responsive: true,
         pagingType: "simple_numbers",
         order: [[0, "desc"]],
         dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
              "<'row'<'col-sm-12'tr>>" +
              "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
      });
   });
</script>

<style>

</style>

