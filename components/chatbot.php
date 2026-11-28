<?php
/**
 * Natys Asistente - Asistente virtual del sistema Larense C.A
 * Widget flotante en la esquina inferior derecha.
 *
 * Caracteristicas:
 *  - Motor dual: microservicio Python (Gemini) con fallback PHP.
 *  - Renderizado Markdown seguro (gracias, listas, tablas, codigo, enlaces).
 *  - Sugerencias rapidas segun el ROL del usuario.
 *  - Historial persistente: carga la conversacion guardada en BD al abrir.
 *  - Acciones por mensaje: copiar, "me gusta"/"no me gusta".
 *  - Reporte PDF: muestra un boton de descarga cuando la IA lo genera.
 *  - Modo oscuro con preferencia guardada.
 */

$_cb_rol = strtolower(trim($_SESSION['s_usuario']['rol_usuario'] ?? ''));
$_cb_rol = str_replace(['á','é','í','ó','ú','ü','ñ'], ['a','e','i','o','u','u','n'], $_cb_rol);

$_cb_nombre = $_SESSION['s_usuario']['nombre_usuario'] ?? 'Usuario';
$_cb_avatar = $_SESSION['s_usuario']['avatar'] ?? '';

// chips por rol (pregunta real => texto del chip)
$_cb_chips = [
    'Dime el estado actual del sistema'     => '📊 Estado del sistema',
    'Que productos tenemos disponibles'      => '📦 Productos disponibles',
    'Cuales son las ventas de hoy'           => '🛒 Ventas hoy',
    'Que esta agotado o en stock bajo'       => '⚠️ Alertas de stock',
    'Cuantos clientes tenemos'               => '👥 Total clientes',
    'Cual es la galleta mas vendida'         => '🏆 Mas vendido',
];

if (strpos($_cb_rol, 'cliente') !== false || $_cb_rol === 'usuario') {
    $_cb_chips = [
        'Como van mis pedidos'                => '🛒 Mis pedidos',
        'Cuando llega mi entrega'             => '🚚 Mis entregas',
        'Cuanto debo'                         => '💰 Mi saldo',
        'Que promociones hay activas'         => '🎁 Promociones',
    ];
} elseif (strpos($_cb_rol, 'finanz') !== false) {
    $_cb_chips = [
        'Cuales son los pagos de hoy'         => '💰 Pagos de hoy',
        'Cuanto hay pendiente por cobrar'     => '🧾 Cuentas por cobrar',
        'Cuanto debemos a proveedores'        => '📉 Cuentas por pagar',
        'Cuanto hemos gastado en compras este mes' => '🛒 Compras del mes',
        'Analiza la situacion financiera y dame recomendaciones' => '🤖 Análisis y recomendaciones',
    ];
} elseif (strpos($_cb_rol, 'vendedor') !== false) {
    $_cb_chips = [
        'Cuantos clientes tenemos'            => '👥 Total clientes',
        'Que productos tenemos disponibles'   => '📦 Productos disponibles',
        'Cuales son las ventas de hoy'        => '🛒 Ventas hoy',
        'Que promociones hay activas'         => '🎁 Promociones activas',
        'Analiza las ventas del mes y dame recomendaciones' => '🤖 Análisis de ventas',
    ];
} elseif (strpos($_cb_rol, 'repartidor') !== false || strpos($_cb_rol, 'delivery') !== false) {
    $_cb_chips = [
        'Cuantas entregas hay pendientes'     => '🚚 Entregas pendientes',
        'Que entregas hay programadas para hoy' => '📅 Entregas de hoy',
    ];
} elseif (strpos($_cb_rol, 'despachador') !== false) {
    $_cb_chips = [
        'Cuantas entregas hay pendientes'     => '🚚 Entregas pendientes',
        'Que entregas hay programadas para hoy' => '📅 Entregas de hoy',
        'Que pedidos estan en proceso'        => '🛒 Pedidos en proceso',
    ];
}

// chips de IA adicionales para perfiles de negocio
$esCliente = (strpos($_cb_rol, 'cliente') !== false || $_cb_rol === 'usuario');
if (!$esCliente) {
    $_cb_chips['Observa el sistema y dame recomendaciones para mejorar'] = '🤖 ¿Qué me recomiendas?';
}

// para JS: pares [pregunta, etiqueta]
$__chipsJs = [];
foreach ($_cb_chips as $pregunta => $label) {
    $__chipsJs[] = [$pregunta, $label];
}
$__chipsJs = json_encode($__chipsJs, JSON_UNESCAPED_UNICODE);
if ($__chipsJs === false) $__chipsJs = '[]';
$__nombreJs = json_encode($_cb_nombre, JSON_UNESCAPED_UNICODE);
$__avatarJs = json_encode($_cb_avatar, JSON_UNESCAPED_UNICODE);
$__ctxJs    = json_encode(ucfirst(str_replace(['_','-'], ' ', $_cb_rol)) ?: 'Asistente', JSON_UNESCAPED_UNICODE);
?>

<!-- ==========================================================
     NATYS ASISTENTE — WIDGET FLOTANTE v2
========================================================== -->
<div id="natys-asistente" class="chatbot-widget"
     data-user-name="<?php echo htmlspecialchars($_cb_nombre, ENT_QUOTES); ?>"
     data-user-avatar="<?php echo htmlspecialchars($_cb_avatar ?? '', ENT_QUOTES); ?>">

    <!-- Boton flotante -->
    <button class="chatbot-toggle" id="chatbotToggle" type="button" aria-label="Abrir asistente Natys">
        <span class="chatbot-avatar"><i class="fas fa-robot"></i><span class="chatbot-status online"></span></span>
        <span class="chatbot-label">Natys</span>
    </button>

    <!-- Ventana del chat -->
    <div class="chatbot-window" id="chatbotWindow" aria-hidden="true">
        <!-- Header -->
        <header class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar-small"><i class="fas fa-robot"></i><span class="chatbot-status online"></span></div>
                <div class="chatbot-title">
                    <h6 id="chatbotContexto">Asistente</h6>
                    <small>Natys Asistente · con IA</small>
                </div>
            </div>
            <div class="chatbot-actions">
                <button class="btn-icon btn-theme" type="button" id="btnTheme" aria-label="Cambiar tema"><i class="fas fa-moon" id="themeIcon"></i></button>
                <button class="btn-icon btn-minimize" type="button" id="btnMinimize" aria-label="Minimizar"><i class="fas fa-minus"></i></button>
                <button class="btn-icon btn-close" type="button" id="btnClose" aria-label="Cerrar"><i class="fas fa-times"></i></button>
            </div>
        </header>

        <!-- Cuerpo -->
        <div class="chatbot-main">
            <div class="chatbot-messages" id="chatbotMessages" role="log" aria-live="polite">
                <!-- los mensajes se inyectan por JS -->
            </div>

            <div class="chatbot-typing" id="chatbotTyping" style="display:none;">
                <div class="typing-indicator"><span></span><span></span><span></span></div>
                <small id="chatbotTypingText">Natys esta pensando...</small>
            </div>
        </div>

        <!-- Sugerencias rapidas -->
        <div class="chatbot-suggestions" id="chatbotSuggestions"></div>

        <!-- Emoji picker -->
        <div class="emoji-picker" id="emojiPicker" style="display:none;">
            <div class="emoji-grid">
                <span data-e="👋">👋</span><span data-e="👍">👍</span><span data-e="❤️">❤️</span>
                <span data-e="😊">😊</span><span data-e="🎉">🎉</span><span data-e="🔥">🔥</span>
                <span data-e="😎">😎</span><span data-e="🤔">🤔</span><span data-e="👌">👌</span>
                <span data-e="✅">✅</span><span data-e="📦">📦</span><span data-e="📄">📄</span>
            </div>
        </div>

        <!-- Entrada -->
        <div class="chatbot-input-area">
            <div class="chatbot-input-wrapper">
                <textarea id="chatbotInput" class="chatbot-input" rows="1" placeholder="Escribe tu consulta..." autocomplete="off"></textarea>
                <button class="btn-emoji" type="button" id="btnEmoji" aria-label="Emojis"><i class="far fa-smile"></i></button>
            </div>
            <button class="btn-send" type="button" id="btnSend" aria-label="Enviar"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</div>

<style>
/* === NATYS ASISTENTE v2 === */
#natys-asistente.chatbot-widget {
    --cb-primary: #cc1d1d;
    --cb-primary-2: #8b1515;
    --cb-text: #333;
    --cb-muted: #8a8f98;
    --cb-bg-window: #ffffff;
    --cb-bg-chat: #f3f5fa;
    --cb-bubble-bot: #ffffff;
    --cb-border: #e6e9f0;
    --cb-chip-bg: #fef2f2;
    --cb-chip-border: #fecaca;
    --cb-shadow: 0 18px 50px rgba(23, 30, 38, .22);
    --cb-code-bg: #f1f3f9;
}

#natys-asistente.chatbot-widget.dark {
    --cb-text: #e6e8ef;
    --cb-muted: #9aa0ad;
    --cb-bg-window: #232b37;
    --cb-bg-chat: #181f29;
    --cb-bubble-bot: #2a3442;
    --cb-border: #333e4d;
    --cb-chip-bg: #2f2530;
    --cb-chip-border: #5b2430;
    --cb-shadow: 0 18px 50px rgba(0, 0, 0, .55);
    --cb-code-bg: #232b37;
}

.chatbot-widget {
    position: fixed;
    bottom: 22px;
    right: 22px;
    z-index: 999999;
    font-family: inherit;
}

/* ---- Boton flotante ---- */
.chatbot-toggle {
    background: linear-gradient(135deg, var(--cb-primary) 0%, var(--cb-primary-2) 100%);
    border: none;
    border-radius: 999px;
    padding: 12px 16px 12px 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    color: #fff;
    box-shadow: 0 8px 24px rgba(204, 29, 29, .45);
    transition: all .28s cubic-bezier(.2, .8, .2, 1);
    width: 52px;
    height: 52px;
    overflow: hidden;
}
.chatbot-toggle:hover { width: 138px; }
.chatbot-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: rgba(255, 255, 255, .22);
    display: flex; align-items: center; justify-content: center;
    position: relative; flex-shrink: 0;
}
.chatbot-avatar i { font-size: 15px; color: #fff; }
.chatbot-status {
    position: absolute; bottom: 1px; right: 1px;
    width: 9px; height: 9px; border-radius: 50%;
    border: 2px solid var(--cb-primary-2);
    background: #28a745;
    animation: pu-okcb 2s infinite;
}
@keyframes pu-okcb { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
.chatbot-label { font-weight: 600; font-size: 14px; white-space: nowrap; opacity: 0; width: 0; transition: all .28s ease; }
.chatbot-toggle:hover .chatbot-label { opacity: 1; width: auto; }

/* ---- Ventana ---- */
.chatbot-window {
    position: absolute; bottom: 70px; right: 0;
    width: 400px; height: 580px;
    background: var(--cb-bg-window); color: var(--cb-text);
    border-radius: 22px;
    box-shadow: var(--cb-shadow);
    border: 1px solid var(--cb-border);
    display: none; flex-direction: column; overflow: hidden;
}
.chatbot-window.active { display: flex; animation: cb-up .25s ease; }
@keyframes cb-up { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }

/* ---- Header ---- */
.chatbot-header {
    background: linear-gradient(135deg, var(--cb-primary) 0%, var(--cb-primary-2) 100%);
    padding: 14px 16px;
    display: flex; align-items: center; justify-content: space-between;
    color: #fff;
}
.chatbot-header-info { display: flex; align-items: center; gap: 12px; }
.chatbot-avatar-small {
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(255, 255, 255, .2);
    display: flex; align-items: center; justify-content: center; position: relative;
}
.chatbot-avatar-small i { font-size: 17px; }
.chatbot-title h6 { margin: 0; font-size: 14px; font-weight: 700; letter-spacing: .2px; }
.chatbot-title small { opacity: .82; font-size: 11px; }
.chatbot-actions { display: flex; gap: 6px; }
.btn-icon {
    background: rgba(255, 255, 255, .16); border: none; color: #fff;
    width: 28px; height: 28px; border-radius: 10px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; transition: all .2s ease;
}
.btn-icon:hover { background: rgba(255, 255, 255, .32); }

/* ---- Cuerpo de mensajes ---- */
.chatbot-main { flex: 1; display: flex; flex-direction: column; position: relative; overflow: hidden; }
.chatbot-messages {
    flex: 1; overflow-y: auto; padding: 18px 14px;
    background: var(--cb-bg-chat);
    scroll-behavior: smooth;
}
.chatbot-messages::-webkit-scrollbar { width: 6px; }
.chatbot-messages::-webkit-scrollbar-track { background: transparent; }
.chatbot-messages::-webkit-scrollbar-thumb { background: rgba(120, 130, 145, .35); border-radius: 3px; }

.msg { display: flex; gap: 9px; margin-bottom: 14px; animation: cb-fade .25s ease; }
@keyframes cb-fade { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; } }

.msg .m-avatar {
    width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 13px;
    background: linear-gradient(135deg, #cc1d1d, #8b1515); color: #fff;
    overflow: hidden;
}
.msg.user .m-avatar { background: #5a6472; }
.msg.user .m-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }

.col { max-width: 78%; min-width: 0; }

.msg .m-bubble {
    background: var(--cb-bubble-bot);
    border: 1px solid var(--cb-border);
    border-radius: 16px 16px 16px 5px;
    padding: 11px 13px;
    font-size: 13px; line-height: 1.55; color: var(--cb-text);
    box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    word-wrap: break-word;
}
.msg.user { flex-direction: row-reverse; }
.msg.user .m-bubble {
    background: linear-gradient(135deg, #cc1d1d, #8b1515); color: #fff; border: none;
    border-radius: 16px 16px 5px 16px;
}
.msg .m-meta { font-size: 10px; color: var(--cb-muted); margin-top: 3px; display: flex; gap: 8px; align-items: center; }

/* ---- Acciones sobre mensajes del bot ---- */
.m-actions { display: flex; gap: 2px; margin-top: 7px; }
.m-actions button {
    background: transparent; border: none; cursor: pointer;
    color: var(--cb-muted); font-size: 12px; padding: 3px 7px; border-radius: 8px;
    transition: all .15s ease;
}
.m-actions button:hover { background: rgba(128, 136, 150, .18); color: var(--cb-text); }
.m-actions button.liked { color: #2e9e5b; }
.m-actions button.disliked { color: #d93025; }

/* ---- Contenido markdown ---- */
.m-bubble p { margin: 0 0 7px; }
.m-bubble p:last-child { margin-bottom: 0; }
.m-bubble h4, .m-bubble h5 { margin: 10px 0 5px; font-size: 13.5px; }
.m-bubble ul, .m-bubble ol { margin: 4px 0 8px; padding-left: 20px; }
.m-bubble li { margin-bottom: 3px; }
.m-bubble code { background: var(--cb-code-bg); padding: 1px 5px; border-radius: 5px; font-size: 12px; font-family: Consolas, monospace; }
.m-bubble pre { background: var(--cb-code-bg); padding: 10px; border-radius: 10px; overflow-x: auto; margin: 8px 0; }
.m-bubble pre code { background: none; padding: 0; }
.m-bubble a { color: var(--cb-primary); text-decoration: underline; }
.m-bubble table { width: 100%; border-collapse: collapse; margin: 8px 0; font-size: 12px; }
.m-bubble th, .m-bubble td { border: 1px solid var(--cb-border); padding: 5px 7px; text-align: left; }
.m-bubble th { background: var(--cb-code-bg); font-weight: 600; }
.m-bubble blockquote { margin: 6px 0; padding: 4px 12px; border-left: 3px solid var(--cb-primary); color: var(--cb-muted); }

/* ---- Reporte PDF ---- */
.cb-reporte {
    display: inline-flex; align-items: center; gap: 8px;
    margin-top: 10px; padding: 9px 14px;
    background: var(--cb-chip-bg); color: var(--cb-primary);
    border: 1px solid var(--cb-chip-border); border-radius: 12px;
    font-size: 12px; font-weight: 600; cursor: pointer;
    text-decoration: none; transition: all .2s ease;
}
.cb-reporte:hover { background: var(--cb-primary); color: #fff; border-color: var(--cb-primary); }
.cb-reporte i { font-size: 13px; }

/* ---- Errores y estado ---- */
.m-bubble.error { background: #fdecea; color: #b3261e; border-color: #f6c8c4; }
.chatbot-window.dark .m-bubble.error { background: #3a2326; color: #ffb4ab; border-color: #5d3338; }

/* ---- Typing ---- */
.chatbot-typing {
    display: flex; align-items: center; gap: 9px;
    padding: 9px 16px; background: var(--cb-bg-chat);
    font-size: 12px; color: var(--cb-muted);
    border-top: 1px solid var(--cb-border);
}
.typing-indicator { display: flex; gap: 4px; }
.typing-indicator span {
    width: 7px; height: 7px; border-radius: 50%; background: var(--cb-primary);
    animation: cb-tp 1.3s infinite ease-in-out both;
}
.typing-indicator span:nth-child(2) { animation-delay: -.18s; }
.typing-indicator span:nth-child(3) { animation-delay: -.36s; }
@keyframes cb-tp { 0%, 80%, 100% { transform: scale(.6); opacity: .45; } 40% { transform: scale(1); opacity: 1; } }

/* ---- Sugerencias ---- */
.chatbot-suggestions {
    display: flex; flex-wrap: wrap; gap: 8px;
    padding: 10px 14px; background: var(--cb-bg-window);
    border-top: 1px solid var(--cb-border);
    max-height: 96px; overflow-y: auto;
}
.suggestion-chip {
    background: var(--cb-chip-bg); border: 1px solid var(--cb-chip-border);
    color: var(--cb-primary); padding: 6px 12px; border-radius: 999px;
    font-size: 12px; cursor: pointer; white-space: nowrap;
    transition: all .18s ease;
}
.suggestion-chip:hover { background: var(--cb-primary); color: #fff; border-color: var(--cb-primary); }

/* ---- Input ---- */
.chatbot-input-area {
    padding: 11px 12px; background: var(--cb-bg-window);
    border-top: 1px solid var(--cb-border);
    display: flex; gap: 9px; align-items: flex-end;
}
.chatbot-input-wrapper { flex: 1; position: relative; }
.chatbot-input {
    width: 100%; resize: none;
    padding: 10px 38px 10px 14px;
    border: 1px solid var(--cb-border); border-radius: 16px;
    background: var(--cb-bg-chat); color: var(--cb-text);
    font-size: 13px; font-family: inherit; outline: none;
    max-height: 96px; overflow-y: auto;
    transition: border-color .2s ease, box-shadow .2s ease;
}
.chatbot-input:focus { border-color: var(--cb-primary); box-shadow: 0 0 0 3px rgba(204, 29, 29, .12); }
.chatbot-input::placeholder { color: var(--cb-muted); }
.btn-emoji {
    position: absolute; right: 8px; bottom: 9px;
    background: none; border: none; color: var(--cb-muted); cursor: pointer;
    font-size: 15px; transition: color .2s ease;
}
.btn-emoji:hover { color: var(--cb-primary); }
.btn-send {
    width: 42px; height: 42px; border: none; border-radius: 50%;
    background: linear-gradient(135deg, var(--cb-primary), var(--cb-primary-2));
    color: #fff; cursor: pointer; font-size: 14px;
    display: flex; align-items: center; justify-content: center;
    transition: transform .15s ease, box-shadow .2s ease;
    flex-shrink: 0;
}
.btn-send:hover { transform: scale(1.06); box-shadow: 0 5px 14px rgba(204, 29, 29, .35); }
.btn-send:disabled { opacity: .5; cursor: not-allowed; transform: none; }

/* ---- Emoji picker ---- */
.emoji-picker {
    position: absolute; bottom: 78px; right: 12px;
    background: var(--cb-bg-window); border: 1px solid var(--cb-border);
    border-radius: 16px; box-shadow: var(--cb-shadow);
    padding: 12px; z-index: 100000;
}
.emoji-grid { display: grid; grid-template-columns: repeat(6, 1fr); gap: 7px; }
.emoji-grid span { font-size: 19px; cursor: pointer; padding: 4px; border-radius: 8px; text-align: center; transition: background .15s; }
.emoji-grid span:hover { background: var(--cb-chip-bg); }

/* ---- Responsive ---- */
@media (max-width: 520px) {
    .chatbot-window { width: calc(100vw - 36px); height: 62vh; right: -8px; bottom: 76px; }
    .chatbot-widget { right: 12px; bottom: 12px; }
}
</style>

<script>
(function () {
    "use strict";

    var CHIPS = <?php echo $__chipsJs; ?>;
    var ES_CLIENTE = <?php echo $esCliente ? 'true' : 'false'; ?>;
    var NOMBRE = <?php echo $__nombreJs; ?>;
    var AVATAR = <?php echo $__avatarJs; ?>;

    var widget = document.getElementById('natys-asistente');
    var windowEl = document.getElementById('chatbotWindow');
    var messagesEl = document.getElementById('chatbotMessages');
    var inputEl = document.getElementById('chatbotInput');
    var typingEl = document.getElementById('chatbotTyping');
    var typingText = document.getElementById('chatbotTypingText');
    var btnSend = document.getElementById('btnSend');
    var suggestionsEl = document.getElementById('chatbotSuggestions');
    var emojiPicker = document.getElementById('emojiPicker');

    var isTyping = false;
    var openedOnce = false;

    /* ------------------------- utilidades ------------------------- */
    function esc(t) {
        var div = document.createElement('div');
        div.textContent = t == null ? '' : String(t);
        return div.innerHTML;
    }
    function hora() {
        return new Date().toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    }
    function scrollBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }
    function getSessionId() {
        var sid = localStorage.getItem('chatbot_session_id');
        if (!sid) {
            sid = 'sess_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('chatbot_session_id', sid);
        }
        return sid;
    }

    /* ----------------------- Markdown minimo ---------------------- */
    function splitRow(line) {
        var s = line.replace(/^\||\|$/g, '').split('|');
        return s.map(function (c) { return c.trim(); });
    }
    function md(texto) {
        var t = texto == null ? '' : String(texto).replace(/\r\n/g, '\n');
        t = esc(t);

        var blocks = [];
        t = t.replace(/```[^\n]*\n([\s\S]*?)```/g, function (m, code) {
            var idx = blocks.push('<pre><code>' + code.replace(/[ \t]+$/gm, '') + '</code></pre>') - 1;
            return '\u0001BLK' + idx + '\u0001';
        });

        var lines = t.split('\n');
        var out = [];
        var i = 0;
        while (i < lines.length) {
            var ln = lines[i].trim();
            if (/^\|.*\|$/.test(ln) && i + 1 < lines.length && /^\|?:?-{2,}.*$/.test(lines[i + 1].trim())) {
                var headers = splitRow(ln);
                i += 2;
                var rows = [];
                while (i < lines.length && /^\|.*\|$/.test(lines[i].trim())) {
                    rows.push(splitRow(lines[i].trim()));
                    i++;
                }
                var h = '<table><thead><tr>' + headers.map(function (x) { return '<th>' + x + '</th>'; }).join('') + '</tr></thead><tbody>';
                var b = rows.map(function (r) {
                    return '<tr>' + headers.map(function (_x, k) { return '<td>' + (r[k] || '') + '</td>'; }).join('') + '</tr>';
                }).join('');
                out.push(h + b + '</tbody></table>');
                continue;
            }
            out.push(lines[i]);
            i++;
        }
        t = out.join('\n');

        t = t.replace(/^#{4,6} (.*)$/gm, '<h5>$1</h5>');
        t = t.replace(/^### (.*)$/gm, '<h5>$1</h5>');
        t = t.replace(/^#{1,2} (.*)$/gm, '<h4>$1</h4>');
        t = t.replace(/^&gt; (.*)$/gm, '<blockquote>$1</blockquote>');
        t = t.replace(/^\s*[-*•] (.*)$/gm, '<li>$1</li>');
        t = t.replace(/^\s*\d+\. (.*)$/gm, '<li>$1</li>');
        t = t.replace(/((?:<li>.*<\/li>\s?)+)/g, '<ul>$1</ul>');

        t = t.replace(/`([^`]+)`/g, '<code>$1</code>');
        t = t.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
        t = t.replace(/\*([^*]+)\*/g, '<em>$1</em>');
        t = t.replace(/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/g, '<a href="$2" target="_blank" rel="noopener">$1</a>');

        var finalLines = t.split('\n');
        var outHtml = [];
        var para = [];
        function flush() {
            if (para.length) {
                outHtml.push('<p>' + para.join('<br>') + '</p>');
                para = [];
            }
        }
        for (i = 0; i < finalLines.length; i++) {
            var l = finalLines[i];
            if (l.trim() === '') { flush(); continue; }
            if (/^(<h4|<h5|<blockquote|<table|<ul|<pre)/.test(l) || l.indexOf('\u0001BLK') === 0) {
                flush();
                outHtml.push(l);
                continue;
            }
            para.push(l);
        }
        flush();

        var res = outHtml.join('\n');
        res = res.replace(/\u0001BLK(\d+)\u0001/g, function (m, n) { return blocks[+n]; });
        return '<div class="cb-md">' + res + '</div>';
    }

    /* ----------------------- render de mensajes ----------------------- */
    function renderBubble(remitente, texto, extra) {
        extra = extra || {};
        var meta = '<div class="m-meta"><span>' + hora() + '</span></div>';

        if (remitente === 'usuario') {
            var avU = AVATAR ? '<img src="' + esc(AVATAR) + '" alt="">' : '<i class="fas fa-user"></i>';
            return '<div class="msg user"><div class="m-avatar">' + avU + '</div>' +
                '<div class="col"><div class="m-bubble"><p>' + esc(texto) + '</p></div>' + meta + '</div></div>';
        }

        var contenido = extra.esError ? ('<p>' + esc(texto) + '</p>') : md(texto);
        var accion = '';
        if (!extra.esError) {
            accion = '<div class="m-actions">' +
                '<button class="act-copy" type="button" title="Copiar"><i class="far fa-copy"></i> Copiar</button>' +
                '<button class="act-thumb" type="button" data-v="1" title="Me gusta"><i class="far fa-thumbs-up"></i></button>' +
                '<button class="act-thumb" type="button" data-v="-1" title="No me gusta"><i class="far fa-thumbs-down"></i></button>' +
                '</div>';
        }
        if (extra.reporteUrl) {
            accion += '<a class="cb-reporte" href="' + esc(extra.reporteUrl) + '" target="_blank" rel="noopener">' +
                '<i class="fas fa-file-pdf"></i> Descargar reporte PDF</a>';
        }
        return '<div class="msg bot"><div class="m-avatar"><i class="fas fa-robot"></i></div>' +
            '<div class="col"><div class="m-bubble' + (extra.esError ? ' error' : '') + '">' + contenido + '</div>' +
            (accion ? accion : '') + meta + '</div></div>';
    }

    function addUserMessage(t) {
        messagesEl.insertAdjacentHTML('beforeend', renderBubble('usuario', t));
        scrollBottom();
    }
    function addBotMessage(t, extra) {
        messagesEl.insertAdjacentHTML('beforeend', renderBubble('ia', t, extra || {}));
        scrollBottom();
    }

    // delegacion: copiar / me gusta
    messagesEl.addEventListener('click', function (ev) {
        var copiar = ev.target.closest('.act-copy');
        if (copiar) {
            var burbuja = copiar.closest('.m-bubble');
            var txt = burbuja ? burbuja.innerText : '';
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(txt)
                    .then(function () {
                        copiar.innerHTML = '<i class="fas fa-check"></i> Copiado';
                        setTimeout(function () { copiar.innerHTML = '<i class="far fa-copy"></i> Copiar'; }, 1600);
                    })
                    .catch(function () {});
            }
            ev.preventDefault();
            return;
        }
        var th = ev.target.closest('.act-thumb');
        if (th) {
            var val = th.getAttribute('data-v');
            var hermanos = th.parentNode.querySelectorAll('.act-thumb');
            for (var j = 0; j < hermanos.length; j++) {
                hermanos[j].classList.remove('liked', 'disliked');
            }
            th.classList.add(val === '1' ? 'liked' : 'disliked');
            ev.preventDefault();
        }
    });

    /* ----------------------- historial ----------------------- */
    function loadHistorial() {
        return fetch('api/chatbot_historial.php', { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .catch(function () { return { status: false, data: { mensajes: [] } }; });
    }

    function bienvenida() {
        addBotMessage('¡Hola <b>' + esc(NOMBRE) + '</b>! Soy <b>Natys</b> 🤖, tu asistente inteligente de <b>La Larense C.A.</b>\n\nPuedo ayudarte con:\n• ' + (ES_CLIENTE
            ? 'Tus <b>pedidos</b>, <b>entregas</b> y <b>saldo</b>\n• Las <b>promociones</b> activas'
            : '<b>Productos</b> y stock en tiempo real\n• <b>Pedidos, ventas y pagos</b>\n• <b>Clientes</b> por categoría\n• <b>Estadísticas</b> y tendencias\n• <b>Reportes PDF</b>') + '\n\n¿Qué te gustaría consultar hoy? 😊');
    }

    function pintarSugerencias() {
        var html = '';
        for (var i = 0; i < CHIPS.length; i++) {
            var chip = CHIPS[i];
            var q = chip[0];
            var label = chip[1];
            html += '<button class="suggestion-chip" type="button" data-q="' + esc(q) + '">' + esc(label) + '</button>';
        }
        suggestionsEl.innerHTML = html;
    }
    suggestionsEl.addEventListener('click', function (ev) {
        var chip = ev.target.closest('.suggestion-chip');
        if (chip && chip.getAttribute('data-q')) {
            inputEl.value = chip.getAttribute('data-q');
            enviar();
        }
    });

    /* ----------------------- envio ----------------------- */
    function setTyping(estado, texto) {
        if (texto) typingText.textContent = texto;
        typingEl.style.display = estado ? 'flex' : 'none';
        btnSend.disabled = estado;
        isTyping = estado;
    }

    function enviar() {
        var mensaje = inputEl.value.trim();
        if (!mensaje || isTyping) return;

        addUserMessage(mensaje);
        inputEl.value = '';
        autoheight();
        setTyping(true);

        var controller = (typeof AbortController !== 'undefined') ? new AbortController() : null;
        var tm = controller ? setTimeout(function () { controller.abort(); }, 130000) : null;

        fetch('api/chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: mensaje, session_id: getSessionId() }),
            signal: controller ? controller.signal : undefined
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (tm) clearTimeout(tm);
                setTyping(false);
                if (data && data.success) {
                    setTyping(true, 'Natys esta preparando el reporte...');
                    addBotMessage(data.response, { reporteUrl: data.reporte_url || null });
                    setTyping(false);
                    if (data.contexto) {
                        document.getElementById('chatbotContexto').textContent = data.contexto;
                    }
                } else {
                    addBotMessage((data && data.error) || 'Hubo un error al procesar tu consulta. Intenta de nuevo, por favor.', { esError: true });
                }
            })
            .catch(function () {
                if (tm) clearTimeout(tm);
                setTyping(false);
                addBotMessage('No pude conectarme con el servidor. Verifica tu conexión e inténtalo de nuevo.', { esError: true });
            });
    }

    function autoheight() {
        inputEl.style.height = 'auto';
        inputEl.style.height = Math.min(inputEl.scrollHeight, 96) + 'px';
    }

    /* ----------------------- tema ----------------------- */
    function aplicarTema(dark) {
        widget.classList.toggle('dark', dark);
        document.getElementById('themeIcon').className = dark ? 'fas fa-sun' : 'fas fa-moon';
        try { localStorage.setItem('chatbot_theme', dark ? 'dark' : 'light'); } catch (e) {}
    }
    function temaActual() {
        var guardado = null;
        try { guardado = localStorage.getItem('chatbot_theme'); } catch (e) {}
        if (guardado) return guardado === 'dark';
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    document.getElementById('btnTheme').addEventListener('click', function () {
        aplicarTema(!widget.classList.contains('dark'));
    });

    /* ----------------------- abrir / cerrar ----------------------- */
    function abrir() {
        windowEl.classList.add('active');
        windowEl.setAttribute('aria-hidden', 'false');
        if (!openedOnce) {
            openedOnce = true;
            setTyping(true, 'Cargando conversacion...');
            loadHistorial().then(function (res) {
                setTyping(false);
                messagesEl.innerHTML = '';
                var msjs = (res && res.data && res.data.mensajes) || [];
                if (msjs.length) {
                    for (var k = 0; k < msjs.length; k++) {
                        if (msjs[k].remitente === 'usuario') { addUserMessage(msjs[k].texto); }
                        else { addBotMessage(msjs[k].texto); }
                    }
                } else {
                    bienvenida();
                }
                inputEl.focus();
            });
        } else {
            inputEl.focus();
        }
    }
    function cerrar() {
        windowEl.classList.remove('active');
        windowEl.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('chatbotToggle').addEventListener('click', function () {
        if (windowEl.classList.contains('active')) { cerrar(); } else { abrir(); }
    });
    document.getElementById('btnClose').addEventListener('click', cerrar);
    document.getElementById('btnMinimize').addEventListener('click', cerrar);

    btnSend.addEventListener('click', enviar);
    inputEl.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' && !ev.shiftKey) {
            ev.preventDefault();
            enviar();
        }
    });
    inputEl.addEventListener('input', autoheight);

    document.getElementById('btnEmoji').addEventListener('click', function () {
        emojiPicker.style.display = emojiPicker.style.display === 'none' ? 'block' : 'none';
    });
    emojiPicker.addEventListener('click', function (ev) {
        var sp = ev.target.closest('[data-e]');
        if (sp) {
            inputEl.value += sp.getAttribute('data-e');
            inputEl.focus();
            emojiPicker.style.display = 'none';
        }
    });
    document.addEventListener('click', function (ev) {
        if (emojiPicker.style.display === 'block' &&
            !emojiPicker.contains(ev.target) &&
            !document.getElementById('btnEmoji').contains(ev.target)) {
            emojiPicker.style.display = 'none';
        }
    });

    // inicio
    aplicarTema(temaActual());
    pintarSugerencias();
})();
</script>