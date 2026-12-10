# Exposiciones de 2º DAW · Miguel

Tres *master class* del curso 2026/27, una por módulo. Cada una tiene su presentación (PowerPoint y PDF) y una demo técnica que se ejecuta en directo.

[![Tests de la demo de Laravel](https://github.com/miguelmartt/exposiciones-daw/actions/workflows/tests-laravel.yml/badge.svg)](https://github.com/miguelmartt/exposiciones-daw/actions/workflows/tests-laravel.yml)

| # | Módulo | Tema | Presentación | Demo |
|---|---|---|---|---|
| 1 | Despliegue de Aplicaciones Web · RA1 | **Tema 3** · Empaquetado inmutable y contenerización segura con Docker, Podman o Ansible | [PDF](01-Despliegue-Docker/presentacion/Tema3_Docker_Contenedores_Miguel.pdf) · [PPTX](01-Despliegue-Docker/presentacion/Tema3_Docker_Contenedores_Miguel.pptx) | [Imagen «estilo IA» frente a multi-stage](01-Despliegue-Docker) |
| 2 | Diseño de Interfaces Web · RA2 | **Tema 2** · Arquitectura CSS avanzada: cascada moderna (`@layer`), especificidad y Sass | [PDF](02-Interfaces-CSS/presentacion/Tema2_CSS_Avanzado_Miguel.pdf) · [PPTX](02-Interfaces-CSS/presentacion/Tema2_CSS_Avanzado_Miguel.pptx) | [Cuatro laboratorios de CSS](02-Interfaces-CSS) |
| 3 | Desarrollo Web en Entorno Servidor · RA8 | **Tema 7** · Frameworks empresariales, ORM y automatización de pruebas | [PDF](03-Servidor-Frameworks/presentacion/Tema7_Frameworks_ORM_Tests_Miguel.pdf) · [PPTX](03-Servidor-Frameworks/presentacion/Tema7_Frameworks_ORM_Tests_Miguel.pptx) | [App de Laravel «Biblioteca»](03-Servidor-Frameworks) |

## Formato de cada exposición

| Parte | Tiempo |
|---|---|
| Diapositivas | ~25 min |
| Demo técnica en directo | ~20 min |
| Preguntas y debate | 15 min |

Las diapositivas siguen el desglose del temario, explican cada concepto con un ejemplo cotidiano y terminan con la relevancia del tema en la era de la IA, datos actuales con sus fuentes y tres preguntas para el debate.

## Estructura

```text
exposiciones-daw/
├── 01-Despliegue-Docker/
│   ├── presentacion/          PowerPoint y PDF
│   └── demo/                  App Node, dos Dockerfiles y scripts de la demo
├── 02-Interfaces-CSS/
│   ├── presentacion/
│   └── demo/                  Cuatro páginas HTML, Sass y Stylelint
├── 03-Servidor-Frameworks/
│   ├── presentacion/
│   └── demo/biblioteca/       App de Laravel 13 con 14 tests
└── .github/workflows/         Tests de Laravel en cada push (GitHub Actions)
```

## Ejecutar las demos

Cada carpeta `demo` tiene dos scripts de PowerShell:

- `preparar.ps1`: instala lo necesario (se ejecuta una vez, con internet).
- `demo.ps1`: ejecuta la demo paso a paso; cada paso enseña el comando y espera a que se pulse Enter.

```powershell
powershell -ExecutionPolicy Bypass -File .\preparar.ps1
powershell -ExecutionPolicy Bypass -File .\demo.ps1
```

| Demo | Necesita |
|---|---|
| Docker | Docker Desktop |
| CSS | Node.js (para Sass y Stylelint); las páginas se abren con doble clic |
| Laravel | PHP 8.3 o superior y Composer (por ejemplo, Laravel Herd) |
