@extends('landing.layouts.landing')
@section('title', 'Lista de cortos')
@section('header')
<h1>Lista de cortos</h1>
@endsection
@section('content')
@if (isset($cortos))
    <ul class="lista-cortos">
        @forelse ($cortos as $corto)
            <li>
                <article class="corto-articulo">
                    <h2>{{ $corto["titulo"] }}</h2>
                    <p>{{ $corto["director"] }}</p>
                    <p>{{ $corto["sinapsis"] }}</p>
                    <button class="boton-detalles">Detalles</button>
                </article>
            </li>
        @empty
            <li>No hay elementos que mostrar</li>
        @endforelse
    </ul>
@else
    <p>No hay cortos que mostrar</p>
@endif
@endsection