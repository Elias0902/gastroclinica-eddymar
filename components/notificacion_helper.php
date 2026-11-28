<?php
// ============================================================================
//  Helper para crear notificaciones automáticas desde cualquier controlador.
//
//  Dos tipos de notificación:
//   - GLOBAL      -> visible para TODOS los usuarios del sistema (una sola fila).
//   - ESPECÍFICA  -> dirigida a UN usuario concreto (id_usuario).
//
//  Ejemplos de uso:
//   crearNotificacionGlobal('Nueva promoción disponible', 'Promociones',
//                           'index.php?url=promociones');
//   crearNotificacionUsuario(5, 'Cuenta por cobrar vencida', 'Aviso de cobro',
//                            'index.php?url=cobrar');
// ============================================================================

use App\Natys\Models\Notificacion;

/**
 * Crea una notificación GLOBAL (todo el sistema).
 *
 * @param string $descripcion Texto de la notificación (5-400 caracteres).
 * @param string $titulo      Título (5-100 caracteres).
 * @param string $enlace      Enlace/módulo destino (opcional).
 * @param string $tipo        Categoría visual: general, info, alerta, stock, etc.
 * @return array{status:bool,msj:string}
 */
function crearNotificacionGlobal($descripcion, $titulo = 'Notificación del sistema', $enlace = '', $tipo = 'general') {

    $modelo = new Notificacion();

    return $modelo->manejarAccion('registrar_global', json_encode([
        'titulo'      => mb_substr(strip_tags($titulo), 0, 100),
        'descripcion' => mb_substr(strip_tags($descripcion), 0, 400),
        'enlace'      => $enlace,
        'tipo'        => $tipo,
        'fecha'       => date('Y-m-d H:i:s')
    ]));
}

/**
 * Crea una notificación ESPECÍFICA para un usuario.
 *
 * @param int    $idUsuario   ID del usuario destino.
 * @param string $descripcion Texto de la notificación (5-400 caracteres).
 * @param string $titulo      Título (5-100 caracteres).
 * @param string $enlace      Enlace/módulo destino (opcional).
 * @return array{status:bool,msj:string}
 */
function crearNotificacionUsuario($idUsuario, $descripcion, $titulo = 'Notificación', $enlace = '') {

    $modelo = new Notificacion();

    return $modelo->manejarAccion('registrar', json_encode([
        'id_usuario'  => $idUsuario,
        'titulo'      => mb_substr(strip_tags($titulo), 0, 100),
        'descripcion' => mb_substr(strip_tags($descripcion), 0, 400),
        'enlace'      => $enlace,
        'fecha'       => date('Y-m-d H:i:s')
    ]));
}
