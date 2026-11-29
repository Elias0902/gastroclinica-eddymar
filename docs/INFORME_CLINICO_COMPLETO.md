# Historia clínica e informe del estudio

La ficha de paciente permite guardar sexo y ocupación; el detalle muestra edad actual, año y fecha de nacimiento. El PDF calcula la edad en la fecha de atención.

En instalaciones existentes, ejecutar `C:/xampp/php/php.exe scripts/ampliar_historia_clinica.php`. Aplica las migraciones aditivas `10_historia_ocupacion.sql` y `11_historia_atencion.sql` sin cambiar los valores existentes. También se debe ejecutar después de instalar el esquema base en un entorno nuevo.

Historia clínica presenta una fila por paciente. Ver detalle abre un modal con identificación, dirección, oficio u ocupación, antecedentes, atenciones, estudios, informes, diagnóstico, tratamiento, recomendaciones, próxima cita indicada, citas de agenda y anotaciones. El mismo modal está disponible desde Pacientes. Exportar historia a PDF produce un documento independiente con todas las consultas activas, sin el antiguo límite de veinte consultas.

Registrar atención abre el formulario de consulta con la paciente seleccionada. Cada consulta guarda quién la refirió, antecedentes ginecológicos y obstétricos, G/P/C/A, última menstruación, examen físico, evaluación, diagnóstico clínico, recomendaciones y próxima cita. Citología, transvaginal y otros estudios se registran en Estudios vinculados a la consulta. Próxima cita indicada no crea automáticamente una reserva en Agenda.

Las anotaciones adicionales tienen su propia gestión en `anotaciones_historia`, accesible desde Historia y su modal. Admiten creación, modificación, inactivación y restauración; no sustituyen los registros de las atenciones. Se mantienen las restricciones de acceso existentes.

El editor de informes incluye resumen de atención, descripciones por órgano, colposcopia, muestras, resultados pendientes, diagnósticos, conclusión, recomendaciones y mediciones. Las referencias las registra la profesional para cada paciente y unidad. Un resultado inferior al mínimo indica Bajo; superior al máximo indica Alto; entre ambos, inclusive, indica En rango. Un valor que no excede el único límite registrado se muestra sin referencia completa. No se usan rangos médicos universales.

Las secciones y mediciones se guardan por versión. Editar un informe emitido crea un borrador nuevo y conserva las secciones de la versión anterior, incluidas las personalizadas. Los datos personales, antecedentes, anotaciones y registros de consulta se consultan desde sus tablas actuales: el PDF no es una copia inmutable de la historia completa al emitir.

El PDF del estudio contiene fecha de realización e identificación del informe, identificación de paciente, antecedentes ginecológicos y obstétricos, descripción, conclusión, imágenes y espacios para firma y sello con membrete. Dirección, ocupación, referencia, examen físico, plan de atención y resumen clínico corresponden a la historia; el resumen se conserva en esta y se omite del PDF del estudio. Las firmas y sellos físicos los agrega la profesional.

Si hay estudios explícitamente vinculados al informe, respeta esa selección; de lo contrario incluye los estudios activos de la consulta. Incluye las imágenes activas disponibles, conserva su proporción y señala archivos faltantes. No agrega imágenes de otra consulta ni interpreta imágenes automáticamente.

El botón Emitir del informe en borrador requiere una conclusión y todos los estudios activos de su alcance realizados. Registra fecha y hora en America/Caracas. El PDF emitido deja de mostrar la marca de borrador, conservando espacio para firma y sello. Ningún informe real se emite durante las pruebas.

Los campos faltantes se identifican como sin registrar. La ausencia de registros de alergias no se presenta como ausencia clínica de alergias. El estado de borrador o anulado se indica en todas las páginas. Las conclusiones y diagnósticos los completa y valida la profesional.

Verificación: `tests/informe-clinico-integracion.php` usa SQLite en memoria para comprobar contenido, referencias, versiones, emisión, CRUD de anotaciones, datos de paciente y campos de atención. `tests/detalle-historia.test.js` verifica apertura del modal, contenido y exportación. `tests/documentos-clinicos-pdf.php` genera fixtures de separación y verifica la vista PHP. `tests/informe-pdf-smoke.php` genera documentos con texto extenso y galería. `tests/informe-clinico-local.php` lee MariaDB y genera las muestras independientes del informe #6 y su historia en `output/pdf/`.
