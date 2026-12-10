# Tema 3 · Empaquetado inmutable y contenerización segura

**Despliegue de Aplicaciones Web · RA1.** Docker, Podman y Ansible: namespaces, cgroups, capas, multi-stage y hardening de imágenes.

| Qué | Dónde |
|---|---|
| Presentación (20 diapositivas, ~25 min, con notas del orador) | [`presentacion/`](presentacion) |
| Demo en directo (~20 min) | [`demo/`](demo) |

## Qué enseña la demo

Una app mínima de Node con TypeScript, construida con dos Dockerfiles: [`Dockerfile.malo`](demo/app/Dockerfile.malo), el típico que da una IA, y [`Dockerfile`](demo/app/Dockerfile), revisado. Resultados medidos:

| Prueba | Dockerfile de la IA | Dockerfile revisado |
|---|---|---|
| Tamaño de la imagen | 1,85 GB | 239 MB |
| `whoami` dentro del contenedor | `root` | `node` |
| `cat .env` | la clave se lee | el archivo no existe |

Además:
- **Namespaces:** dentro del contenedor la app es el PID 1.
- **cgroups:** un contenedor con 64 MB de límite muere con código 137 (`OOMKilled=true`).
- **Caché de capas:** al cambiar solo el código, `npm ci` sale `CACHED`.

Necesita Docker Desktop. En la carpeta `demo`: `preparar.ps1` descarga y construye las imágenes; `demo.ps1` ejecuta los 10 pasos; `limpiar.ps1` lo borra todo al terminar.
