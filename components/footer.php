<footer class="natys-footer">
    <style>
        /* ===== MODO CLARO: blanco amarillento (crema) con texto oscuro ===== */
        .natys-footer{background:#fdf8ec;color:#4a4636;margin-top:40px;border-top:1px solid #ece3cf;position:relative !important;width:100%;clear:both;}
        .natys-footer .nf-wrap{max-width:1100px;margin:0 auto;padding:46px 24px 0;}
        .natys-footer .nf-cols{display:grid;grid-template-columns:1.6fr 1fr 1.2fr;gap:36px;align-items:start;}
        @media(max-width:820px){.natys-footer .nf-cols{grid-template-columns:1fr;text-align:center;}}
        .natys-footer .nf-logo{height:52px;width:auto;margin-bottom:12px;}
        .natys-footer .nf-name{font-weight:800;font-size:1.15rem;display:block;margin-bottom:6px;color:#1a1b2b;}
        .natys-footer .nf-tagline{color:#6f6a58;line-height:1.7;font-size:.92rem;max-width:330px;margin:0;}
        @media(max-width:820px){.natys-footer .nf-tagline{max-width:none;margin:0 auto;}}
        .natys-footer h5{color:#1a1b2b;font-size:1rem;font-weight:700;margin-bottom:14px;}
        .natys-footer ul{list-style:none;padding:0;margin:0;}
        .natys-footer ul li{margin-bottom:10px;}
        .natys-footer ul li a{color:#6f6a58;text-decoration:none;font-size:.9rem;transition:color .2s;display:inline-flex;align-items:center;gap:8px;}
        .natys-footer ul li a:hover{color:#cc1d1d;}
        .natys-footer ul li a i{color:#cc1d1d;width:16px;text-align:center;}
        /* Contacto VERTICAL: cada dato en su propia línea */
        .natys-footer .nf-contact{list-style:none;padding:0;margin:0;}
        .natys-footer .nf-contact li{display:flex;align-items:flex-start;gap:10px;margin-bottom:12px;font-size:.9rem;color:#6f6a58;line-height:1.5;}
        @media(max-width:820px){.natys-footer .nf-contact li{justify-content:center;}}
        .natys-footer .nf-contact li i{color:#cc1d1d;width:18px;text-align:center;margin-top:3px;}
        .natys-footer .nf-social{display:flex;gap:12px;margin-top:16px;}
        @media(max-width:820px){.natys-footer .nf-social{justify-content:center;}}
        .natys-footer .nf-social a{width:38px;height:38px;border-radius:50%;background:rgba(0,0,0,.06);display:flex;align-items:center;justify-content:center;color:#1a1b2b;text-decoration:none;transition:background .2s,transform .2s,color .2s;}
        .natys-footer .nf-social a:hover{background:#cc1d1d;color:#fff;transform:translateY(-2px);}
        .natys-footer .nf-bottom{text-align:center;padding:18px 24px;margin-top:36px;border-top:1px solid #ece3cf;color:#8a826b;font-size:.82rem;}
        .natys-footer .nf-bottom a{color:#8a826b;text-decoration:none;}
        .natys-footer .nf-bottom a:hover{color:#cc1d1d;text-decoration:underline;}

        /* ===== MODO OSCURO: negro como el header con texto claro ===== */
        body.dark-mode .natys-footer,
        body[data-background-color="dark"] .natys-footer{background:#000000;color:#fff;border-top-color:rgba(255,255,255,.12);}
        body.dark-mode .natys-footer .nf-name,
        body[data-background-color="dark"] .natys-footer .nf-name{color:#fff;}
        body.dark-mode .natys-footer .nf-tagline,
        body[data-background-color="dark"] .natys-footer .nf-tagline{color:rgba(255,255,255,.75);}
        body.dark-mode .natys-footer h5,
        body[data-background-color="dark"] .natys-footer h5{color:#fff;}
        body.dark-mode .natys-footer ul li a,
        body[data-background-color="dark"] .natys-footer ul li a{color:rgba(255,255,255,.72);}
        body.dark-mode .natys-footer ul li a:hover,
        body[data-background-color="dark"] .natys-footer ul li a:hover{color:#ffd700;}
        body.dark-mode .natys-footer ul li a i,
        body[data-background-color="dark"] .natys-footer ul li a i,
        body.dark-mode .natys-footer .nf-contact li i,
        body[data-background-color="dark"] .natys-footer .nf-contact li i{color:#ffd700;}
        body.dark-mode .natys-footer .nf-contact li,
        body[data-background-color="dark"] .natys-footer .nf-contact li{color:rgba(255,255,255,.8);}
        body.dark-mode .natys-footer .nf-social a,
        body[data-background-color="dark"] .natys-footer .nf-social a{background:rgba(255,255,255,.1);color:#fff;}
        body.dark-mode .natys-footer .nf-social a:hover,
        body[data-background-color="dark"] .natys-footer .nf-social a:hover{background:#cc1d1d;color:#fff;}
        body.dark-mode .natys-footer .nf-bottom,
        body[data-background-color="dark"] .natys-footer .nf-bottom{color:rgba(255,255,255,.6);border-top-color:rgba(255,255,255,.12);}
        body.dark-mode .natys-footer .nf-bottom a,
        body[data-background-color="dark"] .natys-footer .nf-bottom a{color:rgba(255,255,255,.6);}
    </style>

    <div class="nf-wrap">
        <div class="nf-cols">

            <!-- Marca -->
            <div class="nf-brand">
                <img src="assets/img/gastroclinica/logo.png" alt="Dra. Eddymar Pérez Martos" class="nf-logo">
                <p class="nf-tagline">Marca 100% venezolana, comprometida con la calidad y el sabor que une a las familias.</p>
            </div>

            <!-- Ayuda y soporte (lleva al módulo de Ayuda) -->
            <div class="nf-ayuda">
                <h5>Ayuda</h5>
                <ul>
                    <li><a href="index.php?url=ayuda"><i class="fa fa-circle-question"></i> Preguntas frecuentes</a></li>
                    <li><a href="index.php?url=ayuda#soporte"><i class="fa fa-headset"></i> Soporte / Escríbenos</a></li>
                    <li><a href="index.php?url=ayuda#q=cr%C3%A9dito"><i class="fa fa-hand-holding-usd"></i> Crédito y cobranzas</a></li>
                    <li><a href="index.php?url=ayuda#derechos"><i class="fa fa-copyright"></i> Derechos reservados</a></li>
                </ul>
            </div>

            <!-- Contacto VERTICAL -->
            <div class="nf-contact-col">
                <h5>Contacto</h5>
                <ul class="nf-contact">
                    <li><i class="fas fa-envelope"></i> <span>galletasnatys@gmail.com</span></li>
                    <li><i class="fas fa-phone"></i> <span>+58.424.521.7016</span></li>
                    <li><i class="fas fa-map-marker-alt"></i> <span>Carrera 3 entre calles 2 y 4, zona industrial 2, Barquisimeto, Lara</span></li>
                    <li><i class="fab fa-instagram"></i> <span>@natysvzla</span></li>
                </ul>
                <div class="nf-social">
                    <a href="https://facebook.com" target="_blank" rel="noopener" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://x.com" target="_blank" rel="noopener" title="X (Twitter)"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" title="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

        </div>
    </div>

    <div class="nf-bottom">
        <p>&copy; 2026 Naty's - Larense de Alimentos, C.A. Todos los derechos reservados. &middot;
           <a href="index.php?url=ayuda#derechos">Ver derechos reservados</a></p>
    </div>
</footer>
