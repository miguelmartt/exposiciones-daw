# Tema 2 · Arquitectura CSS avanzada

**Diseño de Interfaces Web · RA2.** Cascada moderna (`@layer`), especificidad y Sass.

| Qué | Dónde |
|---|---|
| Presentación (21 diapositivas, ~25 min, con notas del orador) | [`presentacion/`](presentacion) |
| Demo: 4 laboratorios que se abren con doble clic (~20 min) | [`demo/index.html`](demo/index.html) |
| Guion paso a paso de la demo | [`GUION_DEMO.md`](GUION_DEMO.md) |

## Los laboratorios

1. **Especificidad:** tres reglas se pelean por el mismo botón. Se activan y desactivan en directo.
2. **@layer:** una librería y un fragmento de la IA pisan tu CSS. Con capas gana el tuyo, sin `!important`.
3. **Sass:** variables, mixins y módulos con `@use` y `@forward`, compilados con Dart Sass.
4. **CSS de la IA:** dos tarjetas iguales; Stylelint encuentra 13 problemas en una y 0 en la otra.

Antes de clase: `powershell -ExecutionPolicy Bypass -File .\demo\preparar.ps1` (instala Sass y Stylelint).
