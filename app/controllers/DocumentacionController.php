<?php
namespace App\Natys\Controllers;
date_default_timezone_set('America/Caracas');
require_once __DIR__ . '/../../components/utils.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';
switch($action) {
    default:
        mostrarDocumentacion();
        break;
}
function mostrarDocumentacion() {
    require_once 'app/views/documentacionView.php';
}
?>
