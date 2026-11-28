# Guía para Implementar Tablas Responsive en Módulos

## Descripción
Esta guía explica cómo aplicar el estándar de tablas responsive a cualquier módulo del sistema. El estándar convierte las tablas tradicionales en cards verticales en dispositivos móviles, eliminando la necesidad de scroll horizontal.

## Archivos del Estándar
- **CSS Principal**: `Assets/css/table-responsive-standard.css`
- **Guía**: Este documento

## Pasos para Implementar

### 1. Incluir el CSS Estándar
Agrega el siguiente link en el `<head>` de tu vista:

```html
<link rel="stylesheet" href="assets/css/table-responsive-standard.css" />
```

### 2. Modificar la Estructura de la Tabla
Cambia las clases de la tabla:

**Antes:**
```html
<div class="table-responsive">
  <table class="display table table-hover mb-0" style="width: 100%;">
```

**Después:**
```html
<div class="table-responsive-standard">
  <table class="display table table-hover table-standard mb-0" style="width: 100%;">
```

### 3. Agregar Atributos data-label a las Celdas
Para cada celda `<td>`, agrega el atributo `data-label` con el nombre de la columna:

**Antes:**
```html
<td style="padding: 15px;">
  <?php echo $dato['campo']; ?>
</td>
```

**Después:**
```html
<td data-label="Nombre del Campo" style="padding: 15px;">
  <span><?php echo $dato['campo']; ?></span>
</td>
```

**IMPORTANTE**: Envuelve el contenido de cada celda en un elemento `<span>` (o `<div>`, `<a>`, etc.) para asegurar la alineación correcta en formato responsive. Esto es necesario para que el CSS funcione correctamente en móviles.

### 4. Ejemplo Completo

```html
<!-- Incluir CSS -->
<link rel="stylesheet" href="assets/css/table-responsive-standard.css" />

<!-- Estructura de tabla -->
<div class="table-responsive-standard">
  <table class="display table table-hover table-standard mb-0" style="width: 100%;">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($datos as $dato): ?>
      <tr>
        <td data-label="ID"><?php echo $dato['id']; ?></td>
        <td data-label="Nombre"><?php echo $dato['nombre']; ?></td>
        <td data-label="Descripción"><?php echo $dato['descripcion']; ?></td>
        <td data-label="Acciones">
          <button class="btn btn-sm">Editar</button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
```

## Características del Estándar

### En Desktop (≥768px)
- Muestra la tabla tradicional con filas y columnas
- Mantén el diseño original del sistema
- Scroll horizontal si es necesario

### En Móvil (<768px)
- Convierte cada fila en una card vertical
- Muestra los datos en formato etiqueta: valor
- La primera celda (ID) tiene un fondo degradado rojo
- Los botones de acción se ajustan al ancho completo
- Sin scroll horizontal
- Soporte para modo oscuro

## Estilos Responsive Adicionales (Opcional)

Puedes agregar estilos específicos para tu módulo en su CSS:

```css
/* Ajustes para móvil */
@media (max-width: 767px) {
    .container-fluid.px-4 {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    
    .page-header-custom {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }
    
    .page-header-custom button {
        width: 100%;
        margin-top: 10px;
    }
}
```

## Módulos Ya Implementados
- ✅ Notificaciones

## Módulos Pendientes de Implementación
- Clientes
- Categorías
- Productos
- Proveedores
- Pedidos
- Compras
- Pagos
- Cuentas por Cobrar
- Cuentas por Pagar
- Entregas
- Usuarios
- Bitácora
- Reportes Generales
- Reportes Estadísticos
- Roles y Permisos
- Tipos de Clientes
- Materias Primas
- Producciones
- Promociones

## Notas Importantes
1. El estándar usa `data-label` para mostrar las etiquetas en móvil
2. La primera celda (generalmente ID) tiene un estilo especial con fondo rojo
3. Los botones de acción se ajustan automáticamente en móvil
4. El estándar es compatible con modo oscuro
5. No requiere JavaScript adicional

## Paginación DataTables Responsive

Si el módulo usa DataTables, agrega estos estilos al CSS del módulo para que la paginación se vea ordenada en móvil:

```css
/* Ajustes para paginación en móvil */
@media (max-width: 767px) {
    /* Contenedor de información de paginación */
    .dataTables_info {
        width: 100% !important;
        text-align: center !important;
        padding: 10px 0 !important;
        font-size: 0.85rem !important;
        order: 1;
    }
    
    /* Contenedor de paginación */
    .dataTables_paginate {
        width: 100% !important;
        text-align: center !important;
        padding: 10px 0 !important;
        order: 2;
    }
    
    /* Botones de paginación */
    .dataTables_paginate .paginate_button {
        display: inline-block !important;
        margin: 2px !important;
        padding: 6px 12px !important;
        font-size: 0.85rem !important;
        border-radius: 6px !important;
        min-width: 36px !important;
    }
    
    .dataTables_paginate .paginate_button.current {
        background: #dc3545 !important;
        color: white !important;
        border: none !important;
    }
    
    .dataTables_paginate .paginate_button:hover {
        background: #c82333 !important;
        color: white !important;
    }
    
    /* Contenedor principal de DataTables */
    .dataTables_wrapper {
        display: flex !important;
        flex-direction: column !important;
    }
    
    .dataTables_wrapper .row {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
    }
    
    .dataTables_wrapper .row .col-sm-12 {
        width: 100% !important;
        padding: 0 !important;
    }
}
```

## Soporte
Si encuentras problemas al implementar el estándar, verifica:
1. Que el CSS estándar esté incluido correctamente
2. Que las clases `table-responsive-standard` y `table-standard` estén aplicadas
3. Que todos los `<td>` tengan el atributo `data-label`
4. Que no haya estilos conflictivos en el CSS del módulo
