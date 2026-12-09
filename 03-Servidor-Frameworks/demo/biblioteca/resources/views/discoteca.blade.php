@extends('layout')

@section('titulo', 'Discoteca')

@section('contenido')
    <section class="panel">
        <p class="marcador bien">Bienvenido</p>
        <p class="intro">El middleware <code>Portero</code> ha comprobado tu edad y te ha dejado pasar hasta el controlador.</p>
        <p class="intro">Prueba con <a href="/discoteca?edad=16">/discoteca?edad=16</a>: el portero corta la petición con un error 403 y el controlador ni se entera.</p>
    </section>
@endsection
