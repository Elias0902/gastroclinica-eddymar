<?php

namespace App\Natys\Models;

/** Campos permitidos en formularios; nunca se construyen nombres SQL desde la petición. */
final class FormulariosClinicos
{
    private static function f(string $label, string $type = 'text', bool $required = false, ?string $source = null, array $options = [], string $section = ''): array
    {
        return compact('label', 'type', 'required', 'source', 'options', 'section');
    }

    public static function todos(): array
    {
        require_once dirname(__DIR__) . '/utils/ContenidoInforme.php';
        $contenidoInforme = [];
        foreach (\App\Natys\utils\ContenidoInforme::SECCIONES as $clave => $titulo) {
            if ($clave === 'citologia') {
                $contenidoInforme[$clave] = self::f('Se tomó citología', 'checkbox', options: ['true'=>'Sí','false'=>'No','si'=>'Sí','no'=>'No','pendiente'=>'Pendiente','no_aplica'=>'No aplica'], section: 'Procedimientos y estudios complementarios');
            } elseif ($clave === 'colposcopia_estado') {
                $contenidoInforme[$clave] = self::f('Colposcopia', 'select', options: ['normal'=>'Normal','alterada'=>'Alterada','no_realizada'=>'No realizada']);
            } elseif ($clave === 'mamario') {
                $contenidoInforme[$clave] = self::f('Conclusión del ecosonograma mamario (si se realizó)', 'textarea');
            } elseif ($clave === 'colposcopia_motivo') {
                $contenidoInforme[$clave] = self::f($titulo . ' (describir si es alterada)', 'textarea');
            } else {
                $contenidoInforme[$clave] = self::f($titulo, 'textarea', section: $clave === 'resumen_clinico' ? 'Hallazgos y atención' : '');
            }
        }
        $persona = [
            'nombres' => self::f('Nombres', 'text', true, section: 'Identidad'),
            'apellidos' => self::f('Apellidos', 'text', true),
            'tipo_documento' => self::f('Tipo de documento', 'select', false, options: ['CI' => 'Cédula', 'P' => 'Pasaporte', 'Otro' => 'Otro']),
            'numero_documento' => self::f('Número de documento'),
            'fecha_nacimiento' => self::f('Fecha de nacimiento', 'date'),
            'telefono' => self::f('Teléfono', section: 'Contacto'),
            'correo' => self::f('Correo electrónico', 'email'),
            'direccion' => self::f('Dirección', 'textarea'),
        ];
        $paciente = $persona;
        $paciente['fecha_nacimiento'] = self::f('Fecha de nacimiento', 'date', true);

        return [
            'pacientes' => ['db' => 'negocio', 'table' => 'pacientes', 'pk' => 'id_persona', 'active_table' => 'personas', 'active_pk' => 'id_persona', 'active' => 'activo', 'special' => 'paciente', 'fields' => $paciente + [
                'numero_historia' => self::f('Número de historia', section: 'Ficha clínica'),
                'ocupacion' => self::f('Ocupación'),
                'sexo' => self::f('Sexo', 'select', false, options: ['femenino'=>'Femenino','masculino'=>'Masculino','intersexual'=>'Intersexual','no_especificado'=>'No especificado']),
                'edad_menarquia' => self::f('Edad de menarquia', 'number'),
                'edad_menopausia' => self::f('Edad de menopausia', 'number'),
                'observaciones_administrativas' => self::f('Observaciones administrativas', 'textarea'),
                'representante_nombres' => self::f('Nombres del representante', section: 'Representante, si corresponde'),
                'representante_apellidos' => self::f('Apellidos del representante'),
                'representante_tipo_documento' => self::f('Tipo de documento', 'select', false, options: ['CI' => 'Cédula', 'P' => 'Pasaporte', 'Otro' => 'Otro']),
                'representante_numero_documento' => self::f('Número de documento'),
                'representante_telefono' => self::f('Teléfono'),
                'representante_correo' => self::f('Correo', 'email'),
                'parentesco_o_vinculo' => self::f('Parentesco o vínculo'),
                'alergia_sustancia' => self::f('Alergia inicial: sustancia', section: 'Antecedentes iniciales'),
                'alergia_reaccion' => self::f('Reacción', 'textarea'),
                'antecedente_categoria' => self::f('Categoría del antecedente'),
                'antecedente_descripcion' => self::f('Descripción del antecedente', 'textarea'),
            ]],
            'profesionales' => ['db' => 'negocio', 'table' => 'profesionales', 'pk' => 'id_persona', 'active_table' => 'personas', 'active_pk' => 'id_persona', 'active' => 'activo', 'special' => 'profesional', 'fields' => $persona + [
                'numero_mpps' => self::f('Número MPPS', section: 'Ejercicio profesional'),
                'numero_colegio' => self::f('Número de colegio'),
                'especialidad' => self::f('Especialidad'),
            ]],
            'tipos_estudio' => ['db' => 'negocio', 'table' => 'tipos_estudio', 'pk' => 'id_tipo_estudio', 'active' => 'activo', 'fields' => [
                'nombre' => self::f('Tipo de estudio', 'text', true), 'descripcion' => self::f('Descripción', 'textarea'),
            ]],
            'medicamentos' => ['db' => 'negocio', 'table' => 'medicamentos', 'pk' => 'id_medicamento', 'active' => 'activo', 'fields' => [
                'nombre' => self::f('Medicamento', 'text', true), 'presentacion' => self::f('Presentación'),
            ]],
            'anotaciones_historia' => ['db' => 'negocio', 'table' => 'entradas_historia', 'pk' => 'id_entrada', 'active' => 'activo', 'fields' => [
                'id_paciente' => self::f('Paciente', 'select', true, 'pacientes'),
                'id_profesional' => self::f('Profesional', 'select', true, 'profesionales'),
                'fecha' => self::f('Fecha de la anotación', 'datetime-local', true),
                'titulo' => self::f('Título / evento clínico', 'text', true),
                'contenido' => self::f('Anotación de historia clínica', 'textarea', true),
            ]],
            'citas' => ['db' => 'negocio', 'table' => 'citas', 'pk' => 'id_cita', 'active' => 'activo', 'fields' => [
                'id_paciente' => self::f('Paciente', 'select', true, 'pacientes'),
                'id_profesional' => self::f('Profesional', 'select', true, 'profesionales'),
                'inicio' => self::f('Inicio', 'datetime-local', true), 'fin' => self::f('Fin', 'datetime-local'),
                'estado' => self::f('Estado de la cita', 'select', true, options: array_combine(['programada','confirmada','atendida','cancelada','no_asistio'], ['Programada','Confirmada','Atendida','Cancelada','No asistió'])),
                'motivo' => self::f('Motivo', 'textarea'), 'observaciones' => self::f('Observaciones', 'textarea'),
            ]],
            'consultas' => ['db' => 'negocio', 'table' => 'consultas', 'pk' => 'id_consulta', 'active' => 'activo', 'special' => 'consulta', 'fields' => [
                'id_paciente' => self::f('Paciente', 'select', true, 'pacientes'),
                'id_profesional' => self::f('Profesional', 'select', true, 'profesionales'),
                'id_cita' => self::f('Cita vinculada', 'select', false, 'citas'),
                'fecha_atencion' => self::f('Fecha de atención', 'datetime-local', true),
                'estado' => self::f('Estado de la consulta', 'select', true, options: ['en_curso'=>'En curso','finalizada'=>'Finalizada','anulada'=>'Anulada']),
                'motivo' => self::f('Motivo', 'textarea'), 'notas' => self::f('Notas clínicas', 'textarea'),
                'referido_por' => self::f('Referida por / procedencia'),
                'antecedentes_ginecologicos' => self::f('Antecedentes ginecológicos', 'textarea', section: 'Antecedentes de esta atención'),
                'antecedentes_obstetricos' => self::f('Antecedentes obstétricos', 'textarea'),
                'altura_cm' => self::f('Altura (cm)', 'number', section: 'Evaluación'), 'peso_kg' => self::f('Peso (kg)', 'number'),
                'tension_sistolica' => self::f('Tensión sistólica', 'number'), 'tension_diastolica' => self::f('Tensión diastólica', 'number'),
                'fecha_ultima_menstruacion' => self::f('Última menstruación', 'date'),
                'gestas' => self::f('Gestas', 'number'), 'cesareas' => self::f('Cesáreas', 'number'), 'abortos' => self::f('Abortos', 'number'),
                'partos' => self::f('Partos', 'number'),
                'examen_fisico' => self::f('Examen físico', 'textarea', section: 'Examen físico'),
                'evaluacion_observaciones' => self::f('Observaciones de evaluación', 'textarea'),
                'diagnostico_clinico' => self::f('Diagnóstico clínico', 'textarea', section: 'Diagnóstico y plan'),
                'recomendaciones' => self::f('Recomendaciones', 'textarea'),
                'proxima_cita' => self::f('Próxima cita indicada', 'datetime-local'),
                'procedimiento_proxima_visita' => self::f('Procedimiento previsto para la próxima visita', 'textarea'),
            ]],
            'estudios' => ['db' => 'negocio', 'table' => 'estudios', 'pk' => 'id_estudio', 'active' => 'activo', 'special' => 'estudio', 'fields' => [
                'id_consulta' => self::f('Consulta', 'select', true, 'consultas'),
                'id_tipo_estudio' => self::f('Tipo de estudio', 'select', true, 'tipos_estudio'),
                'fecha_estudio' => self::f('Fecha del estudio', 'datetime-local', true),
                'estado' => self::f('Estado del estudio', 'select', true, options: ['pendiente'=>'Pendiente','realizado'=>'Realizado','anulado'=>'Anulado']),
                'observaciones' => self::f('Observaciones', 'textarea'),
                'mediciones_estudio_json' => self::f('Mediciones anatómicas', 'hidden'),
                'revision_anatomia' => self::f('Revisión de medidas', 'hidden'),
            ]],
            'informes' => ['db' => 'negocio', 'table' => 'informes', 'pk' => 'id_informe', 'active' => 'activo', 'special' => 'informe', 'fields' => [
                'id_consulta' => self::f('Consulta', 'select', true, 'consultas'), 'tipo' => self::f('Tipo de informe', 'text', true),
                ...$contenidoInforme,
                'diagnosticos_texto' => self::f('Diagnósticos (uno por línea)', 'textarea', section: 'Resultados del informe'),
                'mediciones_json' => self::f('Mediciones y referencias', 'hidden'),
                'conclusion' => self::f('Conclusión', 'textarea', false, section: 'Versión del informe'),
                'recomendaciones' => self::f('Recomendaciones', 'textarea'),
            ]],
            'imagenes' => ['db' => 'negocio', 'table' => 'imagenes_estudio', 'pk' => 'id_imagen', 'active' => 'activo', 'special' => 'imagen', 'fields' => [
                'id_estudio' => self::f('Estudio', 'select', true, 'estudios'),
                'archivo' => self::f('Imagen clínica', 'file'), 'descripcion' => self::f('Descripción'),
            ]],
            'prescripciones' => ['db' => 'negocio', 'table' => 'prescripciones', 'pk' => 'id_prescripcion', 'active' => 'activo', 'special' => 'prescripcion', 'fields' => [
                'id_consulta' => self::f('Consulta', 'select', true, 'consultas'),
                'fecha_prescripcion' => self::f('Fecha', 'datetime-local', true), 'observaciones' => self::f('Observaciones', 'textarea'),
                'id_medicamento' => self::f('Medicamento', 'select', true, 'medicamentos', section: 'Indicación inicial'),
                'indicacion' => self::f('Indicación', 'textarea', true), 'dosis' => self::f('Dosis'),
                'via_administracion' => self::f('Vía de administración'), 'frecuencia' => self::f('Frecuencia'), 'duracion' => self::f('Duración'),
            ]],
            'documentos' => ['db' => 'negocio', 'table' => 'documentos_clinicos', 'pk' => 'id_documento', 'active' => 'activo', 'fields' => [
                'id_consulta' => self::f('Consulta', 'select', true, 'consultas'),
                'tipo' => self::f('Tipo', 'select', true, options: ['reposo'=>'Reposo','constancia'=>'Constancia','indicacion'=>'Indicación','otro'=>'Otro']),
                'contenido' => self::f('Contenido', 'textarea', true),
                'fecha_emision' => self::f('Fecha de emisión', 'datetime-local'), 'fecha_desde' => self::f('Desde', 'date'), 'fecha_hasta' => self::f('Hasta', 'date'),
                'estado' => self::f('Estado', 'select', true, options: ['borrador'=>'Borrador','emitido'=>'Emitido','anulado'=>'Anulado']),
            ]],
            'usuarios_clinica' => ['db' => 'seguridad', 'table' => 'usuarios', 'pk' => 'id_usuario', 'active' => 'status', 'special' => 'usuario', 'fields' => [
                'nombre_usuario' => self::f('Usuario', 'text', true), 'email_usuario' => self::f('Correo', 'email', true),
                'password_usuario' => self::f('Contraseña nueva', 'password'),
                'id_rol_usuario' => self::f('Rol', 'select', true, 'roles'),
                'email_verificado' => self::f('Correo verificado', 'select', true, options: ['0'=>'No','1'=>'Sí']),
            ]],
            'roles_clinica' => ['db' => 'seguridad', 'table' => 'roles', 'pk' => 'id_rol', 'active' => 'status', 'fields' => [
                'nombre_rol' => self::f('Rol', 'text', true), 'descripcion' => self::f('Descripción', 'textarea'),
            ]],
            'permisos_clinica' => ['db' => 'seguridad', 'table' => 'permisos', 'pk' => 'id_permisos', 'active' => 'status', 'fields' => [
                'nombre_permiso' => self::f('Permiso', 'text', true), 'tipo' => self::f('Tipo', 'select', true, options: ['CRUD'=>'CRUD','Especial'=>'Especial']),
            ]],
            'modulos_clinica' => ['db' => 'seguridad', 'table' => 'modulos', 'pk' => 'id_modulo', 'active' => 'status', 'fields' => [
                'nombre_modulo' => self::f('Módulo', 'text', true), 'descripcion' => self::f('Descripción', 'textarea'),
                'tipo_modulo' => self::f('Tipo', 'select', true, options: ['Seguridad'=>'Seguridad','Negocio'=>'Negocio']),
                'ruta' => self::f('Ruta'), 'icono' => self::f('Icono'),
            ]],
            'accesos_clinica' => ['db' => 'seguridad', 'table' => 'accesos', 'pk' => 'id_accesos', 'active' => 'status', 'fields' => [
                'id_rol' => self::f('Rol', 'select', true, 'roles'), 'id_modulo' => self::f('Módulo', 'select', true, 'modulos'),
                'id_permiso' => self::f('Permiso', 'select', true, 'permisos'),
            ]],
            'cargos_clinica' => ['db' => 'negocio', 'table' => 'cargos_paciente', 'pk' => 'id_cargo', 'special' => 'cargo_financiero', 'fields' => [
                'id_paciente' => self::f('Paciente', 'select', true, 'pacientes'),
                'id_consulta' => self::f('Consulta relacionada', 'select', false, 'consultas'),
                'id_estudio' => self::f('Estudio relacionado', 'select', false, 'estudios'),
                'id_servicio' => self::f('Servicio de referencia', 'select', false, 'servicios'),
                'concepto' => self::f('Concepto', 'text', true, section: 'Cargo en USD'),
                'cantidad' => self::f('Cantidad', 'number', true),
                'precio_unitario_usd' => self::f('Precio unitario USD', 'number', true),
                'fecha_cargo' => self::f('Fecha del cargo', 'datetime-local', true),
                'observaciones' => self::f('Observaciones', 'textarea'),
            ]],
            'pagos_clinica' => ['db' => 'negocio', 'table' => 'pagos_paciente', 'pk' => 'id_pago', 'special' => 'pago_financiero', 'fields' => [
                'id_paciente' => self::f('Paciente', 'select', true, 'pacientes'),
                'id_metodo' => self::f('Método de pago', 'select', true, 'metodos_pago'),
                'monto_usd' => self::f('Monto recibido USD', 'number', true),
                'fecha_pago' => self::f('Fecha del pago', 'datetime-local', true),
                'referencia' => self::f('Referencia'),
                'observaciones' => self::f('Observaciones', 'textarea'),
            ]],
            'movimientos_insumo_clinica' => ['db' => 'negocio', 'table' => 'movimientos_insumo', 'pk' => 'id_movimiento', 'special' => 'movimiento_financiero', 'fields' => [
                'id_insumo' => self::f('Insumo', 'select', true, 'insumos'),
                'tipo' => self::f('Tipo de movimiento', 'select', true, options: ['consumo'=>'Consumo','devolucion'=>'Devolución','ajuste'=>'Ajuste']),
                'direccion' => self::f('Sentido del ajuste', 'select', false, options: ['entrada'=>'Entrada','salida'=>'Salida']),
                'cantidad' => self::f('Cantidad', 'number', true),
                'fecha_movimiento' => self::f('Fecha', 'datetime-local', true),
                'id_consulta' => self::f('Consulta relacionada', 'select', false, 'consultas'),
                'id_estudio' => self::f('Estudio relacionado', 'select', false, 'estudios'),
                'motivo' => self::f('Motivo', 'textarea'),
            ]],
            'compras_insumos_clinica' => ['db' => 'negocio', 'table' => 'compras_insumos', 'pk' => 'id_compra', 'special' => 'compra_financiera', 'fields' => [
                'id_proveedor' => self::f('Proveedor', 'select', true, 'proveedores'),
                'fecha_compra' => self::f('Fecha de compra', 'datetime-local', true),
                'numero_factura' => self::f('Número de factura'),
                'observaciones' => self::f('Observaciones', 'textarea'),
            ]],
            'servicios_clinica' => ['db' => 'negocio', 'table' => 'servicios_clinica', 'pk' => 'id_servicio', 'active' => 'activo', 'special' => 'servicio', 'fields' => [
                'nombre' => self::f('Servicio', 'text', true), 'descripcion' => self::f('Descripción', 'textarea'),
                'precio_usd' => self::f('Precio en USD', 'number', true),
                'imagen' => self::f('Imagen del servicio', 'file'),
            ]],
            'metodos_pago_clinica' => ['db' => 'negocio', 'table' => 'metodos_pago_clinica', 'pk' => 'id_metodo', 'active' => 'activo', 'fields' => [
                'nombre' => self::f('Método de pago', 'text', true),
            ]],
            'insumos_clinica' => ['db' => 'negocio', 'table' => 'insumos_clinica', 'pk' => 'id_insumo', 'active' => 'activo', 'fields' => [
                'nombre' => self::f('Insumo', 'text', true), 'unidad' => self::f('Unidad', 'text', true),
                'stock_minimo' => self::f('Stock mínimo', 'number', true),
            ]],
            'proveedores_clinica' => ['db' => 'negocio', 'table' => 'proveedores_clinica', 'pk' => 'id_proveedor', 'active' => 'activo', 'fields' => [
                'nombre' => self::f('Proveedor', 'text', true), 'documento' => self::f('Documento fiscal'),
                'telefono' => self::f('Teléfono'), 'correo' => self::f('Correo', 'email'),
            ]],
        ];
    }

    public static function modulo(string $ruta): ?array
    {
        return self::todos()[$ruta] ?? null;
    }
}
