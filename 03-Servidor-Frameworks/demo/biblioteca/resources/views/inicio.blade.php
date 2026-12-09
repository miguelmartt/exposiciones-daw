@extends('layout')

@section('titulo', 'Demo del Tema 7')

@section('contenido')
    <p class="intro">Una app de Laravel con 50 autores y 150 libros en SQLite. Cada tarjeta enseña una pieza del tema.</p>
    <div class="rejilla">
        <a class="tarjeta" href="/sin-eager"><strong>ORM · Sin eager loading</strong>El problema N+1: <code>Libro::get()</code> y luego <code>$libro-&gt;autor</code> en un bucle.</a>
        <a class="tarjeta" href="/con-eager"><strong>ORM · Con eager loading</strong>La solución: <code>Libro::with('autor')-&gt;get()</code>.</a>
        <a class="tarjeta" href="/iva/100"><strong>Service Container</strong>La calculadora de IVA se inyecta sola en el controlador.</a>
        <a class="tarjeta" href="/discoteca?edad=16"><strong>Middleware · Menor</strong>El portero no deja pasar: error 403.</a>
        <a class="tarjeta" href="/discoteca?edad=20"><strong>Middleware · Mayor de edad</strong>El portero deja pasar.</a>
    </div>
    <p class="intro">Y los tests, en la terminal: <code>php artisan test</code></p>
@endsection
