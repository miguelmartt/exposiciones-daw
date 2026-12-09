@extends('layout')

@section('titulo', $conEager ? 'Con eager loading' : 'Sin eager loading')

@section('contenido')
    <div class="rejilla">
        <section class="panel" aria-labelledby="t-consultas">
            <h2 id="t-consultas">Consultas a la base de datos</h2>
            <p class="marcador {{ $consultas > 10 ? 'mal' : 'bien' }}">{{ $consultas }}</p>
            <p>para enseñar {{ $total }} libros con su autor · {{ $milisegundos }} ms</p>
        </section>
        <section class="panel" aria-labelledby="t-codigo">
            <h2 id="t-codigo">El código</h2>
            @if ($conEager)
<pre>$libros = Libro::with('autor')->get();
// 1 consulta para los libros
// 1 consulta para TODOS los autores</pre>
            @else
<pre>$libros = Libro::get();     // 1 consulta
foreach ($libros as $libro) {
    $libro->autor->nombre;  // +1 por libro
}</pre>
            @endif
        </section>
    </div>
    <p class="intro">
        @if ($conEager)
            <strong class="bien">Lista de la compra:</strong> Laravel trae todos los autores de una vez con <code>WHERE id IN (…)</code>.
        @else
            <strong class="mal">Problema N+1:</strong> como ir al súper una vez por cada producto. 1 consulta para los libros y {{ $consultas - 1 }} más, una por cada autor.
        @endif
    </p>
    <section class="panel" aria-labelledby="t-libros">
        <h2 id="t-libros">Los 10 primeros libros</h2>
        <table>
            <thead><tr><th scope="col">Título</th><th scope="col">Autor</th><th scope="col">Año</th></tr></thead>
            <tbody>
                @foreach ($filas as $fila)
                    <tr><td>{{ $fila['titulo'] }}</td><td>{{ $fila['autor'] }}</td><td>{{ $fila['anio'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
