{{-- La base de las páginas de error: 403, 404 y 419 la usan con su propio texto. --}}
@extends('layouts.app')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">@yield('mensaje')</h1>
      <p class="sub">@yield('detalle')</p>
    </div>
    @auth
      <a class="btn primary" href="{{ route('curso') }}">Ir al curso</a>
    @else
      <a class="btn primary" href="{{ route('login') }}">Entrar al curso</a>
    @endauth
  </div>
</main>
@endsection
