@extends('layouts.admin')

@section('titulo', 'Panel · Personas')

@section('contenido')
<main class="pagina">
  <div class="cabecera">
    <div>
      <h1 class="h">Personas</h1>
      <p class="sub">{{ $conAcceso }} de {{ $total }} {{ $total === 1 ? 'cuenta puede' : 'cuentas pueden' }} ver el curso.</p>
    </div>
    <a class="btn primary" href="{{ route('admin.usuarios.create') }}">+ Añadir persona</a>
  </div>

  @include('admin.partials.avisos')

  <form class="buscar" method="GET" action="{{ route('admin.usuarios.index') }}" role="search">
    <label class="oculto" for="buscar">Buscar por nombre o correo</label>
    <input id="buscar" name="buscar" type="search" value="{{ $buscar }}" placeholder="Buscar por nombre o correo">
    <button class="btn" type="submit">Buscar</button>
    @if ($buscar !== '')
      <a class="btn" href="{{ route('admin.usuarios.index') }}">Ver todas</a>
    @endif
  </form>

  @if ($usuarios->isEmpty())
    <div class="vacio">
      @if ($buscar !== '')
        No hay nadie con «{{ $buscar }}» en el nombre o el correo.
      @else
        Aún no hay cuentas. Añade a la primera persona con el botón de arriba.
      @endif
    </div>
  @else
    <table class="tabla">
      <thead>
        <tr>
          <th scope="col">Persona</th>
          <th scope="col">Ve el curso</th>
          <th scope="col">Avance</th>
          <th scope="col">Alta</th>
          <th scope="col"><span class="oculto">Acciones</span></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($usuarios as $usuario)
          <tr>
            <td data-col="Persona">
              <div class="persona">
                <a class="nombre" href="{{ route('admin.usuarios.show', $usuario) }}" title="Ver su avance y su cuenta"><strong>{{ $usuario->name }}</strong></a>
                @if ($usuario->es_admin)<span class="etiqueta">Admin</span>@endif
                @if ($usuario->is(auth()->user()))<span class="etiqueta tu">Tú</span>@endif
                @if ($usuario->usaGoogle())<span class="etiqueta tu" title="Entra con su cuenta de Google">Google</span>@endif
              </div>
              <div class="correo">{{ $usuario->email }}</div>
            </td>
            <td data-col="Ve el curso">
              @if ($usuario->es_admin)
                <span class="estado si">Sí, es administrador</span>
              @else
                <form method="POST" action="{{ route('admin.usuarios.acceso', $usuario) }}">
                  @csrf
                  @method('PATCH')
                  <button class="switch" type="submit" role="switch" aria-checked="{{ $usuario->tiene_acceso ? 'true' : 'false' }}"
                    aria-label="Acceso al curso de {{ $usuario->name }}"
                    title="{{ $usuario->tiene_acceso ? 'Clic para quitarle el acceso' : 'Clic para darle acceso' }}">
                    <span class="pista" aria-hidden="true"><span></span></span>
                    <span class="estado {{ $usuario->tiene_acceso ? 'si' : 'no' }}">{{ $usuario->tiene_acceso ? 'Con acceso' : 'Sin acceso' }}</span>
                  </button>
                </form>
              @endif
            </td>
            <td data-col="Avance">
              @php $pct = $totalVideos > 0 ? (int) round($usuario->vistos / $totalVideos * 100) : 0; @endphp
              <div class="avance">
                <span>{{ $usuario->vistos }} de {{ $totalVideos }} videos</span>
                <span class="barra" role="progressbar" aria-label="Avance de {{ $usuario->name }}" aria-valuemin="0" aria-valuemax="{{ $totalVideos }}" aria-valuenow="{{ $usuario->vistos }}"><span style="width:{{ $pct }}%"></span></span>
              </div>
            </td>
            <td data-col="Alta" class="fecha">{{ $usuario->created_at?->format('d/m/Y') }}</td>
            <td class="acciones-fila">
              <a class="btn chico" href="{{ route('admin.usuarios.edit', $usuario) }}">Editar</a>
              @unless ($usuario->is(auth()->user()))
                <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}"
                  data-confirmar="¿Eliminar la cuenta de {{ $usuario->name }} ({{ $usuario->email }})? No se puede deshacer.">
                  @csrf
                  @method('DELETE')
                  <button class="btn chico peligro" type="submit">Eliminar</button>
                </form>
              @endunless
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    @if ($usuarios->hasPages())
      <nav class="paginas" aria-label="Páginas">
        @if ($usuarios->onFirstPage())
          <span class="btn chico" aria-disabled="true">← Anterior</span>
        @else
          <a class="btn chico" href="{{ $usuarios->previousPageUrl() }}" rel="prev">← Anterior</a>
        @endif
        <span>Página {{ $usuarios->currentPage() }} de {{ $usuarios->lastPage() }}</span>
        @if ($usuarios->hasMorePages())
          <a class="btn chico" href="{{ $usuarios->nextPageUrl() }}" rel="next">Siguiente →</a>
        @else
          <span class="btn chico" aria-disabled="true">Siguiente →</span>
        @endif
      </nav>
    @endif
  @endif
</main>
@endsection

@push('scripts')
<script>
document.querySelectorAll("form[data-confirmar]").forEach(function (f) {
  f.addEventListener("submit", function (e) {
    if (!window.confirm(f.getAttribute("data-confirmar"))) e.preventDefault();
  });
});
</script>
@endpush
