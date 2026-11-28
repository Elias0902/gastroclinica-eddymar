-- Importar en servidor MariaDB 10.4+; requiere permiso CREATE DATABASE.
-- Usar solamente una base nueva llamada gastroclinica_seguridad.
CREATE DATABASE IF NOT EXISTS gastroclinica_seguridad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gastroclinica_seguridad;

-- ESQUEMA DE SEGURIDAD - MariaDB 10.4 / InnoDB
-- Seleccione expresamente una base de datos NUEVA Y VACIA antes de importar.
-- Este archivo no crea bases de datos, usuarios de MariaDB ni credenciales.
-- No es una migracion del volcado de Naty's ni sustituye la adaptacion PHP.
-- Conserva los nombres principales del modelo anterior; los cambios de campos,
-- restricciones y manejo de tokens requieren adaptar y probar la aplicacion.
-- La asociacion de usuarios con pacientes o profesionales pertenece a negocio;
-- este esquema no referencia la base de negocio, evitando dependencias circulares.
-- No contiene cuentas, datos personales, accesos ni privilegios asignados.

SET NAMES utf8mb4;

CREATE TABLE roles (
    id_rol INT NOT NULL AUTO_INCREMENT,
    nombre_rol VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_rol),
    UNIQUE KEY uq_roles_nombre (nombre_rol),
    CONSTRAINT ck_roles_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
    id_usuario INT NOT NULL AUTO_INCREMENT,
    nombre_usuario VARCHAR(100) NOT NULL,
    password_usuario VARCHAR(255) NOT NULL COMMENT 'Hash generado por la aplicacion; nunca contrasena en claro',
    email_usuario VARCHAR(190) NOT NULL,
    email_verificado TINYINT NOT NULL DEFAULT 0,
    id_rol_usuario INT NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    ultimo_acceso DATETIME(6) DEFAULT NULL,
    fecha_registro DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    status TINYINT NOT NULL DEFAULT 1,
    intentos_login INT UNSIGNED NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME DEFAULT NULL,
    PRIMARY KEY (id_usuario),
    UNIQUE KEY uq_usuarios_nombre (nombre_usuario),
    UNIQUE KEY uq_usuarios_email (email_usuario),
    KEY ix_usuarios_rol (id_rol_usuario),
    CONSTRAINT fk_usuarios_roles FOREIGN KEY (id_rol_usuario) REFERENCES roles (id_rol)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_usuarios_email_verificado CHECK (email_verificado IN (0, 1)),
    CONSTRAINT ck_usuarios_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE modulos (
    id_modulo INT NOT NULL AUTO_INCREMENT,
    nombre_modulo VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NOT NULL DEFAULT '',
    status TINYINT NOT NULL DEFAULT 1,
    tipo_modulo ENUM('Seguridad', 'Negocio') NOT NULL,
    ruta VARCHAR(100) NOT NULL DEFAULT '',
    icono VARCHAR(50) NOT NULL DEFAULT 'fa-circle',
    PRIMARY KEY (id_modulo),
    UNIQUE KEY uq_modulos_nombre (nombre_modulo),
    CONSTRAINT ck_modulos_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- El plural id_permisos coincide con el volcado y el PHP existente. No es
-- necesario renombrarlo: las FK pueden tener nombres distintos de su destino.
CREATE TABLE permisos (
    id_permisos INT NOT NULL AUTO_INCREMENT,
    nombre_permiso VARCHAR(100) NOT NULL,
    tipo ENUM('CRUD', 'Especial') NOT NULL DEFAULT 'Especial',
    PRIMARY KEY (id_permisos),
    UNIQUE KEY uq_permisos_nombre (nombre_permiso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE accesos (
    id_accesos INT NOT NULL AUTO_INCREMENT,
    id_rol INT NOT NULL,
    id_modulo INT NOT NULL,
    id_permiso INT NOT NULL,
    status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_accesos),
    UNIQUE KEY uq_accesos_rol_modulo_permiso (id_rol, id_modulo, id_permiso),
    KEY ix_accesos_modulo (id_modulo),
    KEY ix_accesos_permiso (id_permiso),
    CONSTRAINT fk_accesos_rol FOREIGN KEY (id_rol) REFERENCES roles (id_rol)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_accesos_modulo FOREIGN KEY (id_modulo) REFERENCES modulos (id_modulo)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_accesos_permiso FOREIGN KEY (id_permiso) REFERENCES permisos (id_permisos)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_accesos_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Una excepcion por usuario/modulo/permiso; el servidor debe aplicar
-- explicitamente la precedencia acordada entre esta excepcion y el rol.
CREATE TABLE permisos_usuario (
    id_permiso_usuario INT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    id_modulo INT NOT NULL,
    id_permiso INT NOT NULL,
    status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_permiso_usuario),
    UNIQUE KEY uq_permiso_usuario (id_usuario, id_modulo, id_permiso),
    KEY ix_permiso_usuario_modulo (id_modulo),
    KEY ix_permiso_usuario_permiso (id_permiso),
    CONSTRAINT fk_permiso_usuario_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_permiso_usuario_modulo FOREIGN KEY (id_modulo) REFERENCES modulos (id_modulo)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT fk_permiso_usuario_permiso FOREIGN KEY (id_permiso) REFERENCES permisos (id_permisos)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_permiso_usuario_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- RESTRICT impide borrar el usuario mientras conserve registros de auditoria.
-- La aplicacion debe registrar lectura y cambios clinicos sin guardar datos
-- clinicos innecesarios ni secretos dentro de descripcion.
CREATE TABLE bitacoras (
    id_bitacora BIGINT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    modulo VARCHAR(100) NOT NULL,
    accion VARCHAR(100) NOT NULL,
    descripcion VARCHAR(500) NOT NULL DEFAULT '',
    fecha_bitacora DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    PRIMARY KEY (id_bitacora),
    KEY ix_bitacoras_usuario_fecha (id_usuario, fecha_bitacora),
    KEY ix_bitacoras_fecha (fecha_bitacora),
    CONSTRAINT fk_bitacoras_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cambio deliberado frente al dump: solo se guarda el hash del token aleatorio,
-- nunca el valor que recibe la persona. La aplicacion debe comprobar vencimiento
-- y uso atomico, generar entropia segura y enviar el enlace por un canal seguro.
CREATE TABLE tokens (
    id_tokens BIGINT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    proposito ENUM('recuperacion', 'verificacion_correo') NOT NULL,
    expira DATETIME NOT NULL,
    usado TINYINT NOT NULL DEFAULT 0,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_tokens),
    UNIQUE KEY uq_tokens_hash (token_hash),
    KEY ix_tokens_usuario (id_usuario),
    CONSTRAINT fk_tokens_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_tokens_usado CHECK (usado IN (0, 1)),
    CONSTRAINT ck_tokens_fechas CHECK (expira > fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notificaciones (
    id_notificaciones BIGINT NOT NULL AUTO_INCREMENT,
    id_usuario INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion_notificacion VARCHAR(500) NOT NULL DEFAULT '',
    enlace VARCHAR(255) DEFAULT NULL,
    fecha_notificacion DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    leido TINYINT NOT NULL DEFAULT 0,
    tipo VARCHAR(50) NOT NULL DEFAULT 'informativa',
    status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_notificaciones),
    KEY ix_notificaciones_usuario (id_usuario, leido, fecha_notificacion),
    CONSTRAINT fk_notificaciones_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT ck_notificaciones_leido CHECK (leido IN (0, 1)),
    CONSTRAINT ck_notificaciones_status CHECK (status IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catalogos iniciales: las filas NO otorgan permisos ni crean cuentas.
INSERT INTO roles (nombre_rol, descripcion) VALUES
    ('Superusuario', 'Administracion inicial de la clinica'),
    ('Administrador', 'Administracion del sistema'),
    ('Medico', 'Profesional de salud'),
    ('Recepcionista', 'Atencion administrativa'),
    ('Paciente', 'Acceso del paciente cuando se implemente');

INSERT INTO permisos (nombre_permiso, tipo) VALUES
    ('Agregar', 'CRUD'), ('Consultar', 'CRUD'),
    ('Modificar', 'CRUD'), ('Eliminar', 'CRUD');

-- Pendiente: definir modulos, permisos especiales y accesos con la clinica.
-- No se incluyen IA ni respaldos del volcado hasta definir si se necesitan.
-- Los permisos por modulo NO imponen por si solos acceso solo a datos propios;
-- ello debe comprobarse en cada operacion del servidor, incluidos enlaces QR.

-- Modulos disponibles, sin acceso otorgado a ningun rol.
INSERT INTO modulos (nombre_modulo, descripcion, tipo_modulo, ruta, icono) VALUES
('Pacientes', 'Registro y consulta de pacientes', 'Negocio', 'pacientes', 'fa-users'),
('Citas', 'Agenda de citas', 'Negocio', 'citas', 'fa-calendar'),
('Consultas', 'Atencion clinica', 'Negocio', 'consultas', 'fa-stethoscope'),
('Estudios', 'Ecosonogramas y colposcopias', 'Negocio', 'estudios', 'fa-microscope'),
('Informes', 'Informes clinicos', 'Negocio', 'informes', 'fa-file-medical'),
('Imagenes', 'Imagenes de estudios', 'Negocio', 'imagenes', 'fa-images'),
('Prescripciones', 'Tratamientos e indicaciones', 'Negocio', 'prescripciones', 'fa-prescription'),
('Documentos', 'Reposos y constancias', 'Negocio', 'documentos', 'fa-file-alt'),
('Usuarios', 'Cuentas de acceso', 'Seguridad', 'usuarios', 'fa-user-lock'),
('Roles', 'Roles y permisos', 'Seguridad', 'roles', 'fa-shield-alt'),
('Bitacora', 'Registro de acciones', 'Seguridad', 'bitacora', 'fa-history');

INSERT INTO permisos (nombre_permiso, tipo) VALUES
('Emitir informe', 'Especial'),
('Anular informe', 'Especial'),
('Prescribir', 'Especial'),
('Emitir reposo', 'Especial'),
('Compartir documento', 'Especial'),
('Consultar historia clinica', 'Especial');

-- Superusuario: todos los permisos definidos para todos los modulos.
-- Las comprobaciones de acceso por paciente siguen siendo obligatorias en PHP.
INSERT INTO accesos (id_rol, id_modulo, id_permiso, status)
SELECT r.id_rol, m.id_modulo, p.id_permisos, 1
FROM roles r CROSS JOIN modulos m CROSS JOIN permisos p
WHERE r.nombre_rol = 'Superusuario';
