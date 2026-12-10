# Biblioteca · demo del Tema 7

App de Laravel 13 con SQLite: 50 autores y 150 libros de prueba para enseñar el ORM, el problema N+1, los middlewares, el Service Container y los tests.

## Arrancarla

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

La web queda en <http://127.0.0.1:8000>.

| Ruta | Qué enseña |
|---|---|
| `/sin-eager` | El problema N+1: 151 consultas para 150 libros |
| `/con-eager` | Eager loading con `with('autor')`: 2 consultas |
| `/discoteca?edad=16` | El middleware `Portero` corta la petición (403) |
| `/discoteca?edad=20` | El portero deja pasar |
| `/iva/100` | El Service Container inyecta `CalculadoraIva` → `{"base":100,"total":121}` |

## El código importante

| Archivo | Qué hay |
|---|---|
| `app/Http/Controllers/LibroController.php` | Las dos versiones de la lista de libros |
| `app/Http/Middleware/Portero.php` | El middleware de la edad |
| `app/Services/CalculadoraIva.php` | El servicio que se inyecta |
| `app/Models/Autor.php`, `app/Models/Libro.php` | Modelos Eloquent y sus relaciones |
| `database/migrations/2026_12_09_*` | Migraciones de `autores` y `libros` |
| `tests/` | 14 tests: unitarios (`Unit`) y de integración (`Feature`) |

## Tests

```powershell
php artisan test
```

`tests/Feature/LibrosTest.php` comprueba que `/con-eager` hace exactamente 2 consultas: si alguien quita el `with('autor')`, el test falla con el mensaje *«Ha vuelto el problema N+1»*.

Con `PREVENIR_N1=true` en el `.env`, `Model::preventLazyLoading()` convierte cualquier N+1 en una excepción.
