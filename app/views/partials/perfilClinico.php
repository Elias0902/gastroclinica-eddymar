<?php
$esPerfilPaciente = $rutaClinica === 'perfil_paciente_clinica';
$esMiPerfil = $rutaClinica === 'mi_perfil_clinica';
$tituloPerfil = $esPerfilPaciente ? 'Perfil de paciente' : 'Mi perfil';
$nombrePerfil = $esPerfilPaciente ? 'Paciente por seleccionar' : $nombreUsuario;
$subtituloPerfil = $esPerfilPaciente ? 'La ficha se completará al abrir un paciente del listado.' : 'Información de tu cuenta';
$datosContacto = $esPerfilPaciente
    ? ['Documento' => '—', 'Teléfono' => '—', 'Correo electrónico' => '—', 'Dirección' => '—', 'Fecha de nacimiento' => '—', 'Número de historia' => '—']
    : ['Usuario' => $nombreUsuario, 'Correo electrónico' => $correoUsuario, 'Teléfono' => '—', 'Dirección' => '—'];
$datosClinicos = $esPerfilPaciente
    ? ['G / C / A de la última consulta' => '—', 'Menarquia' => '—', 'Menopausia' => '—', 'Alergias' => '—', 'Antecedentes' => '—', 'Representante o acompañante' => '—']
    : ['Especialidad' => '—', 'Número MPPS' => '—', 'Número de colegio' => '—'];
?>
<div class="profile-page">
    <div class="profile-page-heading">
        <div><p class="clinic-eyebrow"><?= $esPerfilPaciente ? 'Pacientes' : 'Cuenta profesional' ?></p><h1><?= htmlspecialchars($tituloPerfil, ENT_QUOTES, 'UTF-8') ?></h1><p><?= $esPerfilPaciente ? 'Datos personales, contexto clínico e imágenes en un mismo lugar.' : 'Datos visibles de tu cuenta y espacio para tu ficha profesional.' ?></p></div>
        <?php if ($esPerfilPaciente): ?><a class="profile-back" href="index.php?url=pacientes">Volver a pacientes</a><?php endif; ?>
    </div>
    <div class="profile-grid">
        <aside class="profile-identity-card" aria-label="Identidad">
            <div class="profile-avatar">
                <?php if ($esPerfilPaciente): ?><span aria-hidden="true">P</span><?php else: ?><img src="<?= htmlspecialchars($avatarUsuario, ENT_QUOTES, 'UTF-8') ?>" alt="Foto de perfil" width="104" height="104"><?php endif; ?>
            </div>
            <span class="profile-type-chip"><?= $esPerfilPaciente ? 'Paciente' : 'Cuenta del sistema' ?></span>
            <h2><?= htmlspecialchars($nombrePerfil, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="profile-subtitle"><?= htmlspecialchars($subtituloPerfil, ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!$esPerfilPaciente): ?><p class="profile-email"><?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
            <div class="profile-identity-divider"></div>
            <h3>Datos de contacto</h3>
            <dl class="profile-detail-list">
                <?php foreach ($datosContacto as $etiqueta => $valor): ?>
                    <div><dt><?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </aside>
        <div class="profile-main-column">
            <nav class="profile-tabs" aria-label="Secciones del perfil">
                <?php if ($esMiPerfil): ?><a href="#perfil-cuenta">Mi cuenta</a><?php endif; ?>
                <a href="#perfil-resumen">Resumen</a><a href="#perfil-galeria">Galería</a><a href="#perfil-datos"><?= $esPerfilPaciente ? 'Datos clínicos' : 'Datos profesionales' ?></a>
            </nav>
            <?php if ($esMiPerfil): ?>
                <section class="profile-panel" id="perfil-cuenta" aria-labelledby="perfil-cuenta-titulo">
                    <div class="profile-panel-heading"><div><p class="clinic-eyebrow">Cuenta</p><h2 id="perfil-cuenta-titulo">Información de tu cuenta</h2></div></div>
                    <dl class="profile-data-grid">
                        <div><dt>Nombre de Usuario</dt><dd><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Correo Electrónico</dt><dd><?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Rol</dt><dd><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?></dd></div>
                        <div><dt>Último acceso</dt><dd><?= htmlspecialchars($ultimoAcceso, ENT_QUOTES, 'UTF-8') ?></dd></div>
                    </dl>
                </section>
            <?php endif; ?>
            <section class="profile-panel" id="perfil-resumen" aria-labelledby="perfil-resumen-titulo">
                <div class="profile-panel-heading"><div><p class="clinic-eyebrow">Ficha</p><h2 id="perfil-resumen-titulo">Resumen personal</h2></div></div>
                <?php if ($esPerfilPaciente): ?>
                    <p>Esta pantalla mostrará la identidad, los contactos, el número de historia y los representantes de la paciente seleccionada. Si es menor de edad, el vínculo con su representante aparecerá aquí.</p>
                    <div class="profile-info-note">No hay una paciente seleccionada. Los guiones indican campos todavía sin cargar, no ausencia de antecedentes o alergias.</div>
                <?php else: ?>
                    <p>Tu usuario y correo provienen de la sesión. Los datos de la ficha profesional aparecerán cuando se vincule esta cuenta con el registro de profesionales.</p>
                    <div class="profile-info-note">La foto de cuenta se muestra a la izquierda; los datos profesionales pendientes no se suponen.</div>
                <?php endif; ?>
            </section>
            <section class="profile-panel" id="perfil-galeria" aria-labelledby="perfil-galeria-titulo">
                <div class="profile-panel-heading"><div><p class="clinic-eyebrow">Imágenes</p><h2 id="perfil-galeria-titulo">Galería <?= $esPerfilPaciente ? 'de la paciente' : 'del perfil' ?></h2></div><span class="profile-count">Sin imágenes cargadas</span></div>
                <div class="profile-gallery-categories" aria-label="Tipos de imagen"><span>Todas</span><?php if ($esPerfilPaciente): ?><span>Ecosonogramas</span><span>Colposcopias</span><span>Otros estudios</span><?php endif; ?></div>
                <div class="profile-gallery-empty"><svg viewBox="0 0 64 64" aria-hidden="true"><rect x="8" y="12" width="48" height="40" rx="5"/><circle cx="23" cy="26" r="4"/><path d="M10 46l15-13 8 8 8-11 13 16"/></svg><strong>Las fotografías aparecerán aquí</strong><p><?= $esPerfilPaciente ? 'La galería reunirá las imágenes vinculadas a sus estudios, cada una con descripción y fecha.' : 'La fotografía de cuenta y futuros archivos autorizados aparecerán en esta sección.' ?></p></div>
            </section>
            <section class="profile-panel" id="perfil-datos" aria-labelledby="perfil-datos-titulo">
                <div class="profile-panel-heading"><div><p class="clinic-eyebrow"><?= $esPerfilPaciente ? 'Historia clínica' : 'Profesional' ?></p><h2 id="perfil-datos-titulo"><?= $esPerfilPaciente ? 'Datos clínicos principales' : 'Información profesional' ?></h2></div></div>
                <dl class="profile-data-grid">
                    <?php foreach ($datosClinicos as $etiqueta => $valor): ?>
                        <div><dt><?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?></dt><dd><?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <?php if ($esPerfilPaciente): ?><p class="profile-data-footnote">G/C/A proviene de la evaluación de cada consulta; alergias y antecedentes mantienen sus propios registros.</p><?php endif; ?>
            </section>
        </div>
    </div>
</div>
