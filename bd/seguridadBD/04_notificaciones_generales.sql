-- Migración propuesta para gastroclinica_seguridad (MariaDB 10.4+).
-- La tabla notificaciones individual ya tiene índice (id_usuario, leido, fecha_notificacion).
-- No necesita alcance: su id_usuario define el destinatario.
USE gastroclinica_seguridad;

CREATE TABLE IF NOT EXISTS notificaciones_generales (
    id_notificacion_general BIGINT NOT NULL AUTO_INCREMENT,
    id_usuario_origen INT NULL,
    modulo VARCHAR(100) NOT NULL,
    accion VARCHAR(100) NOT NULL,
    referencia_tipo VARCHAR(50) NULL,
    referencia_id BIGINT UNSIGNED NULL,
    titulo VARCHAR(150) NOT NULL,
    descripcion VARCHAR(500) NOT NULL DEFAULT '',
    alcance ENUM('global', 'rol', 'modulo') NOT NULL DEFAULT 'global',
    id_rol_destino INT NULL,
    id_modulo_destino INT NULL,
    enlace VARCHAR(255) NULL,
    fecha_evento DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    status TINYINT NOT NULL DEFAULT 1,
    PRIMARY KEY (id_notificacion_general),
    KEY ix_general_fecha (status, fecha_evento),
    KEY ix_general_modulo_accion (modulo, accion, fecha_evento),
    KEY ix_general_rol_fecha (id_rol_destino, fecha_evento),
    KEY ix_general_modulo_destino_fecha (id_modulo_destino, fecha_evento),
    CONSTRAINT fk_general_usuario_origen FOREIGN KEY (id_usuario_origen) REFERENCES usuarios (id_usuario),
    CONSTRAINT fk_general_rol_destino FOREIGN KEY (id_rol_destino) REFERENCES roles (id_rol),
    CONSTRAINT fk_general_modulo_destino FOREIGN KEY (id_modulo_destino) REFERENCES modulos (id_modulo),
    CONSTRAINT ck_general_status CHECK (status IN (0, 1)),
    CONSTRAINT ck_general_alcance CHECK (
        (alcance = 'global' AND id_rol_destino IS NULL AND id_modulo_destino IS NULL)
        OR (alcance = 'rol' AND id_rol_destino IS NOT NULL AND id_modulo_destino IS NULL)
        OR (alcance = 'modulo' AND id_modulo_destino IS NOT NULL AND id_rol_destino IS NULL)
    ),
    CONSTRAINT ck_general_referencia CHECK (
        (referencia_tipo IS NULL AND referencia_id IS NULL)
        OR (referencia_tipo IS NOT NULL AND referencia_id IS NOT NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notificaciones_generales_leidas (
    id_notificacion_general BIGINT NOT NULL,
    id_usuario INT NOT NULL,
    fecha_lectura DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    PRIMARY KEY (id_notificacion_general, id_usuario),
    KEY ix_general_leida_usuario (id_usuario, fecha_lectura),
    CONSTRAINT fk_general_leida_notificacion FOREIGN KEY (id_notificacion_general)
        REFERENCES notificaciones_generales (id_notificacion_general) ON DELETE CASCADE,
    CONSTRAINT fk_general_leida_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios (id_usuario) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
