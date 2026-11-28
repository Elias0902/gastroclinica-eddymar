# Propuesta de bases de datos para la clínica

Los esquemas finales para importación están en `../negocioBD/01_gastroclinica_negocio.sql` y `../seguridadBD/02_gastroclinica_seguridad.sql`. Se basan en las notas y en el informe real de tres páginas suministrado por el usuario. La imagen original del modelo comercial de Naty’s no representa un esquema médico.

## Contenido y uso

- `01_negocio.sql`: propuesta de datos clínicos y operativos.
- `02_seguridad.sql`: propuesta de seguridad inspirada en la estructura de Naty’s, sin cuentas ni datos de su volcado.
- Los dos archivos finales crean y seleccionan `gastroclinica_negocio` y `gastroclinica_seguridad`, respectivamente. Importar primero negocio y después seguridad en un servidor de pruebas. Requieren permiso `CREATE DATABASE`; usar bases nuevas y vacías. No migran información ni configuran la aplicación. No ejecutar sobre `larence`, `larence_seguridad` ni bases existentes.
- La referencia técnica es MariaDB 10.4.32, indicada en los volcados originales. No se han cambiado las conexiones del proyecto: `config/config.php` todavía apunta por defecto a las bases de Naty’s. La aplicación actual requiere adaptación antes de usar estas propuestas.
- Verificación inicial: ambos esquemas se crearon en una instancia aislada de MariaDB 10.11.16. Se probó un registro de menor con representante y se rechazaron la autorrepresentación, una tensión incompleta, un vínculo de informe a un estudio de otra consulta y un acceso duplicado. Falta verificar con MariaDB 10.4.32 y probar los flujos completos de la aplicación.

## Decisiones del modelo

1. **Personas, pacientes y representantes.** Una persona puede ser paciente, representante o profesional según su relación con la clínica. El documento de identidad puede faltar: un menor no se identifica con la cédula de su representante. Un vínculo de representación identifica parentesco y vigencia; por sí solo no otorga acceso a la historia ni demuestra consentimiento.
2. **Datos en el tiempo.** Se registra la fecha de nacimiento y la edad se calcula para la fecha pertinente. Peso, talla, tensión y datos obstétricos observados se registran en el contexto de atención; `NULL` significa desconocido y no debe interpretarse como cero. No se infieren abortos, cesáreas ni partos a partir de las gestas.
3. **Antecedentes y alergias.** Se registran por separado y pueden tener varias entradas, fechas y estados. Deben existir distinciones en la aplicación entre información desconocida y ausencia confirmada.
4. **Consultas y estudios.** Una consulta puede tener varios estudios y documentos. Los hallazgos se relacionan con la atención o el estudio correspondiente y permiten registrar localización, lateralidad y texto libre: por ejemplo, ovario derecho con una alteración específica. No se presupone que una paciente tenga una anatomía determinada.
5. **Documentos e imágenes.** Los informes pueden contener secciones y texto libre; las imágenes se relacionan con su estudio y no se limita su número a seis. Las rutas deben apuntar a almacenamiento privado. Un QR no debe contener datos médicos: su alcance, vencimiento, revocación y controles de acceso requieren una solución específica validada.
6. **Seguridad separada.** Usuarios, roles, módulos y permisos siguen la idea de Naty’s. La diferencia entre `permisos.id_permisos` y `accesos.id_permiso` ya funciona en el esquema original; no es motivo para renombrarlos. La separación en dos bases evita una dependencia circular. La autenticación, el acceso por paciente y la auditoría efectiva deben implementarse en la aplicación; las tablas por sí solas no los garantizan.
7. **Historial y borrados.** No se plantea eliminar en cascada datos clínicos ni auditorías como operación rutinaria. Las correcciones, el cierre y la conservación de documentos emitidos deben definirse e implementarse con trazabilidad.

## Datos principales y motivo

| Datos | Para qué se necesitan |
| --- | --- |
| `personas`, `pacientes`, `profesionales` | Identificar a cada persona una sola vez y distinguir su función; la historia clínica pertenece a la paciente y la atención a un profesional. |
| `representantes_paciente` | Registrar quién acompaña o representa a una paciente, el vínculo y su vigencia. No sustituye el consentimiento ni otorga permisos. |
| `citas`, `consultas`, `evaluaciones_consulta` | Organizar la agenda y conservar el motivo, estado y mediciones en el momento de la atención. Una consulta puede existir sin cita. |
| `antecedentes`, `alergias` | Mantener información clínica independiente y con múltiples registros, incluyendo la reacción y el estado de la alergia. |
| `tipos_estudio`, `estudios`, `estructuras_anatomicas`, `hallazgos_estudio`, `mediciones_hallazgo` | Identificar los estudios y describir hallazgos y medidas por estructura y lateralidad sin fijar una columna para cada afección. |
| `informes`, `informes_estudios`, `versiones_informe`, `secciones_informe` | Relacionar informes con estudios de la misma consulta, organizar sus secciones y conservar versiones. La tabla intermedia repite el identificador de consulta deliberadamente para que las claves garanticen esa coincidencia. |
| `imagenes_estudio` | Asociar imágenes al estudio y registrar dónde se almacenan de forma privada. La tabla no protege los archivos por sí sola. |
| `medicamentos`, `prescripciones`, `detalle_prescripcion` | Registrar medicamentos e indicaciones con dosis, vía, frecuencia y duración cuando se conozcan. |
| `documentos_clinicos` | Registrar reposos, constancias e indicaciones, con fechas y contenido. |
| `roles`, `usuarios`, `modulos`, `permisos`, `accesos`, `permisos_usuario` | Identificar usuarios y definir permisos generales y excepciones, sujetos a la lógica del servidor. |
| `bitacoras`, `tokens`, `notificaciones` | Registrar acciones, gestionar recuperación o verificación y avisos internos. Los tokens requieren implementación en PHP. |

`identidades_usuario` permite vincular una persona con un identificador de usuario de seguridad sin crear una dependencia circular; la aplicación debe verificar su existencia en la otra base. `accesos_documento` guarda el hash y vencimiento de un enlace compartido, pero el servidor debe comprobar revocación y permisos antes de entregar el documento. Los permisos y el almacenamiento privado también deben aplicarse en el servidor.

El informe real muestra ecosonograma transvaginal, informe colposcópico e informe médico. El primero contiene descripción de vejiga, útero, ovarios, fondo de saco, conclusiones numeradas y seis imágenes en este ejemplo; el segundo, hallazgos de cérvix, vagina, vulva, zona perianal, citología y biopsia; el tercero, diagnósticos, paraclínicos y tratamiento. El esquema final añade renglones de diagnóstico, paraclínicos, vínculo de identidad con seguridad y accesos a documentos por token revocable. Las secciones editables permiten reproducir el formato sin fijar seis imágenes ni asumir que todos los estudios tendrán los mismos hallazgos.

## Por confirmar antes de cerrar el diseño

- La doctora debe confirmar que las secciones vistas en el PDF representan sus plantillas actuales y aclarar los términos ilegibles de las notas.
- Aclarar los datos de la representante, la evidencia de autorización o consentimiento y las reglas para menores y otras personas que necesiten acompañamiento.
- Definir cómo llegan las imágenes del equipo y si el QR abrirá imágenes, un informe u otro recurso; acordar cómo se entrega y protege el acceso.
- Confirmar si habrá portal para pacientes, citas, facturación o cobros. El dibujo comercial no demuestra que sus pedidos, inventario o entregas apliquen a la clínica.
- Definir los roles reales, su matriz de permisos y qué puede ver cada persona. Los permisos por módulo no resuelven automáticamente el acceso a registros propios.
- Decidir si las bases estarán en el mismo servidor, cómo se vincularán las identidades clínicas con los usuarios y cómo se administrarán respaldos, almacenamiento privado y recuperación.

No se han interpretado como requisitos los términos inciertos de la transcripción ni se han copiado credenciales, registros, pacientes o información clínica de los volcados de Naty’s.
