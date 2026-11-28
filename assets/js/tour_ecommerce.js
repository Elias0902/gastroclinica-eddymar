/* ============================================================
   tour_ecommerce.js
   Recorrido guiado / ayuda interactiva de la Tienda Naty's.
   Se enlaza con el botón #iniciarTour de la vista ecommerce.
   ============================================================ */
(function () {
    'use strict';

    var KEY_DONE = 'natys_tour_done';

    var PASOS = [
        {
            titulo: '¡Bienvenido a la Tienda Naty\'s!',
            texto: 'Este pequeño recorrido te mostrará cómo comprar nuestras galletas artesanales. Usa <b>Siguiente</b> para avanzar o <b>Saltar</b> para terminar.',
            posicion: 'centro'
        },
        {
            sel: '#searchInput',
            titulo: 'Busca tu galleta',
            texto: 'Escribe aquí el nombre de la galleta que deseas: <i>chocolate, avena, limón</i>... Te mostraremos sugerencias al instante.',
            posicion: 'abajo'
        },
        {
            sel: '.producto-card .btn-agregar, .producto-card .btn-agregar-carrito, .suggestion-add',
            titulo: 'Agrega al carrito',
            texto: 'Cada clic en <b>Agregar</b> suma <b>1 caja</b> del producto a tu carrito. Ajusta la cantidad desde el carrito después.',
            posicion: 'abajo'
        },
        {
            sel: '.cart-dropdown-publico, #cartDropdown',
            titulo: 'Tu carrito',
            texto: 'Revisa aquí los productos agregados. Recuerda: cada pedido debe llevar entre <b>100 y 300 cajas</b>.',
            posicion: 'abajo'
        },
        {
            sel: '.btn-ver-ofertas',
            titulo: 'Ofertas y promociones',
            texto: 'Consulta aquí las promociones vigentes (porcentajes, montos fijos y 2x1) aplicables a tu pedido.',
            posicion: 'abajo'
        },
        {
            titulo: '¡Listo para comprar!',
            texto: 'Al superar las <b>100 cajas</b>, podrás completar tu pedido desde el carrito o la opción <b>Pagar</b>. Si aún no tienes cuenta, inicia sesión para guardar tu carrito. ¡Disfruta!',
            posicion: 'centro'
        }
    ];

    var estado = { indice: 0, activo: false };

    function crearEl(tag, cls, html) {
        var el = document.createElement(tag);
        if (cls) el.className = cls;
        if (html !== undefined) el.innerHTML = html;
        return el;
    }

    function inyectarEstilos() {
        if (document.getElementById('natys-tour-estilos')) return;
        var style = document.createElement('style');
        style.id = 'natys-tour-estilos';
        style.textContent = '\
            .natys-tour-overlay {\
                position: fixed; inset: 0; z-index: 2147483000;\
                background: rgba(0,0,0,0.45); display: flex; align-items: center; justify-content: center;\
                font-family: inherit;\
            }\
            .natys-tour-hoyo {\
                position: fixed; z-index: 2147483001; pointer-events: none;\
                border-radius: 14px;\
                box-shadow: 0 0 0 99999px rgba(0,0,0,0.55);\
                border: 2px solid #cc1d1d;\
                transition: all 0.25s ease;\
            }\
            .natys-tour-burbuja {\
                position: fixed; z-index: 2147483002; width: 340px; max-width: calc(100vw - 24px);\
                background: #ffffff; border-radius: 16px; padding: 20px 20px 14px;\
                box-shadow: 0 18px 50px rgba(0,0,0,0.35); color: #1f2937;\
            }\
            body.dark-mode .natys-tour-burbuja { background: #181d2d; color: #e7e9f0; }\
            .natys-tour-burbuja .natys-tour-num {\
                display: inline-flex; align-items: center; justify-content: center;\
                width: 22px; height: 22px; border-radius: 50%; font-size: 12px; font-weight: 700;\
                background: #cc1d1d; color: #fff; margin-bottom: 8px;\
            }\
            .natys-tour-burbuja h5 { margin: 0 0 6px; font-weight: 700; font-size: 16px; color: #cc1d1d; }\
            .natys-tour-burbuja p { margin: 0 0 14px; font-size: 13.5px; line-height: 1.5; }\
            .natys-tour-cta { display: flex; align-items: center; justify-content: space-between; gap: 8px; }\
            .natys-tour-cta .natys-tour-pips { display: flex; gap: 5px; }\
            .natys-tour-cta .natys-tour-pip { width: 7px; height: 7px; border-radius: 50%; background: #d1d5db; }\
            .natys-tour-cta .natys-tour-pip.activo { background: #cc1d1d; }\
            .natys-tour-btn {\
                border: none; border-radius: 20px; padding: 7px 16px; font-size: 13px; font-weight: 600;\
                cursor: pointer; transition: opacity 0.15s ease;\
            }\
            .natys-tour-btn:hover { opacity: 0.88; }\
            .natys-tour-btn-saltar { background: transparent; color: #6b7280; }\
            .natys-tour-btn-atras { background: #e5e7eb; color: #374151; }\
            .natys-tour-btn-sig { background: #cc1d1d; color: #fff; }\
            .natys-tour-cerrar {\
                position: absolute; top: 8px; right: 10px; border: none; background: transparent;\
                color: #9ca3af; font-size: 18px; cursor: pointer; line-height: 1;\
            }\
        ';
        document.head.appendChild(style);
    }

    function obtenerTarget(sel) {
        if (!sel) return null;
        var target = null;
        try {
            if (sel.indexOf('#') === 0) { target = document.getElementById(sel.substring(1)); }
            else {
                var list = document.querySelectorAll(sel);
                var found = null;
                list.forEach(function (el) {
                    if (found) return;
                    var style = window.getComputedStyle(el);
                    if (style.display !== 'none' && style.visibility !== 'hidden') found = el;
                });
                target = found || list[0] || null;
            }
        } catch (e) { target = null; }
        return target;
    }

    function posicionarBurbuja(burbuja, rect, pos) {
        var bw = burbuja.offsetWidth || 340;
        var bh = burbuja.offsetHeight || 120;
        var pad = 14;
        var ventana = { w: window.innerWidth, h: window.innerHeight };
        var left = Math.min(Math.max(12, rect.left + rect.width / 2 - bw / 2), ventana.w - bw - 12);
        var top;

        if (pos === 'centro' || !rect.width) {
            burbuja.style.left = '50%';
            burbuja.style.top = '50%';
            burbuja.style.transform = 'translate(-50%, -50%)';
            return;
        }

        if (pos === 'arriba') {
            if (rect.top - bh - pad > 0) {
                top = rect.top - bh - pad;
            } else {
                top = rect.bottom + pad;
            }
        } else {
            if (rect.bottom + bh + pad < ventana.h) {
                top = rect.bottom + pad;
            } else if (rect.top - bh - pad > 0) {
                top = rect.top - bh - pad;
            } else {
                top = 12;
            }
        }
        burbuja.style.transform = 'none';
        burbuja.style.left = left + 'px';
        burbuja.style.top = top + 'px';
    }

    function mostrarPaso() {
        var over = document.querySelector('.natys-tour-overlay');
        if (!over) { cerrar(); return; }

        var paso = PASOS[estado.indice];
        var hole = document.querySelector('.natys-tour-hoyo');
        var burbuja = document.querySelector('.natys-tour-burbuja');
        var elHoyo = document.querySelector('.natys-tour-encendido');

        // Titulo / texto
        var num = document.querySelector('.natys-tour-num');
        if (num) num.textContent = (estado.indice + 1).toString().padStart(2, '0');
        var h5 = document.querySelector('.natys-tour-titulo');
        if (h5) h5.textContent = paso.titulo;
        var p = document.querySelector('.natys-tour-texto');
        if (p) p.innerHTML = paso.texto;

        // Pips
        var pips = document.querySelector('.natys-tour-pips');
        if (pips) {
            pips.innerHTML = '';
            PASOS.forEach(function (_, i) {
                pips.appendChild(crearEl('span', 'natys-tour-pip' + (i === estado.indice ? ' activo' : '')));
            });
        }

        // Botones
        var btnAtras = document.querySelector('.natys-tour-btn-atras');
        var btnSig = document.querySelector('.natys-tour-btn-sig');
        if (btnAtras) btnAtras.style.visibility = estado.indice === 0 ? 'hidden' : 'visible';
        if (btnSig) btnSig.textContent = estado.indice === PASOS.length - 1 ? 'Finalizar' : 'Siguiente';

        // Spotlight target
        var target = obtenerTarget(paso.sel);
        if (elHoyo) {
            elHoyo.classList.remove('natys-tour-encendido');
            elHoyo.classList.add('natys-tour-apagado');
        }
        if (hole) hole.style.display = target ? 'block' : 'none';

        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function () {
                if (!estado.activo) return;
                var r = target.getBoundingClientRect();
                if (hole) {
                    hole.style.display = 'block';
                    hole.style.left = (r.left - 4) + 'px';
                    hole.style.top = (r.top - 4) + 'px';
                    hole.style.width = (r.width + 8) + 'px';
                    hole.style.height = (r.height + 8) + 'px';
                }
                posicionarBurbuja(burbuja, r, paso.posicion || 'abajo');
            }, 350);
        } else {
            burbuja.style.left = '50%';
            burbuja.style.top = '50%';
            burbuja.style.transform = 'translate(-50%, -50%)';
        }
    }

    function construir() {
        inyectarEstilos();
        var over = crearEl('div', 'natys-tour-overlay');
        over.appendChild(crearEl('div', 'natys-tour-hoyo'));
        over.appendChild(crearEl('div', 'natys-tour-burbuja',
            '<button class="natys-tour-cerrar" title="Saltar">×</button>' +
            '<span class="natys-tour-num">01</span>' +
            '<h5 class="natys-tour-titulo"></h5>' +
            '<p class="natys-tour-texto"></p>' +
            '<div class="natys-tour-cta">' +
            '<div class="natys-tour-pips"></div>' +
            '<div style="display:flex;gap:6px;">' +
            '<button class="natys-tour-btn natys-tour-btn-atras">Atrás</button>' +
            '<button class="natys-tour-btn natys-tour-btn-sig">Siguiente</button>' +
            '</div></div>'
        ));
        document.body.appendChild(over);

        over.querySelector('.natys-tour-cerrar').addEventListener('click', cerrar);
        var btnAt = over.querySelector('.natys-tour-btn-atras');
        btnAt.addEventListener('click', function () {
            if (estado.indice > 0) { estado.indice--; mostrarPaso(); }
        });
        over.querySelector('.natys-tour-btn-sig').addEventListener('click', function () {
            if (estado.indice < PASOS.length - 1) { estado.indice++; mostrarPaso(); }
            else { cerrar(); }
        });
    }

    function iniciar() {
        if (estado.activo) return;
        estado.activo = true;
        estado.indice = 0;
        try { localStorage.setItem(KEY_DONE, '1'); } catch (e) {}
        construir();
        mostrarPaso();
    }

    function cerrar() {
        estado.activo = false;
        try { localStorage.setItem(KEY_DONE, '1'); } catch (e) {}
        var over = document.querySelector('.natys-tour-overlay');
        if (over && over.parentNode) over.parentNode.removeChild(over);
    }

    window.iniciarTourEcommerce = iniciar;

    function onReady(fn) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    onReady(function () {
        try {
            if (localStorage.getItem(KEY_DONE) !== '1' && document.querySelector('.producto-card, .search-container')) {
                setTimeout(iniciar, 800);
            }
        } catch (e) {}
        var btn = document.getElementById('iniciarTour');
        if (btn) btn.addEventListener('click', function (e) { e.stopPropagation(); iniciar(); });
    });
})();