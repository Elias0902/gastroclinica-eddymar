# Tipografía clínica — Gastroclínica Eddymar

La interfaz usa **Inter** para lectura, formularios, tablas, navegación e informes. **Outfit** aparece solo en H1, H2 y cifras grandes. La composición de tarjetas toma como referencia el ritmo visual del [dashboard gratuito Sneat](https://github.com/themeselection/sneat-bootstrap-html-admin-template-free), adaptado a la paleta y los módulos clínicos de Eddymar.

## Escala

| Elemento | Fuente | Tamaño | Peso | Interlineado | Uso |
| --- | --- | ---: | ---: | ---: | --- |
| H1 | Outfit | 32 px | 700 | 1.20 | Título de página |
| H2 | Outfit | 26 px | 700 | 1.25 | Secciones principales |
| H3 | Inter | 22 px | 600 | 1.30 | Bloques clínicos |
| H4 | Inter | 20 px | 600 | 1.35 | Tarjetas y subsecciones |
| H5 | Inter | 18 px | 600 | 1.40 | Grupos de campos |
| H6 | Inter | 16 px | 600 | 1.40 | Encabezados compactos |
| Cuerpo | Inter | 16 px | 400 | 1.55 | Lectura, tablas e informes |
| Etiqueta | Inter | 16 px | 500 | 1.45 | Campos de pacientes y estudios |
| Metadato / caption | Inter | 14 px | 500 | 1.40 | Fecha, estado, nota secundaria |
| Número de métrica | Outfit | 40 px | 700 | 1.00 | KPIs principales |

En móvil, H1 baja a 28 px y H2 a 22 px. El cuerpo permanece en 16 px. Un título de tarjeta puede usar H2 semántico con presentación compacta de 20 px.

## Importación y variables

La vista `app/views/clinicaModulo.php` ya carga:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/stylesModules/clinica-typography.css">
```

```css
:root {
  --font-primary: 'Inter', system-ui, sans-serif;
  --font-accent: 'Outfit', 'Inter', system-ui, sans-serif;
  --text-sm: .875rem;  /* 14 px */
  --text-base: 1rem;   /* 16 px */
  --text-lg: 1.125rem; /* 18 px */
  --text-xl: 1.25rem;  /* 20 px */
  --text-2xl: 1.5rem;  /* 24 px */
  --text-3xl: 2rem;    /* 32 px */
  --line-body: 1.55;
  --line-heading: 1.25;
}
```

## Ejemplo visual

La muestra navegable está en `index.php?url=ejemplo_tipografia_clinica`. Contiene una tarjeta de dashboard y un formulario de paciente con cédula, G/C/A, alergias y antecedentes. Es una vista sin guardado.

```html
<article class="clinical-card">
  <span class="meta">Actividad clínica · hoy</span>
  <h2>Pacientes atendidos</h2>
  <strong class="metric">—</strong>
  <p>El valor aparecerá al conectar las consultas.</p>
</article>

<form class="clinical-card">
  <h2>Registro de paciente</h2>
  <label>Cédula <input type="text" placeholder="V-00000000"></label>
  <label>G / C / A <input type="text" placeholder="2 / 1 / 1"></label>
  <label>Alergias <textarea rows="2"></textarea></label>
  <label>Antecedentes <textarea rows="2"></textarea></label>
</form>
```

```css
.clinical-card { padding: 24px; border: 1px solid #efe3e9; border-radius: 16px; background: #fff; }
.clinical-card h2 { font: 700 20px/1.25 var(--font-accent); color: #46243a; }
.clinical-card .meta { font: 500 14px/1.4 var(--font-primary); color: #765e6d; }
.clinical-card .metric { font: 700 40px/1 var(--font-accent); color: #a3185b; }
.clinical-card label { display: grid; gap: 6px; font: 500 16px/1.45 var(--font-primary); }
.clinical-card input,.clinical-card textarea { font: 400 16px/1.5 var(--font-primary); padding: 10px; }
```

## Accesibilidad

- Texto normal: contraste mínimo **4.5:1**; texto grande (al menos 24 px normal o 18.5 px en negrita): **3:1**, según [WCAG 2.2, criterio 1.4.3](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html).
- Los metadatos visibles no bajan de **14 px**. Cuerpo, campos y lectura clínica usan **16 px** o más.
- Los estados muestran texto además del color. «—» significa dato pendiente y nunca se interpreta como cero.
- Mantener foco visible para teclado, etiquetas asociadas a los campos y orden lógico de títulos. Verificar contraste en modos claro y oscuro y con zoom al 200 %.
- En informes de eco, colposcopia e informe médico, mantener Inter 16 px, espacio entre secciones y títulos descriptivos como «Vejiga», «Útero», «Ovarios» y «Fondo de saco».
