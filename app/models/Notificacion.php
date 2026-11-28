<?php

namespace App\Natys\Models;

use PDO;
use PDOException;
use App\Natys\Models\Conexion;
use App\Natys\Helpers\ValidacionTrait;

class Notificacion extends Conexion {

    use ValidacionTrait; // Activamos el Trait dinámico

    // Atributos
    private $notificacion_id;
    private $notificacion_id_usuario;
    private $notificacion_descripcion;
    private $notificacion_titulo;
    private $notificacion_enlace;
    private $notificacion_fecha;
    private $notificacion_visto;
    private $notificacion_tipo;
    private $notificacion_alcance; // 'especifica' (por usuario) | 'global' (todo el sistema)

    // construcor
    public function __construct() {
        parent::__construct();
    }

    // SETTERS
    // setters para notificacion completa
   private function setNotificacionData($notificacion_json) {

   $datos = is_string($notificacion_json) ? json_decode($notificacion_json, true) : $notificacion_json; 

    if (!is_array($datos)) {
        return ['status' => false, 'msj' => 'Datos de notificación inválidos.'];
    }

    // Normaliza los alias que usa la API móvil antes de validar con el trait.
    // 'descripcion_notificacion' es alias de 'descripcion'.
    if (!array_key_exists('descripcion', $datos) && array_key_exists('descripcion_notificacion', $datos)) {
        $datos['descripcion'] = $datos['descripcion_notificacion'];
    }
    unset($datos['descripcion_notificacion']);

    // El trait mapea 'tipo' a validateTipoCliente (lo castearía a entero),
    // por eso 'tipo_notificacion' es el campo canónico del módulo.
    if (!array_key_exists('tipo_notificacion', $datos) && array_key_exists('tipo', $datos)) {
        $datos['tipo_notificacion'] = $datos['tipo'];
    }
    unset($datos['tipo']);

    // Alias usados por el listado/API para fecha e identificador.
    if (!array_key_exists('fecha', $datos) && array_key_exists('fecha_notificacion', $datos)) {
        $datos['fecha'] = $datos['fecha_notificacion'];
    }
    unset($datos['fecha_notificacion']);

    if (!array_key_exists('id', $datos) && array_key_exists('id_notificaciones', $datos)) {
        $datos['id'] = $datos['id_notificaciones'];
    }
    unset($datos['id_notificaciones']);

    // 1. Validar usando el trait
    $res = $this->validarJsonDinamico($datos, 'notificacion');
    
    // Si no devuelve 'true', es porque hubo error de validación
    if ($res !== true) {
        return $res;
    }

    // 2. Extraer datos validados
    $datos = $this->datosValidados;

    // 3. Asignar propiedades del modelo
    $this->notificacion_id          = $datos['id'] ?? null;
    $this->notificacion_id_usuario  = $datos['id_usuario'] ?? null;
    $this->notificacion_titulo      = $datos['titulo'] ?? '';
    $this->notificacion_tipo        = $datos['tipo_notificacion'] ?? '';
    $this->notificacion_descripcion = $datos['descripcion'] ?? '';
    $this->notificacion_enlace      = $datos['enlace'] ?? '';
    $this->notificacion_fecha       = $datos['fecha'] ?? date('Y-m-d H:i:s');
    $this->notificacion_alcance     = $datos['alcance'] ?? null;

    return ['status' => true, 'msj' => 'Datos validados y asignados correctamente.'];
}

    // SETTER para notificaciones GLOBALES (de todo el sistema, sin usuario dueño).
    // No exige id_usuario; valida solo título y descripción.
    private function setNotificacionGlobalData($notificacion_json) {

        $datos = is_string($notificacion_json) ? json_decode($notificacion_json, true) : $notificacion_json;

        if (!is_array($datos)) {
            return ['status' => false, 'msj' => 'Datos de notificación inválidos.'];
        }

        $titulo      = trim($datos['titulo'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? ($datos['descripcion_notificacion'] ?? ''));

        // Validación mínima (misma regla que el trait para 'notificacion')
        if ($titulo === '' || mb_strlen($titulo) < 5 || mb_strlen($titulo) > 100) {
            return ['status' => false, 'msj' => 'El título debe tener entre 5 y 100 caracteres.'];
        }
        if ($descripcion === '' || mb_strlen($descripcion) < 5 || mb_strlen($descripcion) > 400) {
            return ['status' => false, 'msj' => 'La descripción debe tener entre 5 y 400 caracteres.'];
        }

        // Las notificaciones globales no pertenecen a un usuario
        $this->notificacion_id_usuario  = null;
        $this->notificacion_titulo      = $titulo;
        $this->notificacion_descripcion = $descripcion;
        $this->notificacion_enlace      = $datos['enlace'] ?? '';
        $this->notificacion_fecha       = $datos['fecha'] ?? ($datos['fecha_notificacion'] ?? date('Y-m-d H:i:s'));
        $this->notificacion_tipo        = $datos['tipo'] ?? ($datos['tipo_notificacion'] ?? 'general');
        $this->notificacion_alcance     = 'global';

        return ['status' => true, 'msj' => 'Datos globales validados.'];
    }

    // GETTERS
    private function getNotificacionData($key = null) {
        // 1. Definimos el mapa completo de datos
        $datos = [
            'id'           => $this->notificacion_id,
            'usuario'       => $this->notificacion_id_usuario,
            'titulo'       => $this->notificacion_titulo,
            'descripcion'       => $this->notificacion_descripcion,
            'enlace'       => $this->notificacion_enlace,
            'fecha'       => $this->notificacion_fecha,
            'tipo'         => $this->notificacion_tipo,
            'alcance'      => $this->notificacion_alcance
        ];

        // 2. Si pasaste una llave (ej: 'id') y esa llave existe en el array, devolvemos solo ese dato
        if ($key !== null && array_key_exists($key, $datos)) {
            return $datos[$key];
        }

        // 3. Si no pasaste ningún parámetro, devolvemos todo el array completo
        return $datos;
    }

    // Esta se encarga de procesar los action indiferentemente cual sea llama la funcion de 
    // validacio y luego al metodo correspondiente al action
    // donde primero recibe el action como primer parametro que son los de agregar etc.. 
    // y el objeto json como segundo parametro para las validaciones y asiganciones al objeto 
    public function manejarAccion($action, $notificacion_json = null){

        // maneja el action y carga la funcion correspondiente a la action
        switch($action){

            case 'registrar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Registrar_Notificacion();

            // termina el script
            break;

            case 'registrar_global':

                // valida y asigna los datos de la notificación global
                $validacion = $this->setNotificacionGlobalData($notificacion_json);

                // valida si el status es true o false
                if (!$validacion['status']) {
                    return $validacion;
                }

                // registra la notificación para todo el sistema
                return $this->Registrar_NotificacionGlobal();

            // termina el script
            break;

            case 'obtener':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Obtener_Notificacion();

            // termina el script    
            break;

            case 'limpiar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }
                
                // llama la funcion si todo sale bien y retorna el resultado
                return $this->Limpiar_Notificacion();

            // termina el script    
            break;

            case 'consultar':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }

                // llama la funcion y retorna los datos
                return $this->Mostrar_Notificacion();

            // termina el script
            break;

            case 'marcar_vista':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }

                // llama la funcion y retorna los datos
                return $this->MarcarComoVista();

            // termina el script
            break;

            case 'marcar_todo_visto':

                // almacena el status de la respuesta de la funcion de validacion
                $validacion = $this->setNotificacionData($notificacion_json);
                
                // valida si el status es true o false
                if (!$validacion['status']) {
                
                    // retorna el status con el mensaje
                    return $validacion;
                }

                // marca todas las notificaciones del usuario como vistas
                return $this->MarcarTodasComoVistas();

            break;

            case 'modificar':

                // valida y asigna los datos editables de la notificación
                $validacion = $this->setNotificacionData($notificacion_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                // actualiza título, descripción, enlace, tipo y fecha por id
                return $this->Modificar_Notificacion();

            break;

            case 'eliminar':

                // valida el id y el usuario dueño de la notificación
                $validacion = $this->setNotificacionData($notificacion_json);

                if (!$validacion['status']) {
                    return $validacion;
                }

                // soft delete: status = 0
                return $this->Eliminar_Notificacion();

            break;

            default:

                // retorna un mensaje de error en caso de no existir la accion
                return['status' => false, 'msj' => 'Accion Invalida.'];

            // termina el script
            break;
        }
    }
    
    // Igual que Mostrar_NotificacionPorUsuario pero sin LIMIT — para el módulo completo
    private function Mostrar_Notificacion() {

    // la conxecion es null por defecto
    
    try {

        // llamo la funcion y creo la conexion
        $conn = self::$connSeguridad;
        
        // Obtengo el ID del usuario desde los datos de la notificación
        $idUsuario = $this->getNotificacionData('usuario');

        // Obtener el rol del usuario
        $queryRol = "SELECT r.nombre_rol
                    FROM usuarios u
                    JOIN roles r ON u.id_rol_usuario = r.id_rol
                    WHERE u.id_usuario = :usuario_id 
                    LIMIT 1";

        // Preparar y ejecutar la consulta para obtener el rol del usuario
        $stmtRol = $conn->prepare($queryRol);

        // Vincular el parámetro del ID del usuario
        $stmtRol->bindValue(':usuario_id', $idUsuario);

        // Ejecutar la consulta
        $stmtRol->execute();

        // Obtener el resultado
        $rolUsuario = $stmtRol->fetch(PDO::FETCH_ASSOC);

        // Extraer el nombre del rol, si existe
        $usuario_rol = $rolUsuario['nombre_rol'] ?? null;

        // Definir la consulta según el rol
        if ($usuario_rol && in_array($usuario_rol, ['Cliente', 'Usuario'])) {

            // Solo notificaciones específicas dirigidas estrictamente a este usuario
            $query = "SELECT n.id_notificaciones, n.id_usuario, n.titulo,
                             n.descripcion_notificacion, n.enlace, n.fecha_notificacion,
                             n.tipo AS tipo_notificacion, n.alcance,
                             n.leido AS visto
                      FROM notificaciones n
                      WHERE n.id_usuario = :usuario_id 
                        AND n.alcance = 'especifica' 
                        AND n.status = 1
                      ORDER BY n.fecha_notificacion DESC";

        } else {
            
            // Notificaciones específicas del usuario O cualquier notificación global
            $query = "SELECT n.id_notificaciones, n.id_usuario, n.titulo,
                             n.descripcion_notificacion, n.enlace, n.fecha_notificacion,
                             n.tipo AS tipo_notificacion, n.alcance,
                             n.leido AS visto, U.id_rol_usuario, r.nombre_rol
                      FROM notificaciones n
                      LEFT JOIN usuarios u ON n.id_usuario = u.id_usuario
                      LEFT JOIN roles r ON u.id_rol_usuario = r.id_rol
                      WHERE ((n.id_usuario = :usuario_id AND n.alcance = 'especifica') OR n.alcance = 'global')
                      AND (r.nombre_rol != 'Cliente' AND r.nombre_rol != 'Usuario') AND n.status = 1
                      ORDER BY n.fecha_notificacion DESC";
        }

        // Preparar y ejecutar la consulta
        $stmt = $conn->prepare($query);

        // Vincular el parámetro del ID del usuario
        $stmt->bindValue(':usuario_id', $idUsuario);

        // Ejecutar la consulta
        $stmt->execute();

        // Obtener todos los resultados como un array asociativo
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Retornar el resultado, incluso si no hay notificaciones (data será un array vacío)
        return ['status' => true, 'msj' => 'OK', 'data' => $data ?: []];

    } catch (PDOException $e) {

        // Registrar el error real en los logs del servidor
        error_log('Error en Mostrar_Notificacion: ' . $e->getMessage());

        // Retornar mensaje genérico al usuario por seguridad
        return ['status' => false, 'msj' => 'Error al cargar las notificaciones.', 'data' => []];

    }
}

    // funcion para marcar notificacion como vista
    private function MarcarComoVista() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            $id = $this->getNotificacionData('id');

            // Cada notificación (específica o global) es una fila por usuario,
            // por eso el estado de leído se guarda en la propia fila.
            $query = "UPDATE notificaciones SET leido = 0 WHERE id_notificaciones = :id";
            $stmt = $conn->prepare($query);
            $stmt->bindValue(":id", $id);

            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Notificacion marcada como vista con exito.'];
            }
            else {

                // reti=rona un status de error con un mensaje
                return['status' => false, 'msj' => 'Notificacion no marcada como vista error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para limpiar notificaciones
    private function Limpiar_Notificacion() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // Limpia (oculta) las notificaciones ya leídas del usuario.
            // Las globales tienen id_usuario NULL, así que este filtro por usuario
            // no las afecta (y funciona aunque la migración no esté aplicada).
            $query = "UPDATE notificaciones
                        SET status = 0
                        WHERE id_usuario = :id AND leido = 0";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":id", $this->getNotificacionData('usuario'));

            // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Notificaciones limpiadas con exito.'];
            }
            else {

                // reti=rona un status de error con un mensaje 
                return['status' => false, 'msj' => 'Notificaciones no limpiadas error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para registrar notificacion
    private function Registrar_Notificacion() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // inserta una notificacion
            $query = "INSERT INTO notificaciones (id_usuario, titulo, tipo, descripcion_notificacion, enlace, alcance, fecha_notificacion, leido, status)
                                            VALUES (:id_usuario, :titulo, :tipo, :descripcion, :enlace, :alcance, :fecha, 1, 1)";

            // prepar la sentencia 
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':id_usuario', $this->getNotificacionData('usuario'));
            $stmt->bindValue(':titulo', $this->getNotificacionData('titulo'));
            $stmt->bindValue(':tipo', $this->getNotificacionData('tipo'));
            $stmt->bindValue(':descripcion', $this->getNotificacionData('descripcion'));
            $stmt->bindValue(':enlace', $this->getNotificacionData('enlace'));
            $stmt->bindValue(':alcance', $this->getNotificacionData('alcance'));
            $stmt->bindValue(':fecha', $this->getNotificacionData('fecha'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                //retorna el status con el mensaje y los datos de usuario
                return['status' => true, 'msj' => 'Notificacion Registrada con exito.'];
            }
            else {

                // retorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Error al registrar notificacion.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para registrar una notificacion GLOBAL (visible para todo el sistema)
    private function Registrar_NotificacionGlobal() {

        // la conexion es null por defecto

        // para manejo de errores
        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            // Una notificación GLOBAL se guarda como una copia por cada usuario activo:
            // así todo queda en la misma tabla 'notificaciones' y cada usuario tiene
            // su propio estado de leído (columna 'leido'). Se marca alcance = 'global'
            // para poder distinguirlas/gestionarlas como difusión del sistema.
            $query = "INSERT INTO notificaciones
                        (id_usuario, titulo, descripcion_notificacion, enlace, fecha_notificacion, leido, tipo, alcance, status)
                      SELECT u.id_usuario, :titulo, :descripcion, :enlace, :fecha, 1, :tipo, 'global', 1
                      FROM usuarios u
                      WHERE u.status = 1";

            // prepara la sentencia
            $stmt = $conn->prepare($query);

            // vincula los parametros
            $stmt->bindValue(':titulo', $this->getNotificacionData('titulo'));
            $stmt->bindValue(':descripcion', $this->getNotificacionData('descripcion'));
            $stmt->bindValue(':enlace', $this->getNotificacionData('enlace'));
            $stmt->bindValue(':fecha', $this->getNotificacionData('fecha'));
            $stmt->bindValue(':tipo', $this->notificacion_tipo ?: 'general');

            // valida la ejecucion
            if ($stmt->execute()) {
                return ['status' => true, 'msj' => 'Notificacion global enviada a ' . $stmt->rowCount() . ' usuario(s).'];
            }

            return ['status' => false, 'msj' => 'Error al registrar notificacion global.'];

        } catch (PDOException $e) {

            // retorna mensaje de error del exception del pdo
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para obtener un registro
    private function Obtener_Notificacion() {

        // la conxecion es null por defecto

        // para manejo de errores
        try {
            
            // llamo la funcion y creo la conexion
            $conn = self::$connSeguridad;

            // consulta la notificacion (LEFT JOIN: las globales no tienen usuario dueño)
            $query = "SELECT n.*, u.nombre_usuario
                        FROM notificaciones n
                        LEFT JOIN usuarios u ON n.id_usuario = u.id_usuario
                        WHERE n.id_usuario = :usuario_id 
                        AND n.tipo = 'alerta'
                        AND n.leido = 1 
                        AND n.status = 1
                        ORDER BY n.fecha_notificacion DESC
                        LIMIT 1;";

            // prepar la sentencia 
            $stmt = $conn->prepare($query); 

            // vincula los parametros
            $stmt->bindValue(":usuario_id", $this->getNotificacionData('usuario'));

             // se valida si se ejecuto la sentencia y si es true
            if ($stmt->execute()) {

                // obtiene los datos de la consulta
                $data = $stmt->fetch(PDO::FETCH_ASSOC);

                //retorna el status con el mensaje y los datos
                return['status' => true, 'msj' => 'Notificacion encontrada con exito.', 'data' => $data];
            }
            else {

                // retiorna un status de error con un mensaje 
                return['status' => false, 'msj' => 'Notificacion no encontrada error.'];
            }

        } catch (PDOException $e) {
            
            // retorna mensaje de error del exception del pdo
            return['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage()];
        }
    }

    // funcion para marcar todas las notificaciones de un usuario como vistas
    private function MarcarTodasComoVistas() {

        try {

            // usa la conexion compartida
            $conn = self::$connSeguridad;

            $uid = $this->getNotificacionData('usuario');

            // Todas las notificaciones del usuario (específicas y globales) son filas
            // por usuario, así que se marcan todas en su propia fila.
            $q1 = $conn->prepare(
                "UPDATE notificaciones SET leido = 0
                 WHERE id_usuario = :usuario_id AND status = 1 AND leido = 1"
            );
            $q1->bindValue(':usuario_id', $uid, PDO::PARAM_INT);
            $q1->execute();
            $afectadas = $q1->rowCount();

            // retorna msj de exito
            return ['status' => true, 'msj' => 'Notificaciones marcadas como vistas.', 'count' => $afectadas];

        } catch (PDOException $e) {

            // retorna msj de error
            return ['status' => false, 'msj' => 'Error: ' . $e->getMessage()];
        }
    }

    // Verifica que la notificación exista, esté activa y pertenezca al usuario autenticado.
    private function VerificarPropiedadNotificacion($conn, $id, $idUsuario) {

        try {

            $stmt = $conn->prepare(
                "SELECT id_notificaciones, id_usuario, alcance
                 FROM notificaciones
                 WHERE id_notificaciones = :id AND status = 1
                 LIMIT 1"
            );
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $fila = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$fila) {
                return ['status' => false, 'msj' => 'Notificación no encontrada.', 'data' => []];
            }

            // Las notificaciones se guardan como una fila por usuario (también las globales),
            // por eso se exige que el dueño de la fila sea el usuario del JWT.
            if ((int)($fila['id_usuario'] ?? 0) !== (int)$idUsuario) {
                return ['status' => false, 'msj' => 'No tiene permiso sobre esta notificación.', 'data' => []];
            }

            return ['status' => true, 'msj' => 'OK', 'data' => $fila];

        } catch (PDOException $e) {

            error_log('Error en VerificarPropiedadNotificacion: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage(), 'data' => []];
        }
    }

    // Actualiza los campos editables de una notificación por su id.
    private function Modificar_Notificacion() {

        try {

            $conn = self::$connSeguridad;

            $id = $this->getNotificacionData('id');
            $idUsuario = $this->getNotificacionData('usuario');

            $propiedad = $this->VerificarPropiedadNotificacion($conn, $id, $idUsuario);
            if (!$propiedad['status']) {
                return $propiedad;
            }

            $query = "UPDATE notificaciones
                        SET titulo = :titulo,
                            descripcion_notificacion = :descripcion,
                            enlace = :enlace,
                            tipo = :tipo,
                            fecha_notificacion = :fecha
                        WHERE id_notificaciones = :id
                          AND id_usuario = :id_usuario
                          AND status = 1";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':titulo', $this->getNotificacionData('titulo'));
            $stmt->bindValue(':descripcion', $this->getNotificacionData('descripcion'));
            $stmt->bindValue(':enlace', $this->getNotificacionData('enlace'));
            $stmt->bindValue(':tipo', $this->getNotificacionData('tipo'));
            $stmt->bindValue(':fecha', $this->getNotificacionData('fecha'));
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['status' => true, 'msj' => 'Notificación modificada con éxito.', 'data' => ['id_notificaciones' => (int)$id]];
            }

            return ['status' => false, 'msj' => 'No se pudo modificar la notificación.', 'data' => []];

        } catch (PDOException $e) {

            error_log('Error en Modificar_Notificacion: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage(), 'data' => []];
        }
    }

    // Soft delete de una notificación (status = 0).
    private function Eliminar_Notificacion() {

        try {

            $conn = self::$connSeguridad;

            $id = $this->getNotificacionData('id');
            $idUsuario = $this->getNotificacionData('usuario');

            $propiedad = $this->VerificarPropiedadNotificacion($conn, $id, $idUsuario);
            if (!$propiedad['status']) {
                return $propiedad;
            }

            $query = "UPDATE notificaciones
                        SET status = 0
                        WHERE id_notificaciones = :id
                          AND id_usuario = :id_usuario
                          AND status = 1";

            $stmt = $conn->prepare($query);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['status' => true, 'msj' => 'Notificación eliminada con éxito.', 'data' => ['id_notificaciones' => (int)$id]];
            }

            return ['status' => false, 'msj' => 'No se pudo eliminar la notificación.', 'data' => []];

        } catch (PDOException $e) {

            error_log('Error en Eliminar_Notificacion: ' . $e->getMessage());
            return ['status' => false, 'msj' => 'Error en la consulta' . $e->getMessage(), 'data' => []];
        }
    }
}
?>
