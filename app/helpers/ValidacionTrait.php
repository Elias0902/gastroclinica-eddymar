<?php
namespace App\Natys\Helpers;

trait ValidacionTrait {

    // Contenedor para que tus modelos extraigan de forma segura la información procesada
    protected $datosValidados = [];

    /**
     * Valida dinámicamente campos provenientes de un JSON String o un Array directo.
     */
    protected function validarJsonDinamico($entrada, $entidad = 'registro') {
        $this->datosValidados = [];

        // 1. Normalizar entrada (Admitir tanto JSON string como Arrays nativos)
        $data = null;
        if (is_string($entrada)) {
            $data = json_decode($entrada, true);
            if ($data === null) {
                return ['status' => false, 'msj' => 'JSON inválido (estructura incorrecta).'];
            }
        } elseif (is_array($entrada)) {
            $data = $entrada;
        } else {
            return ['status' => false, 'msj' => 'Formato de datos inválido.'];
        }

        // 2. Mapa extendido de relaciones: campo => método específico de validación
        $mapaValidaciones = [
            'id'                  => 'validateId',
            'id_usuario'          => 'validateId',
            'usuario_id'          => 'validateId',
            'cliente'             => 'validateId',
            'proveedor'           => 'validateId',
            'proveedor_id'        => 'validateId',
            'cliente_id'          => 'validateId',
            'pedido_id'           => 'validateId',
            'producto'            => 'validateId',
            'categoria'           => 'validateId',
            'promocion_id'        => 'validateId',
            'promocionId'         => 'validateId',
            'promocion'           => 'validateId',
            'modulo'              => 'validateModulo',
            'accion'              => 'validateAccion',
            'fecha'               => 'validateFecha',
            'fecha_inicio'        => 'validateFecha',
            'fecha_fin'           => 'validateFecha',
            'fecha_registro'      => 'validateFecha',
            'fecha_vencimiento'   => 'validateFecha',
            'fecha_programada'    => 'validateFecha',
            'fecha_entrega'       => 'validateFecha',
            'nombre'              => 'validateNombreCliente', 
            'moneda'              => 'validateId', 
            'repartidor'          => 'validateNombreCliente', 
            'motivo_cancelacion'  => 'validateDescripcion',
            'motivo'              => 'validateDescripcion',
            'tipoModulo'          => 'validateDescripcion',
            'ruta'                => 'validateDescripcion',
            'icono'               => 'validateDescripcion',
            'descripcion'         => 'validateDescripcion',
            'concepto'            => 'validateDescripcion',
            'observacion'         => 'validateObservacion',
            'observaciones'       => 'validateObservacion',
            'referencia'          => 'validateReferencia',
            'materiasPrimas'      => 'validateColeccionIds',
            'materia_prima'       => 'validateColeccionIds',
            'productos'           => 'validateColeccionIds',
            'cantidades'          => 'validateColeccionIds',
            'cantidad'            => 'validateColeccionIds',
            'cantidad_producto'   => 'validateStock',
            'precios'             => 'validateColeccionPrecios',
            'precio'              => 'validateMontoPago',
            'monto_pago'          => 'validateMontoPago',
            'monto'               => 'validateMontoPago',
            'total'               => 'validateMontoPago',
            'valor'               => 'validateMontoPago',
            'metodo'              => 'validateMetodo',
            'tipo_id'             => 'validateTextoRequerido',
            'tipo'                => 'validateTipoCliente',
            'tipo_notificacion'   => 'validateTipoNotificacion',
            'alcance'             => 'validateAlcance',
            'tipoPromo'           => 'validateTipoPromocion',
            'tipo_descuento'      => 'validateTipoPromocion',
            'direccion'           => 'validateDireccion',
            'direccion_entrega'   => 'validateDireccion',
            'tlf'                 => 'validateTelefono',
            'telefono'            => 'validateTelefono',
            'dias_credito'        => 'validateDiasCredito',
            'titulo'              => 'validateTitulo',
            'enlace'              => 'validateEnlace',
            'email'               => 'validateEmail',
            'medida'              => 'validateMedida',
            'stock'               => 'validateStock',
            'id_camion'           => 'validateId',
            'placa'               => 'validatePlaca',
            'modelo_marca'        => 'validateDescripcion',
            'capacidad_peso_kg'   => 'validateMontoPago',
            'capacidad_cajas'     => 'validateStock',
            'imagen'              => 'validateImagen',
            'img'                 => 'validateImagen',
            'estado'              => 'validateTextoRequerido',
            'nuevo_estado'        => 'validateTextoRequerido',
            'sector'              => 'validateTextoRequerido'
        ];

        // 3. Evaluar de manera dinámica las llaves que acompañan a la petición
        foreach ($data as $campo => $valor) {
            if (array_key_exists($campo, $mapaValidaciones)) {
                $metodoValidacion = $mapaValidaciones[$campo];

                $resultado = $this->$metodoValidacion($valor, $campo, $entidad);

                if (!$resultado['status']) {
                    return $resultado;
                }

                // Guardamos el valor procesado/mutado por la validación
                $this->datosValidados[$campo] = $resultado['valorClean'];
            }
        }

        return true;
    }

    // ==========================================
    //       MÉTODOS DE VALIDACIÓN INTERNOS
    // ==========================================

    protected function validateId($id, $campo, $entidad): array {
        // AJUSTE PARA BITÁCORA: id_usuario puede ser null
        if ($entidad === 'bitacora' && ($campo === 'id_usuario' || $campo === 'usuario_id')) {
            if ($id === '' || $id === 'null' || $id === null) {
                return ['status' => true, 'valorClean' => null];
            }
        }

        $id_trim = trim($id ?? '');
        
        // Mensajes personalizados según tu código base
        if ($entidad === 'cliente') {
            $msjError = 'El rif es invalido';
        } elseif ($entidad === 'bitacora' && $campo === 'id') {
            $msjError = 'EL id de la bitacora es invalido';
        } else {
            $msjError = "El campo {$campo} es inválido.";
        }
        
        if ($id_trim === '' || !is_numeric($id_trim) || (int)$id_trim <= 0) {
            return ['status' => false, 'msj' => $msjError];
        }
        return ['status' => true, 'valorClean' => (int)$id_trim];
    }

    protected function validateNombreCliente($nombre, $campo, $entidad): array {
        $nombre_trim = trim($nombre ?? '');
        
        // ========================================================
        // CASO ESPECIAL: Repartidor en Entregas (Es opcional)
        // ========================================================
        if ($entidad === 'entrega' && $campo === 'repartidor') {
            if (strlen($nombre_trim) > 100) {
                return ['status' => false, 'msj' => 'El nombre del repartidor no puede exceder 100 caracteres.'];
            }
            return ['status' => true, 'valorClean' => $nombre_trim];
        }

        // ========================================================
        // 1. ASIGNACIÓN DINÁMICA DE REGLAS SEGÚN LA ENTIDAD
        // ========================================================
        $min = 2; 
        $max = 100;
        $regex = '/^[a-zA-Z0-9\s]+$/'; // Por defecto: letras, números y espacios
        $msjVacio = "Debe ingresar un nombre de {$entidad}.";
        $msjRegex = "El nombre de la entidad solo puede contener letras y espacios.";
        $msjLen   = "El nombre debe tener entre {$min} y {$max} caracteres.";

        switch ($entidad) {
            case 'categoria':
                $min = 5; $max = 20;
                $regex = '/^[a-zA-Z\s]+$/';
                $msjLen = 'EL nombre de la categoria es invalido debe tener minimo 5 y maximo 20 caracteres y no debe tener caracteres especiales _  ej:Bebida.';
                break;

            case 'rol':
                $min = 5; $max = 20;
                $regex = '/^[a-zA-Z\s]+$/';
                $msjLen = 'EL nombre del rol es invalido debe tener minimo 5 y maximo 20 caracteres y no debe tener caracteres especiales _  ej:Usuaio.';
                break;

            case 'tipo_cliente':
                $min = 5; $max = 20;
                $regex = '/^[a-zA-Z\s]+$/';
                $msjLen = 'EL nombre del tipo de cliente es invalido debe tener minimo 5 y maximo 20 caracteres y no debe tener caracteres especiales _  ej:Bebida.';
                break;
            
            case 'tasa':
                $min = 2; $max = 50;
                $regex = '/^[a-zA-Z\s]+$/';
                $msjLen = 'EL nombre de la moneda es invalido debe tener minimo 5 y maximo 20 caracteres y no debe tener caracteres especiales.';
                break;

            case 'cliente':
                $regex = '/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]+$/u';
                $msjVacio = 'Debe ingresar un nombre de cliente.';
                $msjRegex = 'El nombre del cliente solo puede contener letras, números, @ y guion bajo.';
                $msjLen   = 'El nombre del cliente debe tener entre 2 y 100 caracteres.';
                break;

            case 'proveedor':
                $regex = '/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ@_\s]+$/u';
                $msjVacio = 'Debe ingresar un nombre de proveedor.';
                $msjRegex = 'El nombre del proveedor solo puede contener letras, números, @ y guion bajo.';
                break;

            case 'materia_prima':
                $regex = '/^[a-zA-Z0-9\s]+$/';
                $msjVacio = 'Debe ingresar un nombre de materia prima.';
                $msjRegex = 'El nombre de la materia prima solo puede contener letras y espacios.';
                $msjLen   = 'El nombre de la materia prima debe tener entre 2 y 100 caracteres.';
                break;

            case 'producto':
                $regex = '/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s]+$/u';
                $msjVacio = 'Debe ingresar un nombre de producto.';
                $msjRegex = 'El nombre del producto solo puede contener letras, números y espacios.';
                $msjLen   = 'El nombre del producto debe tener entre 2 y 100 caracteres.';
                break;

            case 'promocion':
                $min = 5; $max = 70;
                $regex = '/^[a-zA-Z0-9\s\-_%]+$/';
                $msjLen = 'El nombre de la promoción es inválido. Debe tener entre 5 y 70 caracteres.';
                break;
        }

        // ========================================================
        // 2. EJECUCIÓN DE LAS VALIDACIONES COMPARTIDAS
        // ========================================================
        if ($nombre_trim === '') {
            return ['status' => false, 'msj' => $msjVacio];
        }

        if (!preg_match($regex, $nombre_trim)) {
            if (in_array($entidad, ['categoria', 'rol', 'tipo_cliente', 'promocion'])) {
                return ['status' => false, 'msj' => $msjLen];
            }
            return ['status' => false, 'msj' => $msjRegex];
        }

        if (strlen($nombre_trim) < $min || strlen($nombre_trim) > $max) {
            return ['status' => false, 'msj' => $msjLen];
        }

        return ['status' => true, 'valorClean' => $nombre_trim];
    }

    protected function validateTextoRequerido($valor, $campo, $entidad): array {
        $valor_trim = trim($valor ?? '');
        if ($valor_trim === '') {
            $mensajes = [
                'tipo_id' => 'Debe seleccionar un tipo de identificación.',
                'estado'  => 'Debe seleccionar un estado válido.',
                'sector'  => 'El sector es invalido'
            ];
            $msj = $mensajes[$campo] ?? "El campo {$campo} es requerido.";
            return ['status' => false, 'msj' => $msj];
        }
        return ['status' => true, 'valorClean' => $valor_trim];
    }

    protected function validateTipoCliente($tipo, $campo, $entidad): array {
        if ($tipo === null || $tipo === '' || $tipo === 'null') {
            return ['status' => true, 'valorClean' => null];
        }
        return ['status' => true, 'valorClean' => (int)$tipo];
    }

    protected function validateAlcance($alcance, $campo, $entidad): array {
    $alcance_trim = strtolower(trim($alcance ?? ''));
    $permitidos   = ['global', 'especifica'];

    if ($alcance_trim === '' || !in_array($alcance_trim, $permitidos)) {
        return [
            'status' => false,
            'msj'    => 'El alcance de la notificación es inválido. Debe ser "global" o "especifica".'
        ];
    }

    return ['status' => true, 'valorClean' => $alcance_trim];
    }

    protected function validateDireccion($direccion, $campo, $entidad): array {
        $dir_trim = trim($direccion ?? '');
        if ($dir_trim === '' || strlen($dir_trim) < 5 || strlen($dir_trim) > 200) {
            return ['status' => false, 'msj' => "Debe ingresar una dirección válida para {$campo} (entre 5 y 200 caracteres)."];
        }
        return ['status' => true, 'valorClean' => $dir_trim];
    }

    protected function validateTipoPromocion($tipo, $campo, $entidad): array {
        // Limpiar espacios en blanco
        $tipo_trim = trim($tipo ?? '');

        // Definir los tipos de promociones permitidos en el sistema
        $tipos_permitidos = ['porcentaje', '2x1', 'monto_fijo'];

        // Validar que no esté vacío y que pertenezca a la lista segura
        if ($tipo_trim === '' || !in_array($tipo_trim, $tipos_permitidos)) {
            return [
                'status' => false, 
                'msj' => "El tipo de promoción para {$campo} es inválido. Debe ser: porcentaje, 2x1 o monto_fijo."
            ];
        }

        // Retorna el valor limpio y validado si todo está bien
        return ['status' => true, 'valorClean' => $tipo_trim];
    }

    protected function validateTelefono($tlf, $campo, $entidad): array {
        $tlf_trim = trim($tlf ?? '');
        $tlf_expre = '/^(0251|0212|0412|0414|0416|0422|0424|0426)\d{7}$/';

        if ($tlf_trim === '' || !preg_match($tlf_expre, $tlf_trim) || strlen($tlf_trim) !== 11) {
            return ['status' => false, 'msj' => 'Debe ingresar un teléfono válido de 11 dígitos (ej: 04163213495).'];
        }
        return ['status' => true, 'valorClean' => $tlf_trim];
    }

    protected function validateEmail($email, $campo, $entidad): array {
        $email_trim = trim($email ?? '');
        if ($email_trim === '' || !filter_var($email_trim, FILTER_VALIDATE_EMAIL)) {
            return ['status' => false, 'msj' => "Debe ingresar un correo electrónico válido en {$campo}."];
        }
        return ['status' => true, 'valorClean' => $email_trim];
    }

    protected function validateImagen($imagen, $campo, $entidad): array {
        $img_trim = trim($imagen ?? '');
        if ($img_trim !== '' && $img_trim !== null && $img_trim !== 'null') {
            $tipo = strtolower(pathinfo($img_trim, PATHINFO_EXTENSION));
            $tiposPermitidos = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($tipo, $tiposPermitidos)) {
                return ['status' => false, 'msj' => 'Tipo de imagen no permitido (solo jpg, jpeg, png, gif).'];
            }
        }
        return ['status' => true, 'valorClean' => $img_trim];
    }

protected function validateDescripcion($descripcion, $campo, $entidad): array {
    // Evita el TypeError de trim() si llega un array u objeto
    if ($descripcion !== null && !is_scalar($descripcion)) {
        return ['status' => false, 'msj' => "El campo {$campo} debe ser un texto."];
    }
    $descripcion_trim = trim((string)($descripcion ?? ''));
    
    // Expresión regular para permitir caracteres especiales
    $expre_descripcion = '/^[a-zA-Z0-9\s.,;:áéíóúÁÉÍÓÚñÑüÜ\-_()#¡!%$"\'’«»]+$/u';
    
    // Caso específico para notificación
    if ($entidad === 'notificacion') {
        if ($descripcion_trim === '' || !preg_match($expre_descripcion, $descripcion_trim)) {
            return [
                'status' => false, 
                'msj' => 'La descripción de la notificación es inválida. Debe tener mínimo 5 y máximo 400 caracteres.'
            ];
        }
        
        if (mb_strlen($descripcion_trim) < 5 || mb_strlen($descripcion_trim) > 400) {
            return [
                'status' => false, 
                'msj' => 'La descripción debe tener entre 5 y 400 caracteres.'
            ];
        }
        
        return ['status' => true, 'valorClean' => $descripcion_trim];
    }
    
    // Caso bitacora (ya existente)
    if ($entidad === 'bitacora') {
        if ($descripcion_trim === '' || strlen($descripcion_trim) > 500 || strlen($descripcion_trim) < 3) {
            return [
                'status' => false, 
                'msj' => 'La descripción es inválida. Debe tener mínimo 3 y máximo 500 caracteres.'
            ];
        }
    }

    if ($entidad === 'modulo') {
        if ($descripcion_trim === '') {
            return [
                'status' => false, 
                'msj' => 'El tipo modulo. Debe tener mínimo 3 y máximo 500 caracteres.'
            ];
        }
    }
    
    // Caso materia_prima (ya existente)
    if ($entidad === 'materia_prima') {
        if ($descripcion_trim === '') {
            return ['status' => false, 'msj' => 'Debe ingresar una descripción para la materia prima.'];
        }
        
        if (strlen($descripcion_trim) < 2 || strlen($descripcion_trim) > 200) {
            return ['status' => false, 'msj' => 'La descripción debe tener entre 2 y 200 caracteres.'];
        }
        
        if (!preg_match('/^[a-zA-Z0-9\s]+$/', $descripcion_trim)) {
            return ['status' => false, 'msj' => 'La descripción solo puede contener letras, números y espacios.'];
        }
    }
    
    // Caso genérico
    if ($descripcion_trim === '') {
        return ['status' => false, 'msj' => "La descripción de la {$entidad} es requerida."];
    }
    
    return ['status' => true, 'valorClean' => $descripcion_trim];
}

    protected function validateModulo($valor, $campo, $entidad): array {
        $val_trim = trim($valor ?? '');
        $expre = '/^[a-zA-Z\s]+$/';

        if ($val_trim === '' || !preg_match($expre, $val_trim) || strlen($val_trim) > 50 || strlen($val_trim) < 3) {
            return [
                'status' => false, 
                'msj' => 'EL modulo es invalido debe tener minimo 3 y maximo 50 caracteres y no debe tener caracteres especiales _  ej:Cliente.'
            ];
        }
        return ['status' => true, 'valorClean' => $val_trim];
    }

    protected function validateAccion($valor, $campo, $entidad): array {
        $val_trim = trim($valor ?? '');
        $expre = '/^[a-zA-Z\s]+$/';

        if ($val_trim === '' || !preg_match($expre, $val_trim) || strlen($val_trim) > 50 || strlen($val_trim) < 3) {
            return [
                'status' => false, 
                'msj' => 'EL modulo es invalido debe tener minimo 3 y maximo 50 caracteres y no debe tener caracteres especiales _  ej:Cliente.'
            ];
        }
        return ['status' => true, 'valorClean' => $val_trim];
    }

protected function validateFecha($fecha, $campo, $entidad): array {
    $f_trim = trim($fecha ?? '');

    if ($f_trim === '') {
        return ['status' => false, 'msj' => "La fecha especificada en {$campo} no puede estar vacía."];
    }

    // 1. NORMALIZACIÓN DE SEPARADORES: Reemplazar 'T' por espacio
    $f_trim = str_replace('T', ' ', $f_trim);
    if (strpos($f_trim, '.') !== false) {
        $f_trim = explode('.', $f_trim)[0];
    }
    $f_trim = rtrim($f_trim, 'Z');

    // 2. CONVERSIÓN DE FORMATO LATINO (DD/MM/AAAA) A ISO (AAAA-MM-DD)
    // Detecta si la fecha viene con barras '/' (como '16/06/2026 17:56')
    if (strpos($f_trim, '/') !== false) {
        // Separamos la parte de la fecha y la parte de la hora (si existe)
        $partes = explode(' ', $f_trim);
        $fecha_parte = $partes[0]; // '16/06/2026'
        $hora_parte = $partes[1] ?? ''; // '17:56' o vacío

        $segmentos_fecha = explode('/', $fecha_parte);
        
        // Validar que tengamos Día, Mes y Año completos antes de reordenar
        if (count($segmentos_fecha) === 3) {
            $dia_lat = $segmentos_fecha[0];
            $mes_lat = $segmentos_fecha[1];
            $ano_lat = $segmentos_fecha[2];

            // Si la hora viene sin segundos (ej: '17:56'), le agregamos ':00' para cumplir con la DB
            if ($hora_parte !== '' && substr_count($hora_parte, ':') === 1) {
                $hora_parte .= ':00';
            }

            // Armamos la fecha en formato internacional limpio
            $f_trim = "{$ano_lat}-{$mes_lat}-{$dia_lat}";
            if ($hora_parte !== '') {
                $f_trim .= " {$hora_parte}";
            }
        }
    }

    // 3. EXPRESIONES REGULARES ESTÁNDAR (Ahora pasarán con éxito total)
    $regex_date     = '/^\d{4}-\d{2}-\d{2}$/';                 
    $regex_datetime = '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/'; 

    if (!preg_match($regex_date, $f_trim) && !preg_match($regex_datetime, $f_trim)) {
        return [
            'status' => false, 
            'msj' => "La fecha especificada en {$campo} tiene un formato incorrecto. Se acepta (AAAA-MM-DD) o (AAAA-MM-DD HH:MM:SS)."
        ];
    }

    // 4. VALIDACIÓN EN CALENDARIO
    $solo_fecha = substr($f_trim, 0, 10);
    list($ano, $mes, $dia) = explode('-', $solo_fecha);

    if (!checkdate((int)$mes, (int)$dia, (int)$ano)) {
        return ['status' => false, 'msj' => "La fecha especificada en {$campo} no existe en el calendario."];
    }

    // Retorna la fecha perfectamente traducida a 'AAAA-MM-DD HH:MM:SS' lista para SQL
    return ['status' => true, 'valorClean' => $f_trim];
}

    protected function validateObservacion($obs, $campo, $entidad): array {
        return ['status' => true, 'valorClean' => trim($obs ?? '')];
    }

    protected function validateReferencia($ref, $campo, $entidad): array {
        $ref_trim = trim($ref ?? '');
        if ($ref_trim === '') {
            return ['status' => false, 'msj' => 'El número de referencia bancaria o de documento es requerido.'];
        }
        return ['status' => true, 'valorClean' => $ref_trim];
    }

    protected function validateColeccionIds($lista, $campo, $entidad): array {
        if (is_string($lista)) {
            $lista_array = [$lista];
        } elseif (is_array($lista)) {
            $lista_array = $lista;
        } else {
            return ['status' => false, 'msj' => 'El formato del listado provisto es inválido.'];
        }

        $listaClean = array_filter(array_map(function($item) {
            return is_string($item) || is_numeric($item) ? trim($item) : $item;
        }, $lista_array), function($value) {
            return $value !== '' && $value !== null && $value !== false;
        });

        if (empty($listaClean)) {
            if ($entidad === 'compra' || $entidad === 'materia_prima' || $campo === 'cantidades' || $campo === 'materiasPrimas') {
                return ['status' => false, 'msj' => 'Debe seleccionar al menos una materia prima.'];
            }
            return ['status' => false, 'msj' => "Debe seleccionar al menos un elemento para {$campo}."];
        }

        return ['status' => true, 'valorClean' => array_values($listaClean)];
    }

    protected function validateColeccionPrecios($lista, $campo, $entidad): array {
        if (is_string($lista)) {
            $lista_array = [$lista];
        } elseif (is_array($lista)) {
            $lista_array = $lista;
        } else {
            return ['status' => false, 'msj' => 'El formato del listado de precios provisto es inválido.'];
        }

        $listaClean = array_filter(array_map(function($p) {
            if ($p === null || is_array($p) || is_object($p)) {
                return null;
            }
            $p_trim = trim((string)$p);
            return $p_trim !== '' ? round((float)$p_trim, 2) : null;
        }, $lista_array));

        if (empty($listaClean)) {
            if ($entidad === 'compra' || $campo === 'precios') {
                return ['status' => false, 'msj' => 'Debe seleccionar al menos una materia prima.'];
            }
            return ['status' => false, 'msj' => "Debe ingresar al menos un precio válido."];
        }

        return ['status' => true, 'valorClean' => array_values($listaClean)];
    }

    protected function validateMontoPago($monto, $campo, $entidad): array {
        $monto_clean = str_replace(',', '.', trim($monto ?? ''));
        if (!is_numeric($monto_clean) || (float)$monto_clean < 0) {
            return ['status' => false, 'msj' => "El valor monetario o monto en {$campo} es inválido."];
        }
        return ['status' => true, 'valorClean' => (float)$monto_clean];
    }

    protected function validateMetodo($metodo, $campo, $entidad): array {
        $met_trim = trim($metodo ?? '');
        if ($met_trim === '') {
            return ['status' => false, 'msj' => 'Debe especificar un método de pago válido.'];
        }
        return ['status' => true, 'valorClean' => $met_trim];
    }

    protected function validateDiasCredito($dias, $campo, $entidad): array {
        if (!is_numeric($dias) || (int)$dias < 0) {
            return ['status' => false, 'msj' => 'Los días de crédito deben ser un valor numérico entero igual o mayor a cero.'];
        }
        return ['status' => true, 'valorClean' => (int)$dias];
    }

    protected function validateTipoNotificacion($tipoNot, $campo, $entidad): array {
        $t_trim = trim($tipoNot ?? '');
        if ($t_trim === '') {
            return ['status' => false, 'msj' => 'El tipo de notificación enviado es requerido.'];
        }
        return ['status' => true, 'valorClean' => $t_trim];
    }

protected function validateTitulo($titulo, $campo, $entidad): array {
    $titulo_trim = trim($titulo ?? '');
    
    // Expresión regular para permitir letras, números, espacios y algunos caracteres especiales
    $expre_titulo = '/^[a-zA-Z0-9\s.,;:áéíóúÁÉÍÓÚñÑüÜ\-_()#¡!%$"\'’«»]+$/u';
    
    if ($entidad === 'notificacion') {
        if ($titulo_trim === '' || !preg_match($expre_titulo, $titulo_trim)) {
            return [
                'status' => false, 
                'msj' => 'El título de la notificación es inválido. Debe tener mínimo 5 y máximo 100 caracteres.'
            ];
        }
        
        if (mb_strlen($titulo_trim) < 5 || mb_strlen($titulo_trim) > 100) {
            return [
                'status' => false, 
                'msj' => 'El título debe tener entre 5 y 100 caracteres.'
            ];
        }
    }
    
    // Caso genérico (para otras entidades)
    if ($titulo_trim === '' || strlen($titulo_trim) < 3) {
        return ['status' => false, 'msj' => 'El título ingresado es demasiado corto o inválido.'];
    }
    
    return ['status' => true, 'valorClean' => $titulo_trim];
}

protected function validateEnlace($enlace, $campo, $entidad): array {
    $enlace_trim = trim($enlace ?? '');
    
    // Si está vacío, es opcional
    if ($enlace_trim === '') {
        return ['status' => true, 'valorClean' => ''];
    }
    
    // Expresión regular para enlaces (más permisiva)
    $expre_enlace = '/^[a-zA-Z0-9\s.,;:\/\?=&\-_#]+$/';
    
    if (!preg_match($expre_enlace, $enlace_trim) || strlen($enlace_trim) > 100) {
        return [
            'status' => false, 
            'msj' => 'El enlace es inválido. Debe tener máximo 100 caracteres.'
        ];
    }
    
    return ['status' => true, 'valorClean' => $enlace_trim];
}
    protected function validateMedida($medida, $campo, $entidad): array {
        $m_trim = trim($medida ?? '');
        if ($m_trim === '') {
            return ['status' => false, 'msj' => 'Debe ingresar o seleccionar una unidad de medida para el elemento.'];
        }
        return ['status' => true, 'valorClean' => $m_trim];
    }

    protected function validateStock($stock, $campo, $entidad): array {
        $stock_clean = trim($stock ?? '');
        if (!is_numeric($stock_clean) || (float)$stock_clean < 0) {
            return ['status' => false, 'msj' => 'El valor de stock o inventario debe ser un número igual o superior a cero.'];
        }
        return ['status' => true, 'valorClean' => (float)$stock_clean];
    }

    protected function validatePlaca($placa, $campo, $entidad): array {
        $placa_trim = strtoupper(trim($placa ?? ''));
        $expre_placa = '/^[A-Z0-9]{4,10}$/';

        if ($placa_trim === '' || strlen($placa_trim) > 10 || !preg_match($expre_placa, $placa_trim)) {
            return ['status' => false, 'msj' => 'La placa del camión es inválida. Debe tener entre 4 y 10 caracteres alfanuméricos (ej: ABC123).'];
        }
        return ['status' => true, 'valorClean' => $placa_trim];
    }
}
?>
