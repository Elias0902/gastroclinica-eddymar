let permisosGlobales = [];

function ObtenerAccesos() {
    var input = document.getElementById('s_usuario');
    if (!input) return;

    fetch('index.php?url=permisos&action=obtener_modulo&ID=' + input.value)
        .then(response => response.json())
        .then(data => {
            // Fail-open: si la respuesta no es una lista valida, no se oculta nada
            if (!Array.isArray(data) || data.length === 0) {
                console.warn('[menu] Respuesta de permisos vacia o invalida; el menu no se filtra.', data);
                return;
            }

            permisosGlobales = data.map(function(item) {
                return {
                    id_rol: item.id_rol,
                    id_modulo: item.id_modulo,
                    id_permiso: item.id_permiso,
                    status: item.status,
                    nombre_permiso: item.nombre_permiso,
                    nombre_modulo: item.nombre_modulo,
                    ruta: item.ruta
                };
            });

            aplicarPermisosMenu();
        })
        .catch(error => {
            console.error('[menu] Error al obtener permisos (el menu no se filtra):', error);
        });
}

function TieneAcceso(nombreModulo) {
    for (let i = 0; i < permisosGlobales.length; i++) {
        let permiso = permisosGlobales[i];
        if (permiso.nombre_modulo === nombreModulo &&
            Number(permiso.status) === 1 &&
            Number(permiso.id_permiso) === 2) {
            return true;
        }
    }
    return false;
}

function urlTienePermiso(urlModulo, modulosPorRuta, modulosPorNombre) {
    const urlKey = urlModulo.toLowerCase();

    if (modulosPorRuta[urlKey]) return true;

    if (modulosPorNombre[urlKey]) return true;

    for (let ruta in modulosPorRuta) {
        if (urlKey.startsWith(ruta + '_') || urlKey.startsWith(ruta + '-')) return true;
    }

    for (let nombreKey in modulosPorNombre) {
        if (urlKey === nombreKey) continue;
        if (urlKey.includes(nombreKey) || nombreKey.includes(urlKey)) return true;
    }

    return false;
}

function navItemTienePermiso(enlace, modulosPorRuta, modulosPorNombre) {
    const navItem = enlace.closest('.nav-item');
    if (!navItem) return false;

    // Titulo del grupo padre (ej: "Reportes" para sus sub-items)
    const tituloEl = navItem.querySelector('a[data-bs-toggle="collapse"] p')
        || navItem.querySelector(':scope > a p');
    if (!tituloEl) return false;

    const titulo = tituloEl.textContent.trim();
    if (!titulo) return false;

    const tituloKey = titulo.toLowerCase().replace(/\s+/g, '_').replace(/[^a-z0-9_]/g, '');

    if (modulosPorNombre[tituloKey]) return true;

    for (let nombreKey in modulosPorNombre) {
        if (tituloKey.includes(nombreKey) || nombreKey.includes(tituloKey)) return true;
    }

    return false;
}

function aplicarPermisosMenu() {
    const modulosPorRuta = {};
    const modulosPorNombre = {};

    permisosGlobales.forEach(permiso => {
        if (Number(permiso.id_permiso) === 2 && Number(permiso.status) === 1) {
            if (permiso.ruta) {
                modulosPorRuta[permiso.ruta.toLowerCase()] = true;
            }
            if (permiso.nombre_modulo) {
                const nombreKey = String(permiso.nombre_modulo)
                    .toLowerCase()
                    .replace(/\s+/g, '_')
                    .replace(/[^a-z0-9_]/g, '');
                modulosPorNombre[nombreKey] = true;
            }
        }
    });

    // Diagnostico: modulos visibles segun permisos del rol
    console.info('[menu] Modulos con permiso Consultar:', Object.keys(modulosPorRuta), Object.keys(modulosPorNombre));

    // Fail-open: si no se armo ningun modulo, no ocultar nada
    if (Object.keys(modulosPorRuta).length === 0 && Object.keys(modulosPorNombre).length === 0) {
        console.warn('[menu] Ningun modulo con permiso Consultar; el menu no se filtra.');
        return;
    }

    const hiddenItems = [];
    const ocultados = [];

    document.querySelectorAll('a[href*="url="]').forEach(enlace => {
        try {
            const href = enlace.getAttribute('href');
            const urlMatch = href.match(/url=([^&]+)/);
            if (!urlMatch) return;

            const urlModulo = urlMatch[1];

            if (urlModulo === 'carrito'
                || enlace.closest('.cart-dropdown')
                || enlace.closest('.carrito-nav-item')
                || enlace.classList.contains('cart-icon')) {
                return;
            }

            let tienePermiso = urlTienePermiso(urlModulo, modulosPorRuta, modulosPorNombre);

            if (!tienePermiso && enlace.closest('.nav-collapse li')) {
                tienePermiso = navItemTienePermiso(enlace, modulosPorRuta, modulosPorNombre);
            }

            if (!tienePermiso) {
                ocultados.push(urlModulo);
                const subItem = enlace.closest('.nav-collapse li');
                if (subItem) {
                    subItem.classList.add('menu-hidden');
                    hiddenItems.push(subItem);
                } else {
                    const liPadre = enlace.closest('.nav-item');
                    if (liPadre) {
                        liPadre.classList.add('menu-hidden');
                        hiddenItems.push(liPadre);
                    }
                }
            }
        } catch (e) {
            // Un error en un enlace no debe romper el resto del menu
            console.warn('[menu] Error procesando enlace, se deja visible:', e);
        }
    });

    if (ocultados.length > 0) {
        console.info('[menu] Opciones ocultas por falta de permiso:', ocultados);
    }

    hiddenItems.forEach(el => {
        el.style.display = 'none';
    });

    document.querySelectorAll('.nav-item').forEach(item => {
        const collapse = item.querySelector('.nav-collapse');
        if (collapse) {
            const visibles = collapse.querySelectorAll('li:not(.menu-hidden)');
            if (visibles.length === 0) {
                item.style.display = 'none';
            }
        }
    });

    document.querySelectorAll('.nav-section').forEach(seccion => {
        const hijosVisibles = seccion.querySelectorAll('.nav-item:not([style*="display: none"])');
        if (hijosVisibles.length === 0) {
            seccion.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    ObtenerAccesos();
});
