document.addEventListener("DOMContentLoaded", () => {
    const driver = window.driver.js.driver;

    function getModule() {
        const params = new URLSearchParams(window.location.search);
        let mod = params.get('url') || '';
        if (!mod) {
            const path = window.location.pathname.replace(/\/+/g, '/');
            const match = path.match(/\/([^/]+)$/);
            if (match) mod = match[1];
        }
        if (!mod) mod = 'dashboard';
        return mod;
    }

    const module = getModule();

    if (!document.getElementById('iniciarTour')) {
        const headerActions = document.querySelector('.page-header-custom .d-flex.align-items-center.justify-content-between > div:last-child, .page-header-custom > div:last-child, .page-header-custom .d-flex.justify-content-end, .page-header-modern .col-md-4');
        if (headerActions) {
            const btn = document.createElement('button');
            btn.id = 'iniciarTour';
            btn.className = 'btn btn-dark shadow-sm ms-2';
            btn.style.cssText = 'border-radius: 50%; width: 42px; height: 42px;';
            btn.title = 'Ayuda / Recorrido guiado';
            btn.innerHTML = '<i class="fa fa-question"></i>';
            headerActions.appendChild(btn);
        }
    }

    const MODULE_TOURS = {

        dashboard: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido al Dashboard!',
                        description: 'Panel principal con resumen visual de todas las operaciones clave de tu negocio en tiempo real.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.stat-card-1, .card:first-child .card-body',
                    popover: {
                        title: 'Resumen de Productos',
                        description: 'Cantidad total de productos registrados en el catálogo. Visión rápida del inventario disponible.',
                        side: 'bottom',
                        align: 'center'
                    }
                },
                {
                    element: '#lineChart',
                    popover: {
                        title: 'Gráfico de Ventas',
                        description: 'Gráfica interactiva con la tendencia de ventas. Pasa el cursor sobre los puntos para ver valores detallados.',
                        side: 'top',
                        align: 'center'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic en este botón de ayuda para repetir el recorrido guiado en cualquier momento.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        ecommerce: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a la Tienda!',
                        description: 'Escaparate virtual de productos. Los clientes pueden navegar, buscar y agregar productos al carrito para realizar pedidos.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#searchInput, [id*=search]',
                    popover: {
                        title: 'Buscador de Productos',
                        description: 'Escribe el nombre del producto. La búsqueda filtra resultados automáticamente en tiempo real.',
                        side: 'bottom',
                        align: 'center'
                    }
                },
                {
                    element: '.product-card, .col-md-4 .card, [class*=product]',
                    popover: {
                        title: 'Catálogo de Productos',
                        description: 'Cada tarjeta muestra producto con imagen, nombre, precio y stock. Haz clic en "Agregar" para incluirlo al carrito.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#cartDropdown, .cart-icon, [class*=cart]',
                    popover: {
                        title: 'Carrito de Compras',
                        description: 'Los productos seleccionados se acumulan aquí. Revisa tu pedido, ajusta cantidades y completa la compra.',
                        side: 'left',
                        align: 'center'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        categorias: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Categorías!',
                        description: 'Organiza los productos en grupos lógicos. Aquí administras las categorías del catálogo.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#tour-btn-reportes, .btn-reporte',
                    popover: {
                        title: 'Reportes de Categorías',
                        description: 'Abre el panel de reportes: estadísticas gráficas y exportación PDF con filtros personalizados.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#tour-btn-registrar, button[data-bs-target*="categoriaModal"]',
                    popover: {
                        title: 'Registrar Categoría',
                        description: 'Abre el formulario para crear una nueva categoría. Solo necesitas ingresar el <strong>nombre</strong> y guardar.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .card.shadow.border-0',
                    popover: {
                        title: 'Listado de Categorías',
                        description: 'Muestra todas las categorías con ID autogenerado (CAT-001) y nombre. Puedes ordenar y buscar.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nueva Categoría',
                        description: 'Campo <strong>Nombre de categoría</strong> (obligatorio). Llena y haz clic en "Guardar". Se genera un ID único automáticamente (CAT-001, CAT-002...).',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Categoría',
                        description: 'Al hacer clic en <strong>Editar</strong> en la tabla, se cargan los datos actuales. Modifica el nombre y presiona "Modificar".',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Modal: Detalle de Categoría',
                        description: 'Muestra información ampliada: productos asignados, valor en inventario y características. Se accede desde <strong>Ver Detalle</strong>.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-group[role="group"], .tour-acciones-botones',
                    popover: {
                        title: 'Acciones en Tabla',
                        description: 'Botones para <strong>Ver Detalle</strong>, <strong>Editar</strong> o <strong>Eliminar</strong> cada registro. Las acciones disponibles varían según el estado del registro.',
                        side: 'left',
                        align: 'center'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        productos: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Productos!',
                        description: 'Catálogo completo: precios, stock, fechas de vencimiento e imágenes. Gestiona tu inventario de forma eficiente.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Productos',
                        description: 'Estadísticas gráficas y PDF filtrados por categoría, vencidos o stock bajo.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#productoModal"]',
                    popover: {
                        title: 'Registrar Producto',
                        description: 'Abre el formulario para agregar un nuevo producto al catálogo.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Productos',
                        description: 'Tabla con código, imagen, nombre, categoría, precio, stock, fechas de registro y vencimiento. Tabla completa del inventario.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Producto',
                        description: 'Campos: <strong>Nombre</strong>, <strong>Categoría</strong> (seleccionar), <strong>Precio</strong>, <strong>Stock</strong> (cajas), <strong>Fecha registro</strong>, <strong>Fecha vencimiento</strong> y <strong>Imagen</strong>. Todos obligatorios.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Producto',
                        description: 'Actualiza nombre, categoría, precio, stock y fechas. Sube nueva imagen solo si deseas cambiarla.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Modal: Detalle del Producto',
                        description: 'Información ampliada: precio, stock, categoría, fechas y barra de disponibilidad visual del stock.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-group[role="group"]',
                    popover: {
                        title: 'Acciones en Tabla',
                        description: '<strong>Ver Detalle</strong> (información extendida), <strong>Editar</strong> (modificar datos) y <strong>Eliminar</strong> (eliminar producto).',
                        side: 'left',
                        align: 'center'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        proveedores: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Proveedores!',
                        description: 'Directorio de proveedores que abastecen tu negocio. Registra y mantén actualizada su información de contacto.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Proveedores',
                        description: 'Estadísticas y listados PDF con filtros personalizados.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#proveedorModal"]',
                    popover: {
                        title: 'Registrar Proveedor',
                        description: 'Abre el formulario para agregar un nuevo proveedor.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Proveedores',
                        description: 'Tabla con RIF, nombre, dirección, teléfono y email de cada proveedor.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Proveedor',
                        description: 'Campos: <strong>RIF</strong> (tipo J/G/C + número), <strong>Nombre</strong>, <strong>Teléfono</strong>, <strong>Email</strong> y <strong>Dirección</strong>. Todos obligatorios.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Proveedor',
                        description: 'Actualiza nombre, teléfono, email y dirección. El RIF es de solo lectura.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        clientes: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Clientes!',
                        description: 'Cartera de clientes: controla estados (Activo/Pendiente/Anulado), tipos, datos de contacto y rendimiento de pago.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Clientes',
                        description: 'Estadísticas y PDF filtrados por tipo de cliente y estado.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#clienteModal"]',
                    popover: {
                        title: 'Registrar Cliente',
                        description: 'Abre el formulario para agregar un nuevo cliente al sistema.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Clientes',
                        description: 'Tabla con foto, RIF, nombre, tipo, estado, teléfono, email, dirección y sector. Filtros superiores para ver Activos/Pendientes/Anulados.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#filtrosClientes',
                    popover: {
                        title: 'Filtros por Estado',
                        description: 'Filtra clientes: <strong>Todos</strong>, <strong>Activos</strong>, <strong>Pendientes</strong> o <strong>Anulados</strong>.',
                        side: 'bottom',
                        align: 'center'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Cliente',
                        description: 'Campos: <strong>RIF</strong> (tipo + número), <strong>Nombre</strong>, <strong>Tipo de Cliente</strong>, <strong>Teléfono</strong>, <strong>Email</strong>, <strong>Sector</strong>, <strong>Dirección</strong>, <strong>Estado</strong> e <strong>Imagen</strong> de perfil.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Cliente',
                        description: 'Actualiza datos del cliente. RIF es de solo lectura. Puedes cambiar la imagen de perfil.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Modal: Detalle del Cliente',
                        description: 'Información ampliada: categoría, días crédito, reputación, desempeño de pago, fidelización, créditos activos y deuda total.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        pedidos: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Pedidos!',
                        description: 'Administra pedidos: crea, modifica estados, gestiona pagos y da seguimiento a cada orden.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Pedidos',
                        description: 'Estadísticas y PDF filtrados por estado del pedido.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[onclick*="pedidoModal"], button[data-bs-target*="pedidoModal"]',
                    popover: {
                        title: 'Registrar Pedido',
                        description: 'Abre el formulario para crear un nuevo pedido con cliente, productos y cálculo de total.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Pedidos',
                        description: 'Tabla con #pedido, cliente, productos, cantidad, total, estado, pago, tasa y fecha. Filtros para Pendientes/Procesando/Enviados/Entregados.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#filtrosPedidos',
                    popover: {
                        title: 'Filtros por Estado',
                        description: 'Filtra: <strong>Todos</strong>, <strong>Pendientes</strong>, <strong>Procesando</strong>, <strong>Enviados</strong> o <strong>Entregados</strong>.',
                        side: 'bottom',
                        align: 'center'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Pedido',
                        description: 'Selecciona <strong>Cliente</strong>, ingresa <strong>Días crédito</strong>, <strong>Fecha</strong>, <strong>Teléfono</strong>, <strong>Dirección</strong> (con autocompletado). Agrega <strong>Productos</strong> con cantidades. Aplica IVA 16% opcional.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Modal: Registrar Pago',
                        description: 'Registra el pago de un pedido: <strong>Monto</strong>, <strong>Fecha</strong>, <strong>Nro. Referencia</strong>, <strong>Concepto</strong>, <strong>Método de pago</strong> y <strong>Comprobante</strong>.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Pedido',
                        description: 'Edita cliente, fecha, estado, productos, cantidades y total. Algunos campos tienen restricciones según el estado.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        compras: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Compras!',
                        description: 'Gestiona compras de materias primas a proveedores. Controla montos, estados de pago y fechas.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Compras',
                        description: 'Estadísticas y PDF filtrados por estado de pago.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#compraModal"]',
                    popover: {
                        title: 'Registrar Compra',
                        description: 'Abre el formulario para registrar una nueva compra.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Compras',
                        description: 'Tabla con #compra, proveedor, materia prima, cantidad, total, pago, tasa y fecha. Filtros "Por Pagar"/"Pagado".',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#filtrosCompras',
                    popover: {
                        title: 'Filtros de Pago',
                        description: 'Filtra: <strong>Todos</strong>, <strong>Por Pagar</strong> o <strong>Pagado</strong>.',
                        side: 'bottom',
                        align: 'center'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nueva Compra',
                        description: 'Selecciona <strong>Proveedor</strong>, <strong>Días crédito</strong>, <strong>Fecha</strong>, <strong>Estado</strong>, <strong>Observaciones</strong>. Agrega <strong>Materias Primas</strong> con cantidad y precio. IVA 16% opcional.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        materias: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Materias Primas!',
                        description: 'Administra las materias primas para producción. Controla stock, precios y proveedores asociados.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Materias Primas',
                        description: 'Estadísticas y reportes PDF.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#materiaPrimaModal"]',
                    popover: {
                        title: 'Registrar Materia Prima',
                        description: 'Abre el formulario para agregar una nueva materia prima.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Materias Primas',
                        description: 'Código, nombre, proveedor, stock, precio y unidad de medida.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nueva Materia Prima',
                        description: 'Campos: <strong>Nombre</strong>, <strong>Proveedor</strong>, <strong>Stock</strong>, <strong>Precio</strong> y <strong>Unidad de medida</strong>. Todos obligatorios.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Materia Prima',
                        description: 'Actualiza nombre, stock, precio y unidad de medida.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        producciones: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Producciones!',
                        description: 'Órdenes de producción: convierte materias primas en productos terminados y controla el proceso.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Producción',
                        description: 'Estadísticas y reportes PDF.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#produccionModal"]',
                    popover: {
                        title: 'Registrar Producción',
                        description: 'Abre el formulario para crear una orden de producción.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Producciones',
                        description: 'Órdenes registradas: código, producto, cantidad, fecha y estado.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nueva Producción',
                        description: 'Selecciona <strong>Producto</strong>, <strong>Cantidad</strong>, <strong>Fecha</strong> y las <strong>Materias primas</strong> necesarias.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Producción',
                        description: 'Actualiza producto, cantidad, fecha y estado.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        promociones: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Promociones!',
                        description: 'Crea descuentos y ofertas especiales para tus productos. Atrae más clientes con promociones.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Promociones',
                        description: 'Estadísticas y reportes PDF.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#promocionModal"]',
                    popover: {
                        title: 'Registrar Promoción',
                        description: 'Abre el formulario para crear una nueva promoción.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Promociones',
                        description: 'Nombre, descripción, tipo de descuento, fecha inicio y fin.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nueva Promoción',
                        description: 'Campos: <strong>Nombre</strong>, <strong>Descripción</strong>, <strong>Tipo descuento</strong> (% o monto fijo), <strong>Valor</strong>, <strong>Fecha inicio</strong> y <strong>Fecha fin</strong>.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Promoción',
                        description: 'Actualiza nombre, descripción, tipo/valor descuento y fechas.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        usuarios: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Usuarios!',
                        description: 'Administra cuentas de usuario: roles, accesos, estado y credenciales de cada operador.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Usuarios',
                        description: 'Estadísticas y reportes PDF.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: 'button[data-bs-target="#usuarioModal"]',
                    popover: {
                        title: 'Registrar Usuario',
                        description: 'Crea una nueva cuenta de usuario en el sistema.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Usuarios',
                        description: 'Nombre, email, rol, estado y fecha de registro.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Usuario',
                        description: 'Campos: <strong>Nombre</strong>, <strong>Email</strong>, <strong>Contraseña</strong>, <strong>Rol</strong> y <strong>Estado</strong>. Todos obligatorios.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Modificar Usuario',
                        description: 'Actualiza nombre, email, rol y estado. Contraseña solo si se ingresa una nueva.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        pagos: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Pagos!',
                        description: 'Consulta y seguimiento de todos los pagos registrados en el sistema.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Historial de Pagos',
                        description: 'Cliente, monto, método de pago, referencia, fecha y estado de cada transacción.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        cobrar: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Cuentas por Cobrar!',
                        description: 'Controla las cuentas pendientes de cobro a clientes: montos, vencimientos y estados.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Cuentas por Cobrar',
                        description: 'Cliente, monto total, pendiente, días crédito, fecha emisión y estado.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        pagar: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Cuentas por Pagar!',
                        description: 'Controla deudas y obligaciones con proveedores: montos pendientes y vencimientos.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Cuentas por Pagar',
                        description: 'Proveedor, monto total, pagado, saldo pendiente, fecha y estado.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        entregas: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Entregas!',
                        description: 'Gestiona la logística de reparto: asigna rutas, controla estados y coordina entregas a domicilio.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.btn-reporte',
                    popover: {
                        title: 'Reportes de Entregas',
                        description: 'Estadísticas y reportes PDF.',
                        side: 'bottom',
                        align: 'end'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Entregas',
                        description: 'Pedido, cliente, dirección, sector y estado de cada entrega.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        tipos_clientes: {
            steps: [
                {
                    popover: {
                        title: '¡Bienvenido a Tipos de Clientes!',
                        description: 'Configura categorías (ORO, PLATA, BRONCE). Define días de crédito y requisitos por nivel.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Tipos',
                        description: 'Nombre del tipo, días de crédito y descripción.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    popover: {
                        title: 'Formulario: Nuevo Tipo',
                        description: 'Campos: <strong>Nombre</strong>, <strong>Días de crédito</strong> y <strong>Descripción</strong> opcional.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        notificaciones: {
            steps: [
                {
                    popover: {
                        title: '¡Centro de Notificaciones!',
                        description: 'Alertas del sistema: stock bajo, pedidos nuevos, pagos pendientes y más.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Notificaciones',
                        description: 'Tipo, mensaje, fecha y estado de lectura de cada notificación.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        tasa: {
            steps: [
                {
                    popover: {
                        title: '¡Tasa Cambiaria!',
                        description: 'Configura y actualiza las tasas de cambio para conversiones de moneda en el sistema.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Historial de Tasas',
                        description: 'Registro cronológico con fecha y monto de cada actualización.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        roles: {
            steps: [
                {
                    popover: {
                        title: '¡Roles y Permisos!',
                        description: 'Gestiona roles del sistema y asigna permisos específicos a cada perfil.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Roles',
                        description: 'Nombre, descripción y usuarios asignados a cada rol.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        modulos: {
            steps: [
                {
                    popover: {
                        title: '¡Gestión de Módulos!',
                        description: 'Activa o desactiva secciones completas de la aplicación.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Listado de Módulos',
                        description: 'Todos los módulos del sistema con su estado activo/inactivo.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        bitacora: {
            steps: [
                {
                    popover: {
                        title: '¡Bitácora del Sistema!',
                        description: 'Registro de auditoría con todas las acciones realizadas en el sistema.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Registro de Actividades',
                        description: 'Usuario, acción, módulo afectado, fecha y hora de cada evento.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        manual: {
            steps: [
                {
                    popover: {
                        title: '¡Manual de Usuario!',
                        description: 'Documentación completa del sistema con guías detalladas de cada módulo.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.manual-content, #manual, main',
                    popover: {
                        title: 'Contenido del Manual',
                        description: 'Navega por las secciones para aprender a usar cada parte del sistema.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        respaldos: {
            steps: [
                {
                    popover: {
                        title: '¡Respaldos!',
                        description: 'Copia de seguridad de la base de datos: crea, descarga y restaura respaldos.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Historial de Respaldos',
                        description: 'Fecha, tamaño y opciones para descargar o restaurar cada respaldo.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        reportes_generales: {
            steps: [
                {
                    popover: {
                        title: '¡Reportes Generales!',
                        description: 'Genera reportes PDF de todos los módulos con filtros personalizados.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.report-card, .accordion-item',
                    popover: {
                        title: 'Secciones de Reportes',
                        description: 'Cada módulo tiene su sección con filtros específicos. Selecciona parámetros y haz clic en "Generar PDF".',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        reportes_estadisticos: {
            steps: [
                {
                    popover: {
                        title: '¡Reportes Estadísticos!',
                        description: 'Gráficos y estadísticas en tiempo real de todos los módulos del sistema.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.estadisticos-modulo-card',
                    popover: {
                        title: 'Tarjetas de Estadísticas',
                        description: 'Cada módulo tiene una tarjeta. Haz clic en "Ver estadísticas" para gráficos con KPIs y chartas interactivos.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        seguridad: {
            steps: [
                {
                    popover: {
                        title: '¡Seguridad!',
                        description: 'Configura autenticación de dos factores (2FA) para proteger tu cuenta.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.security-card, [class*=security]',
                    popover: {
                        title: 'Opciones de Seguridad',
                        description: 'Cada tarjeta es un método de verificación. Activa/desactiva según tus necesidades.',
                        side: 'top',
                        align: 'center'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        perfil: {
            steps: [
                {
                    popover: {
                        title: '¡Mi Perfil!',
                        description: 'Visualiza y edita tu información personal: nombre, email, foto y contraseña.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '.profile-form, .card-body, form',
                    popover: {
                        title: 'Datos del Perfil',
                        description: 'Actualiza tu nombre, correo, foto de perfil y contraseña desde este formulario.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        },

        permisos: {
            steps: [
                {
                    popover: {
                        title: '¡Permisos!',
                        description: 'Asigna permisos detallados a cada rol. Controla acciones por perfil de usuario.',
                        side: 'center',
                        align: 'start'
                    }
                },
                {
                    element: '#add-row, .dataTable, .table-responsive-standard table, table.display',
                    popover: {
                        title: 'Matriz de Permisos',
                        description: 'Módulos y acciones permitidas para cada rol. Activa/desactiva permisos específicos.',
                        side: 'top',
                        align: 'start'
                    }
                },
                {
                    element: '#iniciarTour',
                    popover: {
                        title: '¿Dudas en el futuro?',
                        description: 'Haz clic aquí para repetir este recorrido cuando lo necesites.',
                        side: 'left',
                        align: 'center'
                    }
                }
            ]
        }

    };

    const CRUD_MODULES = ['clientes','proveedores','pedidos','compras','materias','producciones','promociones','usuarios','pagos','cobrar','pagar','entregas','tipos_clientes','tasa','roles','modulos','bitacora','permisos'];
    const hasActions = (mod) => mod.steps.some(s => s.popover && (s.popover.title || '').includes('Acciones'));
    CRUD_MODULES.forEach(mod => {
        if (MODULE_TOURS[mod] && !hasActions(MODULE_TOURS[mod])) {
            MODULE_TOURS[mod].steps.splice(MODULE_TOURS[mod].steps.length - 1, 0, {
                element: '.btn-group[role="group"]',
                popover: {
                    title: 'Acciones en Tabla',
                    description: 'Botones para <strong>Ver Detalle</strong>, <strong>Editar</strong> o <strong>Eliminar</strong> cada registro. Las acciones disponibles varían según el estado del registro.',
                    side: 'left',
                    align: 'center'
                }
            });
        }
    });

    const MODAL_MAP = {
        categorias: { register: '#categoriaModal', modify: '#categoriaModalModificar', detail: '#categoriaDetalleModal' },
        clientes: { register: '#clienteModal', modify: '#clienteModalModificar', detail: '#clienteDetalleModal' },
        productos: { register: '#productoModal', modify: '#productoModalModificar', detail: '#productoDetalleModal' },
        proveedores: { register: '#proveedorModal', modify: '#proveedorModalModificar' },
        pedidos: { register: '#pedidoModal', modify: '#pedidoModalModificar', detail: '#pedidoDetalleModal' },
        compras: { register: '#compraModal' },
        materias: { register: '#materiaPrimaModal', modify: '#materiaPrimaModalModificar' },
        producciones: { register: '#produccionModal', modify: '#produccionModalModificar' },
        promociones: { register: '#promocionModal', modify: '#promocionModalModificar' },
        usuarios: { register: '#usuarioModal', modify: '#usuarioModalModificar' },
        pagos: { register: '#pagoModal' },
        cobrar: { register: '#PagoModal' },
        pagar: { register: '#PagoModal' },
        entregas: { register: '#entregaModal', modify: '#entregaModalModificar', detail: '#detalleModal' },
        tipos_clientes: { register: '#tipoClienteModal', modify: '#tipoClienteModalModificar' },
        notificaciones: { register: '#notificacionModal' },
        tasa: { register: '#tasaModal', modify: '#tasaModalModificar' },
        modulos: { register: '#moduloModal', modify: '#moduloModalModificar', detail: '#moduloDetalleModal' },
        bitacora: { register: '#bitacoraModal' },
        roles: { register: '#rolModal', modify: '#rolModalModificar' },
        permisos: { register: '#rolModal', modify: '#rolModalModificar' }
    };

    const MODAL_TYPES = [
        { key: 'register', patterns: ['Formulario: Nuev', 'Formulario: Registrar', 'Formulario: Crear'] },
        { key: 'modify', patterns: ['Formulario: Modificar', 'Formulario: Actualizar', 'Formulario: Editar'] },
        { key: 'detail', patterns: ['Modal: Detalle', 'Modal: Información', 'Modal: Vista'] }
    ];

    function openModal(selector) {
        if (!selector) return;
        const el = document.querySelector(selector);
        if (!el) return;
        const modal = (typeof bootstrap !== 'undefined' && bootstrap.Modal)
            ? (bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el))
            : null;
        if (modal) modal.show();
    }

    function closeModal(selector) {
        if (!selector) return;
        const el = document.querySelector(selector);
        if (!el) return;
        const modal = typeof bootstrap !== 'undefined' && bootstrap.Modal
            ? bootstrap.Modal.getInstance(el)
            : null;
        if (modal) modal.hide();
    }

    Object.keys(MODULE_TOURS).forEach(modName => {
        const steps = MODULE_TOURS[modName].steps;
        const modals = MODAL_MAP[modName];
        if (!modals) return;
        steps.forEach(step => {
            if (!step.popover || !step.popover.title) return;
            const title = step.popover.title;
            for (const mt of MODAL_TYPES) {
                if (mt.patterns.some(p => title.startsWith(p))) {
                    const sel = modals[mt.key];
                    if (!sel) continue;
                    const origHighlight = step.onHighlightStarted;
                    const origDeselect = step.onDeselected;
                    step.onHighlightStarted = function() {
                        openModal(sel);
                        if (origHighlight) origHighlight.apply(this, arguments);
                    };
                    step.onDeselected = function() {
                        closeModal(sel);
                        if (origDeselect) origDeselect.apply(this, arguments);
                    };
                    break;
                }
            }
        });
    });

    let config = MODULE_TOURS[module];
    if (!config) {
        const fallbackMod = Object.keys(MODULE_TOURS).find(k => window.location.href.includes(k));
        if (fallbackMod) {
            config = MODULE_TOURS[fallbackMod];
        }
    }
    if (!config) return;

    const tour = driver({
        showProgress: true,
        animate: true,
        nextBtnText: 'Siguiente →',
        prevBtnText: '← Anterior',
        doneBtnText: 'Finalizar',
        progressText: 'Paso {{current}} de {{total}}',
        stageBackground: '#ffffff',
        scrollIntoView: { behavior: 'smooth', block: 'center' },
        steps: config.steps
    });

    const botonTour = document.getElementById('iniciarTour');
    if (botonTour) {
        botonTour.addEventListener('click', (e) => {
            e.preventDefault();
            tour.drive();
        });
    }

    const key = 'tour_' + module + '_visto';
    if (!localStorage.getItem(key)) {
        setTimeout(() => {
            tour.drive();
            localStorage.setItem(key, 'true');
        }, 800);
    }
});
