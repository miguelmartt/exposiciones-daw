<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Biblioteca</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, "Segoe UI", sans-serif; background: #f4f4f5; color: #18181b; }
        header { display: flex; flex-wrap: wrap; gap: 1rem; align-items: center; justify-content: space-between; padding: 1rem 2rem; background: #18181b; color: #fff; }
        header h1 { margin: 0; font-size: 1.4rem; }
        header h1 span { color: #f53003; }
        nav a { margin-left: 1.2rem; color: #d4d4d8; font-weight: 600; text-decoration: none; }
        nav a:hover, nav a:focus-visible { color: #fff; text-decoration: underline; }
        main { max-width: 1100px; margin: 0 auto; padding: 1.5rem 2rem 3rem; }
        .intro { max-width: 75ch; font-size: 1.1rem; line-height: 1.5; }
        .panel { padding: 1.25rem 1.5rem; border-radius: 16px; background: #fff; box-shadow: 0 2px 10px rgb(0 0 0 / 0.06); }
        .rejilla { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; }
        .marcador { font-size: 4rem; font-weight: 800; line-height: 1; }
        .mal { color: #b91c1c; }
        .bien { color: #15803d; }
        code, pre { font-family: Consolas, "Courier New", monospace; }
        pre { margin: 0; padding: 1rem 1.25rem; overflow-x: auto; border-radius: 12px; background: #27272a; color: #fff; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.5rem 0.75rem; border-bottom: 1px solid #e4e4e7; text-align: left; }
        th { color: #52525b; font-size: 0.9rem; }
        .tarjeta { display: block; height: 100%; padding: 1.25rem 1.5rem; border-radius: 16px; background: #fff; box-shadow: 0 2px 10px rgb(0 0 0 / 0.06); color: inherit; text-decoration: none; }
        .tarjeta:hover, .tarjeta:focus-visible { outline: 3px solid #f53003; }
        .tarjeta strong { display: block; margin-bottom: 0.4rem; color: #f53003; font-size: 1.15rem; }
        .tarjeta code { color: #4f5b93; }
    </style>
</head>
<body>
    <header>
        <h1>Biblioteca · <span>@yield('titulo')</span></h1>
        <nav aria-label="Demo">
            <a href="/">Inicio</a>
            <a href="/sin-eager">Sin eager</a>
            <a href="/con-eager">Con eager</a>
            <a href="/iva/100">IVA</a>
            <a href="/discoteca?edad=20">Discoteca</a>
        </nav>
    </header>
    <main>
        @yield('contenido')
    </main>
</body>
</html>
