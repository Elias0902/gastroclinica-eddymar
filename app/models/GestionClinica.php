<?php

namespace App\Natys\Models;

use DateTimeImmutable;
use PDO;
use PDOException;

/** Escritura controlada para los formularios clínicos. */
class GestionClinica extends Conexion
{
    public function __construct()
    {
        // La conexión se abre solo al esquema requerido.
    }

    public function manejarAccion($action, $datos = null): array
    {
        $modulo = is_array($datos) ? (string) ($datos['modulo'] ?? '') : '';
        $config = FormulariosClinicos::modulo($modulo);
        if ($config === null) {
            return ['status' => false, 'msj' => 'Formulario no disponible.'];
        }

        try {
            return match ($action) {
                'opciones' => ['status' => true, 'data' => $this->opciones($config)],
                'obtener' => ['status' => true, 'data' => $this->obtener($config, (int) ($datos['id'] ?? 0))],
                'registrar' => $this->guardar($config, $datos['campos'] ?? [], 0, $datos['archivos'] ?? [], (int) ($datos['usuario_actual'] ?? 0)),
                'modificar' => $this->guardar($config, $datos['campos'] ?? [], (int) ($datos['id'] ?? 0), $datos['archivos'] ?? [], (int) ($datos['usuario_actual'] ?? 0)),
                'estado' => $this->cambiarEstado($config, (int) ($datos['id'] ?? 0), (int) ($datos['valor'] ?? -1), (int) ($datos['usuario_actual'] ?? 0)),
                default => ['status' => false, 'msj' => 'Acción inválida.'],
            };
        } catch (PDOException $e) {
            return $this->errorConsulta($e);
        } catch (\InvalidArgumentException $e) {
            return ['status' => false, 'msj' => $e->getMessage()];
        }
    }

    private function conexion(array $config): PDO
    {
        static $negocio = null;
        static $seguridad = null;
        if ($config['db'] === 'negocio') {
            return $negocio ??= new PDO(natysMariaDbDsn(DB_HOST_NEGOCIO, DB_PORT_NEGOCIO, DB_NAME_NEGOCIO), DB_USER_NEGOCIO, DB_PASS_NEGOCIO, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
        }
        return $seguridad ??= new PDO(natysMariaDbDsn(DB_HOST_SECURITY, DB_PORT_SECURITY, DB_NAME_SECURITY), DB_USER_SECURITY, DB_PASS_SECURITY, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 3]);
    }

    private function opciones(array $config): array
    {
        $fuentes = [];
        foreach ($config['fields'] as $campo) {
            if (!empty($campo['source'])) {
                $fuentes[$campo['source']] = true;
            }
        }
        $consultas = [
            'pacientes' => ['negocio', "SELECT p.id_persona, CONCAT(pe.nombres, ' ', pe.apellidos, ' · ', COALESCE(p.numero_historia, 'Sin historia')) FROM pacientes p JOIN personas pe ON pe.id_persona = p.id_persona WHERE pe.activo = 1 ORDER BY pe.apellidos, pe.nombres"],
            'profesionales' => ['negocio', "SELECT pr.id_persona, CONCAT(pe.nombres, ' ', pe.apellidos) FROM profesionales pr JOIN personas pe ON pe.id_persona = pr.id_persona WHERE pe.activo = 1 ORDER BY pe.apellidos, pe.nombres"],
            'citas' => ['negocio', "SELECT c.id_cita, CONCAT('#', c.id_cita, ' · ', pe.nombres, ' ', pe.apellidos, ' · ', c.inicio) FROM citas c JOIN personas pe ON pe.id_persona = c.id_paciente ORDER BY c.inicio DESC LIMIT 300"],
            'consultas' => ['negocio', "SELECT c.id_consulta, CONCAT('#', c.id_consulta, ' · ', pe.nombres, ' ', pe.apellidos, ' · ', c.fecha_atencion) FROM consultas c JOIN personas pe ON pe.id_persona = c.id_paciente ORDER BY c.fecha_atencion DESC LIMIT 300"],
            'estudios' => ['negocio', "SELECT e.id_estudio, CONCAT('#', e.id_estudio, ' · ', te.nombre, ' · ', pe.nombres, ' ', pe.apellidos) FROM estudios e JOIN tipos_estudio te ON te.id_tipo_estudio = e.id_tipo_estudio JOIN consultas c ON c.id_consulta = e.id_consulta JOIN personas pe ON pe.id_persona = c.id_paciente ORDER BY e.fecha_estudio DESC LIMIT 300"],
            'tipos_estudio' => ['negocio', 'SELECT id_tipo_estudio, nombre FROM tipos_estudio WHERE activo = 1 ORDER BY nombre'],
            'medicamentos' => ['negocio', 'SELECT id_medicamento, nombre FROM medicamentos WHERE activo = 1 ORDER BY nombre'],
            'usuarios' => ['seguridad', 'SELECT id_usuario, nombre_usuario FROM usuarios WHERE status = 1 ORDER BY nombre_usuario'],
            'roles' => ['seguridad', 'SELECT id_rol, nombre_rol FROM roles WHERE status = 1 ORDER BY nombre_rol'],
            'modulos' => ['seguridad', 'SELECT id_modulo, nombre_modulo FROM modulos WHERE status = 1 ORDER BY nombre_modulo'],
            'permisos' => ['seguridad', 'SELECT id_permisos, nombre_permiso FROM permisos ORDER BY nombre_permiso'],
        ];
        $resultado = [];
        foreach (array_keys($fuentes) as $fuente) {
            if (!isset($consultas[$fuente])) {
                continue;
            }
            [$base, $sql] = $consultas[$fuente];
            $conexion = $this->conexion(['db' => $base]);
            $resultado[$fuente] = $conexion->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
        }
        return $resultado;
    }

    private function obtener(array $config, int $id): array
    {
        if ($id < 1) {
            throw new \InvalidArgumentException('Registro inválido.');
        }
        $conexion = $this->conexion($config);
        if (in_array($config['special'] ?? '', ['paciente', 'profesional'], true)) {
            $sql = 'SELECT pe.*, t.* FROM personas pe JOIN ' . $config['table'] . ' t ON t.id_persona = pe.id_persona WHERE pe.id_persona = :id';
        } else {
            $sql = 'SELECT * FROM ' . $config['table'] . ' WHERE ' . $config['pk'] . ' = :id';
        }
        $sentencia = $conexion->prepare($sql);
        $sentencia->execute([':id' => $id]);
        $fila = $sentencia->fetch(PDO::FETCH_ASSOC);
        if (!$fila) {
            throw new \InvalidArgumentException('Registro no encontrado.');
        }

        switch ($config['special'] ?? '') {
            case 'paciente':
                $representante = $conexion->prepare('SELECT pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento, pe.telefono, pe.correo, rp.parentesco_o_vinculo FROM representantes_paciente rp JOIN personas pe ON pe.id_persona = rp.id_representante WHERE rp.id_paciente = :id AND (rp.fecha_fin IS NULL OR rp.fecha_fin >= CURDATE()) ORDER BY rp.id_representacion DESC LIMIT 1');
                $representante->execute([':id' => $id]);
                foreach (($representante->fetch(PDO::FETCH_ASSOC) ?: []) as $clave => $valor) {
                    $fila[$clave === 'parentesco_o_vinculo' ? $clave : 'representante_' . $clave] = $valor;
                }
                break;
            case 'consulta':
                $extra = $conexion->prepare('SELECT *, observaciones AS evaluacion_observaciones FROM evaluaciones_consulta WHERE id_consulta = :id');
                $extra->execute([':id' => $id]);
                $fila = array_merge($fila, $extra->fetch(PDO::FETCH_ASSOC) ?: []);
                break;
            case 'informe':
                $extra = $conexion->prepare('SELECT conclusion, recomendaciones FROM versiones_informe WHERE id_informe = :id ORDER BY numero_version DESC LIMIT 1');
                $extra->execute([':id' => $id]);
                $fila = array_merge($fila, $extra->fetch(PDO::FETCH_ASSOC) ?: []);
                break;
            case 'prescripcion':
                $extra = $conexion->prepare('SELECT id_medicamento, indicacion, dosis, via_administracion, frecuencia, duracion FROM detalle_prescripcion WHERE id_prescripcion = :id ORDER BY id_detalle LIMIT 1');
                $extra->execute([':id' => $id]);
                $fila = array_merge($fila, $extra->fetch(PDO::FETCH_ASSOC) ?: []);
                break;
        }

        // Nunca se devuelve un hash de contraseña o campos fuera del formulario.
        unset($fila['password_usuario']);
        return array_intersect_key($fila, $config['fields']);
    }

    private function validar(array $config, array $entrada, bool $crear): array
    {
        $resultado = [];
        foreach ($config['fields'] as $nombre => $campo) {
            if ($campo['type'] === 'file') {
                continue;
            }
            $bruto = $entrada[$nombre] ?? null;
            if ($bruto !== null && !is_scalar($bruto)) {
                throw new \InvalidArgumentException('Dato inválido en ' . $campo['label'] . '.');
            }
            $valor = trim((string) $bruto);
            if ($campo['type'] === 'password' && !$crear && $valor === '') {
                continue;
            }
            if (($campo['required'] || ($campo['type'] === 'password' && $crear)) && $valor === '') {
                throw new \InvalidArgumentException('Completa ' . $campo['label'] . '.');
            }
            if ($valor === '') {
                $resultado[$nombre] = null;
                continue;
            }
            if (mb_strlen($valor, 'UTF-8') > ($campo['type'] === 'textarea' ? 10000 : 255)) {
                throw new \InvalidArgumentException('El campo ' . $campo['label'] . ' es demasiado largo.');
            }
            if ($campo['type'] === 'email' && !filter_var($valor, FILTER_VALIDATE_EMAIL)) {
                throw new \InvalidArgumentException('Correo electrónico inválido.');
            }
            if ($campo['type'] === 'number' && (!is_numeric($valor) || (float) $valor < 0)) {
                throw new \InvalidArgumentException('Número inválido en ' . $campo['label'] . '.');
            }
            if ($campo['type'] === 'select' && $campo['source'] !== null && (!ctype_digit($valor) || (int) $valor < 1)) {
                throw new \InvalidArgumentException('Selecciona ' . $campo['label'] . '.');
            }
            if ($campo['options'] !== [] && !array_key_exists($valor, $campo['options'])) {
                throw new \InvalidArgumentException('Opción inválida en ' . $campo['label'] . '.');
            }
            if ($campo['type'] === 'date' && !self::fechaValida($valor, 'Y-m-d')) {
                throw new \InvalidArgumentException('Fecha inválida en ' . $campo['label'] . '.');
            }
            if ($campo['type'] === 'datetime-local') {
                $valor = str_replace('T', ' ', $valor);
                if (strlen($valor) === 16) {
                    $valor .= ':00';
                }
                if (!self::fechaValida($valor, 'Y-m-d H:i:s')) {
                    throw new \InvalidArgumentException('Fecha y hora inválidas en ' . $campo['label'] . '.');
                }
            }
            if ($campo['type'] === 'password' && strlen($valor) < 12) {
                throw new \InvalidArgumentException('La contraseña debe tener al menos 12 caracteres.');
            }
            $resultado[$nombre] = $valor;
        }
        return $resultado;
    }

    private static function fechaValida(string $fecha, string $formato): bool
    {
        $objeto = DateTimeImmutable::createFromFormat('!' . $formato, $fecha);
        return $objeto !== false && $objeto->format($formato) === $fecha;
    }

    private function guardar(array $config, array $entrada, int $id, array $archivos, int $usuarioActual): array
    {
        if ($id < 0 || !is_array($entrada)) {
            throw new \InvalidArgumentException('Datos de formulario inválidos.');
        }
        $crear = $id === 0;
        $datos = $this->validar($config, $entrada, $crear);
        $conexion = $this->conexion($config);
        $archivoNuevo = null;
        $conexion->beginTransaction();
        try {
            switch ($config['special'] ?? '') {
                case 'servicio':
                    $archivoNuevo = $this->guardarImagenServicio($archivos['imagen'] ?? null, $crear);
                    if ($archivoNuevo !== null) {
                        $datos['imagen'] = $archivoNuevo;
                    }
                    $datos['moneda_referencia'] = 'USD';
                    $this->validarFechasRelacionadas($config['table'], $datos);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $datos);
                    break;
                case 'paciente':
                case 'profesional':
                    $id = $this->guardarPersona($conexion, $config, $datos, $id);
                    break;
                case 'consulta':
                    $evaluacion = array_intersect_key($datos, array_flip(['altura_cm','peso_kg','tension_sistolica','tension_diastolica','fecha_ultima_menstruacion','gestas','cesareas','abortos','evaluacion_observaciones']));
                    $base = array_diff_key($datos, $evaluacion);
                    $this->validarConsultaCita($conexion, $base);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $base);
                    $evaluacion['observaciones'] = $evaluacion['evaluacion_observaciones'] ?? null;
                    unset($evaluacion['evaluacion_observaciones']);
                    if (count(array_filter($evaluacion, static fn($v) => $v !== null)) > 0) {
                        $this->escribir($conexion, 'evaluaciones_consulta', 'id_consulta', $this->existe($conexion, 'evaluaciones_consulta', 'id_consulta', $id) ? $id : 0, ['id_consulta' => $id] + $evaluacion);
                    }
                    break;
                case 'informe':
                    $version = array_intersect_key($datos, array_flip(['conclusion','recomendaciones']));
                    $base = array_diff_key($datos, $version);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $base);
                    $sentencia = $conexion->prepare('SELECT id_version, numero_version, estado FROM versiones_informe WHERE id_informe = :id ORDER BY numero_version DESC LIMIT 1');
                    $sentencia->execute([':id' => $id]);
                    $ultima = $sentencia->fetch(PDO::FETCH_ASSOC);
                    if (!$ultima) {
                        $this->escribir($conexion, 'versiones_informe', 'id_version', 0, ['id_informe' => $id, 'numero_version' => 1, 'estado' => 'borrador'] + $version);
                    } elseif ($ultima['estado'] === 'borrador') {
                        $this->escribir($conexion, 'versiones_informe', 'id_version', (int) $ultima['id_version'], $version);
                    } else {
                        $this->escribir($conexion, 'versiones_informe', 'id_version', 0, ['id_informe' => $id, 'numero_version' => (int) $ultima['numero_version'] + 1, 'estado' => 'borrador'] + $version);
                    }
                    break;
                case 'prescripcion':
                    $detalle = array_intersect_key($datos, array_flip(['id_medicamento','indicacion','dosis','via_administracion','frecuencia','duracion']));
                    $base = array_diff_key($datos, $detalle);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $base);
                    $sentencia = $conexion->prepare('SELECT id_detalle FROM detalle_prescripcion WHERE id_prescripcion = :id ORDER BY id_detalle LIMIT 1');
                    $sentencia->execute([':id' => $id]);
                    $detalleId = (int) $sentencia->fetchColumn();
                    $this->escribir($conexion, 'detalle_prescripcion', 'id_detalle', $detalleId, ['id_prescripcion' => $id] + $detalle);
                    break;
                case 'imagen':
                    $archivoNuevo = $this->guardarArchivo($archivos['archivo'] ?? null, $crear);
                    if ($archivoNuevo !== null) {
                        $datos['ruta_almacenamiento'] = $archivoNuevo;
                        $datos['tipo_mime'] = mime_content_type(dirname(__DIR__, 2) . '/' . $archivoNuevo);
                    }
                    unset($datos['archivo']);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $datos);
                    break;
                case 'usuario':
                    if (!empty($datos['password_usuario'])) {
                        $datos['password_usuario'] = password_hash($datos['password_usuario'], PASSWORD_DEFAULT);
                    } else {
                        unset($datos['password_usuario']);
                    }
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $datos);
                    break;
                default:
                    $this->validarFechasRelacionadas($config['table'], $datos);
                    $id = $this->escribir($conexion, $config['table'], $config['pk'], $id, $datos);
                    break;
            }
            if ($this->esCatalogoFinanciero($config)) {
                $this->auditarFinanzas($conexion, $config['table'], $crear ? 'registrar' : 'modificar', $id, $usuarioActual);
            }
            $conexion->commit();
            return ['status' => true, 'msj' => $crear ? 'Registro creado.' : 'Registro actualizado.', 'id' => $id];
        } catch (\Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            if ($archivoNuevo !== null) {
                @unlink(dirname(__DIR__, 2) . '/' . $archivoNuevo);
            }
            throw $e;
        }
    }

    private function escribir(PDO $conexion, string $tabla, string $pk, int $id, array $campos): int
    {
        if ($id > 0) {
            if (!$this->existe($conexion, $tabla, $pk, $id)) {
                throw new \InvalidArgumentException('Registro no encontrado.');
            }
            unset($campos[$pk]);
            if ($campos !== []) {
                $asignaciones = implode(', ', array_map(static fn($columna) => $columna . ' = :' . $columna, array_keys($campos)));
                $sentencia = $conexion->prepare('UPDATE ' . $tabla . ' SET ' . $asignaciones . ' WHERE ' . $pk . ' = :id_registro');
                $sentencia->execute($campos + ['id_registro' => $id]);
            }
            return $id;
        }
        $columnas = array_keys($campos);
        $sentencia = $conexion->prepare('INSERT INTO ' . $tabla . ' (' . implode(', ', $columnas) . ') VALUES (:' . implode(', :', $columnas) . ')');
        $sentencia->execute($campos);
        return (int) $conexion->lastInsertId();
    }

    private function existe(PDO $conexion, string $tabla, string $pk, int $id): bool
    {
        $sentencia = $conexion->prepare('SELECT 1 FROM ' . $tabla . ' WHERE ' . $pk . ' = :id');
        $sentencia->execute([':id' => $id]);
        return (bool) $sentencia->fetchColumn();
    }

    private function guardarPersona(PDO $conexion, array $config, array $datos, int $id): int
    {
        if (($datos['tipo_documento'] === null) !== ($datos['numero_documento'] === null)) {
            throw new \InvalidArgumentException('El tipo y número de documento deben completarse juntos.');
        }
        if ($config['special'] === 'paciente') {
            $fechaNacimiento = DateTimeImmutable::createFromFormat('!Y-m-d', (string) ($datos['fecha_nacimiento'] ?? ''));
            if ($fechaNacimiento === false) {
                throw new \InvalidArgumentException('Completa una fecha de nacimiento válida.');
            }
            $hoy = new DateTimeImmutable('today');
            if ($fechaNacimiento > $hoy) {
                throw new \InvalidArgumentException('La fecha de nacimiento no puede ser futura.');
            }
            if ($fechaNacimiento->diff($hoy)->y < 18
                && (empty($datos['representante_nombres']) || empty($datos['representante_apellidos']) || empty($datos['parentesco_o_vinculo']))) {
                throw new \InvalidArgumentException('Los pacientes menores de 18 años deben registrar el nombre, apellido y vínculo de un representante.');
            }
        }
        $camposPersona = array_intersect_key($datos, array_flip(['nombres','apellidos','tipo_documento','numero_documento','fecha_nacimiento','telefono','correo','direccion']));
        $id = $this->escribir($conexion, 'personas', 'id_persona', $id, $camposPersona);
        $camposEntidad = $config['special'] === 'paciente'
            ? array_intersect_key($datos, array_flip(['numero_historia','edad_menarquia','edad_menopausia','observaciones_administrativas']))
            : array_intersect_key($datos, array_flip(['numero_mpps','numero_colegio','especialidad']));
        $this->escribir($conexion, $config['table'], 'id_persona', $this->existe($conexion, $config['table'], 'id_persona', $id) ? $id : 0, ['id_persona' => $id] + $camposEntidad);
        if ($config['special'] === 'paciente') {
            $this->guardarRepresentante($conexion, $datos, $id);
            if (!empty($datos['alergia_sustancia'])) {
                $this->escribir($conexion, 'alergias', 'id_alergia', 0, ['id_paciente' => $id, 'sustancia' => $datos['alergia_sustancia'], 'reaccion' => $datos['alergia_reaccion'] ?? null]);
            }
            if (!empty($datos['antecedente_descripcion'])) {
                if (empty($datos['antecedente_categoria'])) {
                    throw new \InvalidArgumentException('Indica la categoría del antecedente.');
                }
                $this->escribir($conexion, 'antecedentes', 'id_antecedente', 0, ['id_paciente' => $id, 'categoria' => $datos['antecedente_categoria'], 'descripcion' => $datos['antecedente_descripcion']]);
            }
        }
        return $id;
    }

    private function guardarRepresentante(PDO $conexion, array $datos, int $idPaciente): void
    {
        if (empty($datos['representante_nombres']) && empty($datos['representante_apellidos'])) {
            return;
        }
        if (empty($datos['representante_nombres']) || empty($datos['representante_apellidos']) || empty($datos['parentesco_o_vinculo'])) {
            throw new \InvalidArgumentException('Completa nombres, apellidos y vínculo del representante.');
        }
        if (($datos['representante_tipo_documento'] === null) !== ($datos['representante_numero_documento'] === null)) {
            throw new \InvalidArgumentException('Completa tipo y número de documento del representante.');
        }
        $sentencia = $conexion->prepare('SELECT rp.id_representacion, rp.id_representante, pe.nombres, pe.apellidos, pe.tipo_documento, pe.numero_documento FROM representantes_paciente rp JOIN personas pe ON pe.id_persona = rp.id_representante WHERE rp.id_paciente = :id AND rp.fecha_fin IS NULL ORDER BY rp.id_representacion DESC LIMIT 1');
        $sentencia->execute([':id' => $idPaciente]);
        $actual = $sentencia->fetch(PDO::FETCH_ASSOC) ?: null;
        if ($actual && $actual['nombres'] === $datos['representante_nombres'] && $actual['apellidos'] === $datos['representante_apellidos'] && $actual['tipo_documento'] === $datos['representante_tipo_documento'] && $actual['numero_documento'] === $datos['representante_numero_documento']) {
            $this->escribir($conexion, 'personas', 'id_persona', (int) $actual['id_representante'], ['telefono' => $datos['representante_telefono'], 'correo' => $datos['representante_correo']]);
            $this->escribir($conexion, 'representantes_paciente', 'id_representacion', (int) $actual['id_representacion'], ['parentesco_o_vinculo' => $datos['parentesco_o_vinculo']]);
            return;
        }
        $idRepresentante = 0;
        if ($datos['representante_tipo_documento'] !== null) {
            $buscar = $conexion->prepare('SELECT id_persona FROM personas WHERE tipo_documento = :tipo AND numero_documento = :numero LIMIT 1');
            $buscar->execute([':tipo' => $datos['representante_tipo_documento'], ':numero' => $datos['representante_numero_documento']]);
            $idRepresentante = (int) $buscar->fetchColumn();
        }
        if ($idRepresentante === 0) {
            $idRepresentante = $this->escribir($conexion, 'personas', 'id_persona', 0, [
                'nombres' => $datos['representante_nombres'], 'apellidos' => $datos['representante_apellidos'],
                'tipo_documento' => $datos['representante_tipo_documento'], 'numero_documento' => $datos['representante_numero_documento'],
                'telefono' => $datos['representante_telefono'], 'correo' => $datos['representante_correo'],
            ]);
        }
        if ($idRepresentante === $idPaciente) {
            throw new \InvalidArgumentException('La paciente no puede representarse a sí misma.');
        }
        if ($actual) {
            $this->escribir($conexion, 'representantes_paciente', 'id_representacion', (int) $actual['id_representacion'], ['fecha_fin' => date('Y-m-d')]);
        }
        $this->escribir($conexion, 'representantes_paciente', 'id_representacion', 0, [
            'id_paciente' => $idPaciente, 'id_representante' => $idRepresentante,
            'parentesco_o_vinculo' => $datos['parentesco_o_vinculo'], 'fecha_inicio' => date('Y-m-d'),
        ]);
    }

    private function validarConsultaCita(PDO $conexion, array $datos): void
    {
        if (empty($datos['id_cita'])) {
            return;
        }
        $consulta = $conexion->prepare('SELECT id_paciente, id_profesional FROM citas WHERE id_cita = :id');
        $consulta->execute([':id' => $datos['id_cita']]);
        $cita = $consulta->fetch(PDO::FETCH_ASSOC);
        if (!$cita || (int) $cita['id_paciente'] !== (int) $datos['id_paciente'] || (int) $cita['id_profesional'] !== (int) $datos['id_profesional']) {
            throw new \InvalidArgumentException('La cita debe corresponder a la misma paciente y profesional.');
        }
    }

    private function validarFechasRelacionadas(string $tabla, array $datos): void
    {
        if ($tabla === 'servicios_clinica' && (float) ($datos['precio_usd'] ?? 0) <= 0) {
            throw new \InvalidArgumentException('El precio en USD debe ser mayor que cero.');
        }
        if ($tabla === 'citas' && $datos['fin'] !== null && $datos['fin'] <= $datos['inicio']) {
            throw new \InvalidArgumentException('El fin de la cita debe ser posterior al inicio.');
        }
        if ($tabla === 'documentos_clinicos') {
            if ($datos['fecha_hasta'] !== null && $datos['fecha_desde'] !== null && $datos['fecha_hasta'] < $datos['fecha_desde']) {
                throw new \InvalidArgumentException('La fecha hasta debe ser posterior a la fecha desde.');
            }
            if ($datos['estado'] === 'emitido' && $datos['fecha_emision'] === null) {
                throw new \InvalidArgumentException('Un documento emitido necesita fecha de emisión.');
            }
        }
    }

    private function guardarArchivo(mixed $archivo, bool $requerido): ?string
    {
        if (!is_array($archivo) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($requerido) {
                throw new \InvalidArgumentException('Selecciona una imagen clínica.');
            }
            return null;
        }
        if (($archivo['error'] ?? -1) !== UPLOAD_ERR_OK || ($archivo['size'] ?? 0) > 8 * 1024 * 1024 || !is_uploaded_file($archivo['tmp_name'] ?? '')) {
            throw new \InvalidArgumentException('La imagen no pudo cargarse o supera 8 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        $extensiones = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($extensiones[$mime])) {
            throw new \InvalidArgumentException('La imagen debe ser JPG, PNG o WebP.');
        }
        $rutaRelativa = 'storage/clinica/imagenes/' . bin2hex(random_bytes(16)) . '.' . $extensiones[$mime];
        $destino = dirname(__DIR__, 2) . '/' . $rutaRelativa;
        if (!is_dir(dirname($destino)) && !mkdir(dirname($destino), 0750, true)) {
            throw new \InvalidArgumentException('No se pudo preparar el almacenamiento.');
        }
        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            throw new \InvalidArgumentException('No se pudo guardar la imagen.');
        }
        return $rutaRelativa;
    }

    private function guardarImagenServicio(mixed $archivo, bool $requerido): ?string
    {
        if (!is_array($archivo) || ($archivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($requerido) {
                throw new \InvalidArgumentException('Selecciona una imagen del servicio.');
            }
            return null;
        }
        if (($archivo['error'] ?? -1) !== UPLOAD_ERR_OK || ($archivo['size'] ?? 0) > 5 * 1024 * 1024 || !is_uploaded_file($archivo['tmp_name'] ?? '')) {
            throw new \InvalidArgumentException('La imagen no pudo cargarse o supera 5 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($archivo['tmp_name']);
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($permitidos[$mime])) {
            throw new \InvalidArgumentException('La imagen debe ser JPG, PNG o WebP.');
        }
        $ruta = 'assets/img/servicios/' . bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];
        $destino = dirname(__DIR__, 2) . '/' . $ruta;
        if (!is_dir(dirname($destino)) && !mkdir(dirname($destino), 0755, true)) {
            throw new \InvalidArgumentException('No se pudo preparar la carpeta de imágenes.');
        }
        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            throw new \InvalidArgumentException('No se pudo guardar la imagen del servicio.');
        }
        return $ruta;
    }

    private function cambiarEstado(array $config, int $id, int $valor, int $usuarioActual): array
    {
        if ($id < 1 || !in_array($valor, [0, 1], true)) {
            throw new \InvalidArgumentException('Cambio de estado inválido.');
        }
        if ($config['table'] === 'usuarios' && $id === $usuarioActual && $valor === 0) {
            throw new \InvalidArgumentException('No puedes desactivar tu propia cuenta.');
        }
        $conexion = $this->conexion($config);
        if ($config['table'] === 'roles') {
            $verificar = $conexion->prepare('SELECT nombre_rol FROM roles WHERE id_rol = :id');
            $verificar->execute([':id' => $id]);
            if ($verificar->fetchColumn() === 'Superusuario' && $valor === 0) {
                throw new \InvalidArgumentException('El rol Superusuario no puede desactivarse.');
            }
        }
        $tabla = $config['active_table'] ?? $config['table'];
        $pk = $config['active_pk'] ?? $config['pk'];
        if (!$this->existe($conexion, $tabla, $pk, $id)) {
            throw new \InvalidArgumentException('Registro no encontrado.');
        }
        if ($this->esCatalogoFinanciero($config)) {
            $conexion->beginTransaction();
        }
        $sentencia = $conexion->prepare('UPDATE ' . $tabla . ' SET ' . $config['active'] . ' = :valor WHERE ' . $pk . ' = :id');
        try {
            $sentencia->execute([':valor' => $valor, ':id' => $id]);
            if ($this->esCatalogoFinanciero($config)) {
                $this->auditarFinanzas($conexion, $tabla, $valor === 0 ? 'desactivar' : 'restaurar', $id, $usuarioActual);
                $conexion->commit();
            }
        } catch (\Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
        return ['status' => true, 'msj' => $valor === 0 ? 'Registro enviado a inactivos.' : 'Registro restaurado.'];
    }

    private function esCatalogoFinanciero(array $config): bool
    {
        return in_array($config['table'], ['servicios_clinica','metodos_pago_clinica','insumos_clinica','proveedores_clinica'], true);
    }

    private function auditarFinanzas(PDO $conexion, string $modulo, string $accion, int $id, int $usuario): void
    {
        if ($usuario < 1) {
            throw new \InvalidArgumentException('No se identificó al usuario para la bitácora.');
        }
        $sentencia = $conexion->prepare('INSERT INTO bitacora_finanzas (id_usuario_seguridad, modulo, accion, id_registro) VALUES (:usuario,:modulo,:accion,:registro)');
        $sentencia->execute([':usuario' => $usuario, ':modulo' => $modulo, ':accion' => $accion, ':registro' => $id]);
    }
}
