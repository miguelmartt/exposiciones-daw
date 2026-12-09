# Tema 7 · Frameworks empresariales, ORM y automatización de pruebas

**Desarrollo Web en Entorno Servidor · RA8.** Laravel, Service Container y middlewares, ORM con el problema N+1, tests con PHPUnit e integración continua.

| Qué | Dónde |
|---|---|
| Presentación (22 diapositivas, ~25 min, con notas del orador) | [`presentacion/`](presentacion) |
| Demo: app «Biblioteca» con Laravel 13 y SQLite (~20 min) | [`demo/biblioteca/`](demo/biblioteca) |
| Guion paso a paso de la demo | [`GUION_DEMO.md`](GUION_DEMO.md) |
| Tests en GitHub Actions en cada push | [`.github/workflows/tests-laravel.yml`](../.github/workflows/tests-laravel.yml) |

## Qué enseña la demo

- **ORM:** `/sin-eager` hace 151 consultas para 150 libros; `/con-eager`, con `with('autor')`, solo 2.
- **Middleware:** `/discoteca?edad=16` devuelve 403; con `edad=20`, deja pasar.
- **Service Container:** `/iva/100` usa una `CalculadoraIva` inyectada por Laravel.
- **Tests:** 14 tests (unitarios y de integración). Uno vigila el N+1: si alguien quita el `with()`, se pone en rojo.

Necesita PHP 8.3+ y Composer (Laravel Herd). Antes de clase: `powershell -ExecutionPolicy Bypass -File .\demo\preparar.ps1`.
