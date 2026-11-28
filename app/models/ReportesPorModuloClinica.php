<?php
namespace App\Natys\Models;

use PDO;

/** Catálogo cerrado de módulos que pueden aparecer en reportes. */
class ReportesPorModuloClinica
{
    public static function definiciones(): array
    {
        return [
            'pacientes' => ['Pacientes','negocio','pacientes p JOIN personas pe ON pe.id_persona=p.id_persona',"CONCAT(pe.nombres,' ',pe.apellidos)",'pe.activo','pe.fecha_registro'],
            'profesionales' => ['Profesionales','negocio','profesionales p JOIN personas pe ON pe.id_persona=p.id_persona',"CONCAT(pe.nombres,' ',pe.apellidos)",'pe.activo','pe.fecha_registro'],
            'tipos_estudio' => ['Tipos de estudio','negocio','tipos_estudio t','t.nombre','t.activo',null],
            'medicamentos' => ['Medicamentos','negocio','medicamentos m','m.nombre','m.activo',null],
            'citas' => ['Citas','negocio','citas c JOIN personas pe ON pe.id_persona=c.id_paciente',"CONCAT(pe.nombres,' ',pe.apellidos)",'c.estado','c.inicio'],
            'consultas' => ['Consultas','negocio','consultas c JOIN personas pe ON pe.id_persona=c.id_paciente',"CONCAT(pe.nombres,' ',pe.apellidos)",'c.estado','c.fecha_atencion'],
            'estudios' => ['Estudios','negocio','estudios e JOIN consultas c ON c.id_consulta=e.id_consulta JOIN personas pe ON pe.id_persona=c.id_paciente JOIN tipos_estudio t ON t.id_tipo_estudio=e.id_tipo_estudio',"t.nombre",'e.estado','e.fecha_estudio'],
            'informes' => ['Informes','negocio','informes i JOIN consultas c ON c.id_consulta=i.id_consulta JOIN personas pe ON pe.id_persona=c.id_paciente','i.tipo','i.tipo',null],
            'imagenes' => ['Imágenes de estudios','negocio','imagenes_estudio i JOIN estudios e ON e.id_estudio=i.id_estudio JOIN consultas c ON c.id_consulta=e.id_consulta JOIN personas pe ON pe.id_persona=c.id_paciente',"COALESCE(i.descripcion,'Imagen de estudio')","COALESCE(i.tipo_mime,'Sin tipo')",'i.fecha_registro'],
            'prescripciones' => ['Prescripciones','negocio','prescripciones p JOIN consultas c ON c.id_consulta=p.id_consulta JOIN personas pe ON pe.id_persona=c.id_paciente',"CONCAT('Prescripción #',p.id_prescripcion)","'Registrada'",'p.fecha_prescripcion'],
            'documentos' => ['Reposos y constancias','negocio','documentos_clinicos d JOIN consultas c ON c.id_consulta=d.id_consulta JOIN personas pe ON pe.id_persona=c.id_paciente','d.tipo','d.estado','d.fecha_emision'],
            'historia' => ['Historias clínicas','negocio','(SELECT p.numero_historia, pe.nombres, pe.apellidos, pe.activo, pe.fecha_registro FROM pacientes p JOIN personas pe ON pe.id_persona=p.id_persona WHERE p.numero_historia IS NOT NULL) h',"CONCAT(h.numero_historia,' · ',h.nombres,' ',h.apellidos)",'h.activo','h.fecha_registro'],
            'cobros_clinica' => ['Cobros y saldos','negocio','vista_estado_cobro v','v.concepto','v.estado_pago',null],
            'cargos_clinica' => ['Cargos a pacientes','negocio','cargos_paciente c JOIN personas pe ON pe.id_persona=c.id_paciente','c.concepto','c.estado','c.fecha_cargo'],
            'pagos_clinica' => ['Pagos de pacientes','negocio','pagos_paciente p JOIN personas pe ON pe.id_persona=p.id_paciente JOIN metodos_pago_clinica mp ON mp.id_metodo=p.id_metodo',"CONCAT('Pago #',p.id_pago)",'p.estado','p.fecha_pago'],
            'servicios_clinica' => ['Servicios y tarifas','negocio','servicios_clinica s','s.nombre','s.activo',null],
            'metodos_pago_clinica' => ['Métodos de pago','negocio','metodos_pago_clinica m','m.nombre','m.activo',null],
            'insumos_clinica' => ['Insumos y stock','negocio','insumos_clinica i JOIN vista_stock_insumos s ON s.id_insumo=i.id_insumo','i.nombre','i.activo',null],
            'movimientos_insumo_clinica' => ['Movimientos de insumos','negocio','movimientos_insumo m JOIN insumos_clinica i ON i.id_insumo=m.id_insumo',"CONCAT('Movimiento #',m.id_movimiento)",'m.tipo','m.fecha_movimiento'],
            'compras_insumos_clinica' => ['Compras de insumos','negocio','compras_insumos c JOIN proveedores_clinica p ON p.id_proveedor=c.id_proveedor',"CONCAT('Compra #',c.id_compra)",'c.estado','c.fecha_compra'],
            'proveedores_clinica' => ['Proveedores clínicos','negocio','proveedores_clinica p','p.nombre','p.activo',null],
            'seguridad_clinica' => ['Seguridad','seguridad','modulos m','m.nombre_modulo','m.status',null],
            'usuarios_clinica' => ['Usuarios','seguridad','usuarios u','u.nombre_usuario','u.status',null],
            'roles_clinica' => ['Roles','seguridad','roles r','r.nombre_rol','r.status',null],
            'permisos_clinica' => ['Permisos','seguridad','permisos p','p.nombre_permiso','p.tipo',null],
            'modulos_clinica' => ['Módulos','seguridad','modulos m','m.nombre_modulo','m.status',null],
            'accesos_clinica' => ['Accesos','seguridad','accesos a',"CONCAT('Acceso #',a.id_accesos)",'a.status',null],
            'bitacora_clinica' => ['Bitácora','seguridad','bitacoras b',"CONCAT(b.modulo,' · ',b.accion)",'b.accion','b.fecha_bitacora'],
            'notificaciones_clinica' => ['Notificaciones','seguridad','notificaciones n','n.titulo','n.leido','n.fecha_notificacion'],
        ];
    }

    private static function columnasTabla(string $clave, string $label, string $grupo, ?string $fecha): array
    {
        $persona = "CONCAT(pe.nombres,' ',pe.apellidos)";
        $estado = in_array($clave, ['pacientes','profesionales','tipos_estudio','medicamentos','historia','servicios_clinica','metodos_pago_clinica','insumos_clinica','proveedores_clinica','usuarios_clinica','roles_clinica','modulos_clinica','accesos_clinica','seguridad_clinica'], true)
            ? "CASE WHEN $grupo = 1 THEN 'Activo' ELSE 'Inactivo' END"
            : "CAST($grupo AS CHAR)";
        $basicas = ['Registro' => $label, 'Estado / tipo' => $estado];
        if ($fecha !== null) $basicas['Fecha'] = $fecha;
        return match ($clave) {
            'pacientes' => ['Documento' => "CONCAT_WS(' ',pe.tipo_documento,pe.numero_documento)", 'Paciente' => $persona, 'Teléfono' => 'pe.telefono', 'Historia' => 'p.numero_historia', 'Registro' => 'pe.fecha_registro'],
            'profesionales' => ['Documento' => "CONCAT_WS(' ',pe.tipo_documento,pe.numero_documento)", 'Profesional' => $persona, 'Especialidad' => 'p.especialidad', 'Teléfono' => 'pe.telefono', 'Registro' => 'pe.fecha_registro'],
            'tipos_estudio' => ['Tipo de estudio' => 't.nombre', 'Descripción' => 't.descripcion', 'Estado' => $estado],
            'medicamentos' => ['Medicamento' => 'm.nombre', 'Presentación' => 'm.presentacion', 'Estado' => $estado],
            'citas' => ['Paciente' => $persona, 'Motivo' => 'c.motivo', 'Estado' => 'c.estado', 'Fecha' => 'c.inicio'],
            'consultas' => ['Paciente' => $persona, 'Motivo' => 'c.motivo', 'Estado' => 'c.estado', 'Fecha' => 'c.fecha_atencion'],
            'estudios' => ['Paciente' => $persona, 'Estudio' => 't.nombre', 'Estado' => 'e.estado', 'Fecha' => 'e.fecha_estudio'],
            'informes' => ['Paciente' => $persona, 'Tipo de informe' => 'i.tipo', 'Consulta' => 'c.fecha_atencion'],
            'imagenes' => ['Paciente' => $persona, 'Descripción' => 'i.descripcion', 'Tipo' => 'i.tipo_mime', 'Registro' => 'i.fecha_registro'],
            'prescripciones' => ['Paciente' => $persona, 'Consulta' => 'c.fecha_atencion', 'Prescripción' => 'p.id_prescripcion', 'Fecha' => 'p.fecha_prescripcion'],
            'documentos' => ['Paciente' => $persona, 'Documento' => 'd.tipo', 'Estado' => 'd.estado', 'Emisión' => 'd.fecha_emision'],
            'historia' => ['Historia' => 'h.numero_historia', 'Paciente' => "CONCAT(h.nombres,' ',h.apellidos)", 'Estado' => $estado, 'Registro' => 'h.fecha_registro'],
            'cobros_clinica' => ['Concepto' => 'v.concepto', 'Cargo USD' => 'v.total_cargo', 'Pagado USD' => 'v.pagado', 'Pendiente USD' => 'v.pendiente', 'Estado' => 'v.estado_pago'],
            'cargos_clinica' => ['Paciente' => $persona, 'Concepto' => 'c.concepto', 'Total USD' => 'c.cantidad * c.precio_unitario_usd', 'Estado' => 'c.estado', 'Fecha' => 'c.fecha_cargo'],
            'pagos_clinica' => ['Paciente' => $persona, 'Método' => 'mp.nombre', 'Monto USD' => 'p.monto_usd', 'Estado' => 'p.estado', 'Fecha' => 'p.fecha_pago'],
            'servicios_clinica' => ['Servicio' => 's.nombre', 'Precio USD' => 's.precio_usd', 'Estado' => $estado],
            'metodos_pago_clinica' => ['Método de pago' => 'm.nombre', 'Estado' => $estado],
            'insumos_clinica' => ['Insumo' => 'i.nombre', 'Unidad' => 'i.unidad', 'Stock' => 's.stock_actual', 'Mínimo' => 'i.stock_minimo', 'Estado' => $estado],
            'movimientos_insumo_clinica' => ['Insumo' => 'i.nombre', 'Tipo' => 'm.tipo', 'Cantidad' => 'm.cantidad_firmada', 'Fecha' => 'm.fecha_movimiento'],
            'compras_insumos_clinica' => ['Proveedor' => 'p.nombre', 'Factura' => 'c.numero_factura', 'Estado' => 'c.estado', 'Fecha' => 'c.fecha_compra'],
            'proveedores_clinica' => ['Proveedor' => 'p.nombre', 'Teléfono' => 'p.telefono', 'Correo' => 'p.correo', 'Estado' => $estado],
            'usuarios_clinica' => ['Usuario' => 'u.nombre_usuario', 'Correo' => 'u.email_usuario', 'Estado' => $estado, 'Registro' => 'u.fecha_registro'],
            'roles_clinica' => ['Rol' => 'r.nombre_rol', 'Descripción' => 'r.descripcion', 'Estado' => $estado],
            'permisos_clinica' => ['Permiso' => 'p.nombre_permiso', 'Tipo' => 'p.tipo'],
            'modulos_clinica', 'seguridad_clinica' => ['Módulo' => 'm.nombre_modulo', 'Tipo' => 'm.tipo_modulo', 'Ruta' => 'm.ruta', 'Estado' => $estado],
            'accesos_clinica' => ['Rol' => 'a.id_rol', 'Módulo' => 'a.id_modulo', 'Permiso' => 'a.id_permiso', 'Estado' => $estado],
            'bitacora_clinica' => ['Módulo' => 'b.modulo', 'Acción' => 'b.accion', 'Fecha' => 'b.fecha_bitacora'],
            'notificaciones_clinica' => ['Título' => 'n.titulo', 'Tipo' => 'n.tipo', 'Leído' => "CASE WHEN n.leido = 1 THEN 'Sí' ELSE 'No' END", 'Fecha' => 'n.fecha_notificacion'],
            default => $basicas,
        };
    }

    public static function consultar(PDO $negocio, ?PDO $seguridad, string $modulo, ?string $inicio = null, ?string $fin = null, bool $incluirFilas = false): array
    {
        $definiciones = self::definiciones();
        $elegidos = $modulo === 'todos' ? $definiciones : (isset($definiciones[$modulo]) ? [$modulo => $definiciones[$modulo]] : []);
        $resultado = [];
        foreach ($elegidos as $clave => [$titulo,$base,$from,$label,$grupo,$fecha]) {
            try {
                $db = $base === 'seguridad' ? $seguridad : $negocio;
                if (!$db) throw new \RuntimeException('Base no disponible');
                $filtrado = $fecha !== null && $inicio !== null && $fin !== null;
                $where = $filtrado ? " WHERE $fecha >= :inicio AND $fecha < :fin" : '';
                $params = $filtrado ? ['inicio' => $inicio, 'fin' => $fin] : [];
                $leer = static function (string $sql) use ($db, $params): array {
                    $stmt = $db->prepare($sql); $stmt->execute($params); return $stmt->fetchAll(PDO::FETCH_ASSOC);
                };
                $total = (int) ($leer("SELECT COUNT(*) total FROM $from$where")[0]['total'] ?? 0);
                $estados = $leer("SELECT CAST($grupo AS CHAR) etiqueta, COUNT(*) total FROM $from$where GROUP BY $grupo ORDER BY total DESC LIMIT 12");
                $recientes = $leer("SELECT $label AS etiqueta" . ($fecha ? ", $fecha AS fecha" : ', NULL AS fecha') . " FROM $from$where ORDER BY " . ($fecha ?: $label) . " DESC LIMIT 15");
                $tendencia = $filtrado ? $leer("SELECT DATE_FORMAT($fecha,'%Y-%m') etiqueta, COUNT(*) total FROM $from$where GROUP BY DATE_FORMAT($fecha,'%Y-%m') ORDER BY etiqueta") : ($fecha ? $db->query("SELECT DATE_FORMAT($fecha,'%Y-%m') etiqueta, COUNT(*) total FROM $from WHERE $fecha >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH) GROUP BY DATE_FORMAT($fecha,'%Y-%m') ORDER BY etiqueta")->fetchAll(PDO::FETCH_ASSOC) : []);
                $sinFecha = $fecha === null;
                $columnas = []; $filas = [];
                if ($incluirFilas) {
                    $expresiones = self::columnasTabla($clave, $label, $grupo, $fecha);
                    $columnasCompatibles = [
                        'cargos_clinica' => ['cargos_paciente', 'precio_unitario_usd', 'precio_unitario', 'c.'],
                        'pagos_clinica' => ['pagos_paciente', 'monto_usd', 'monto', 'p.'],
                        'servicios_clinica' => ['servicios_clinica', 'precio_usd', 'precio_referencia', 's.'],
                    ];
                    if (isset($columnasCompatibles[$clave])) {
                        [$tabla, $actual, $anterior, $alias] = $columnasCompatibles[$clave];
                        $campos = $db->query("SHOW COLUMNS FROM $tabla")->fetchAll(PDO::FETCH_COLUMN);
                        if (!in_array($actual, $campos, true)) {
                            foreach ($expresiones as &$expresion) $expresion = str_replace($alias . $actual, $alias . $anterior, $expresion);
                            unset($expresion);
                        }
                    }
                    $columnas = array_keys($expresiones);
                    $seleccion = [];
                    foreach (array_values($expresiones) as $indice => $expresion) $seleccion[] = "$expresion AS c$indice";
                    $filas = $leer('SELECT ' . implode(', ', $seleccion) . " FROM $from$where ORDER BY " . ($fecha ?: $label) . ' DESC');
                }
                $resultado[$clave] = compact('titulo','total','estados','recientes','tendencia','sinFecha','columnas','filas');
            } catch (\Throwable $e) {
                error_log('Reporte de ' . $clave . ': ' . $e->getMessage());
                $resultado[$clave] = ['titulo'=>$titulo,'error'=>'Datos no disponibles para este módulo.'];
            }
        }
        return $resultado;
    }
}
