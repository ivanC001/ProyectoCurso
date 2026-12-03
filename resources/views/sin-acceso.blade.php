@extends('layouts.app')

@section('titulo', 'Sin acceso')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">Tu cuenta aún no tiene acceso al curso</h1>
      <p class="sub">Entraste como <strong>{{ auth()->user()->email }}</strong>. El equipo de Blockers activa el acceso cuando confirma tu inscripción. Si ya te inscribiste, escríbeles para que lo activen y vuelve a cargar esta página.</p>
    </div>
    <a class="btn primary" href="{{ route('curso') }}">Volver a intentar</a>
    <p class="pie"><a href="{{ route('venta') }}">Ver la página del curso</a></p>
  </div>
</main>
@endsection
