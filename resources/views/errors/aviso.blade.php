{{-- La base de las páginas de error: 403, 404, 419 y 429 la usan con su propio texto. --}}
@extends('layouts.app')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">@yield('mensaje')</h1>
      <p class="sub">@yield('detalle')</p>
    </div>
    @hasSection('acciones')
      @yield('acciones')
    @else
      @auth
        <a class="btn primary" href="{{ route('curso') }}">Ir al curso</a>
      @else
        <a class="btn primary" href="{{ route('login') }}">Entrar al curso</a>
      @endauth
    @endif
  </div>
</main>
@endsection
