@extends('layouts.admin')

@use('App\Support\Curso')

@php
  $porcentaje = $totalVideos > 0 ? (int) round($vistos / $totalVideos * 100) : 0;
  $esUnoMismo = $usuario->is(auth()->user());
  $tieneClave = filled($usuario->password);
  $ultimoVideo = $ultimo ? ($videos[$ultimo->video] ?? null) : null;
@endphp

@section('titulo', 'Panel · '.$usuario->name)

@section('contenido')
<main class="pagina">
  <div class="cabecera">
    <div class="ficha-quien">
      <a class="volver" href="{{ route('admin.usuarios.index') }}">← Personas</a>
      <div class="ficha-nombre">
        @include('partials.avatar', ['usuario' => $usuario, 'tamano' => 48])
        <h1 class="h">{{ $usuario->name }}</h1>
      </div>
      <div class="persona">
        <span class="correo">{{ $usuario->email }}</span>
        @if ($usuario->es_admin)<span class="etiqueta">Admin</span>@endif
        @if ($esUnoMismo)<span class="etiqueta tu">Tú</span>@endif
        @if ($usuario->usaGoogle())<span class="etiqueta tu" title="Entra con su cuenta de Google">Google</span>@endif
      </div>
    </div>
    <a class="btn" href="{{ route('admin.usuarios.edit', $usuario) }}">Editar cuenta</a>
  </div>

  @include('admin.partials.avisos')

  <section class="resumen" aria-label="Resumen">
    <div class="dato">
      <h2 class="dato-titulo">Avance</h2>
      <p class="dato-valor h">{{ $porcentaje }} %</p>
      <div class="barra" role="progressbar" aria-label="Videos terminados" aria-valuemin="0" aria-valuemax="{{ $totalVideos }}" aria-valuenow="{{ $vistos }}">
        <span style="width:{{ $porcentaje }}%"></span>
      </div>
      <p class="dato-nota">{{ $vistos }} de {{ $totalVideos }} videos terminados</p>
    </div>

    <div class="dato">
      <h2 class="dato-titulo">Última visita</h2>
      @if ($usuario->ultima_visita_at)
        <p class="dato-valor h">{{ $usuario->ultima_visita_at->diffForHumans() }}</p>
        <p class="dato-nota">{{ $usuario->ultima_visita_at->format('d/m/Y · g:i a') }}</p>
      @else
        <p class="dato-valor h apagado">Nunca</p>
        <p class="dato-nota">Aún no ha entrado a la plataforma.</p>
      @endif
    </div>

    <div class="dato">
      <h2 class="dato-titulo">Inicios de sesión</h2>
      <p class="dato-valor h">{{ $usuario->logins }}</p>
      <p class="dato-nota">
        @if ($usuario->ultimo_login_at)
          El último, {{ $usuario->ultimo_login_at->format('d/m/Y · g:i a') }}
        @else
          Nunca ha iniciado sesión.
        @endif
      </p>
    </div>

    <div class="dato">
      <h2 class="dato-titulo">Acceso al curso</h2>
      @if ($usuario->es_admin)
        <p class="dato-valor h">Sí</p>
        <p class="dato-nota">Es administrador: siempre ve el curso.</p>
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
        <p class="dato-nota">{{ $usuario->tiene_acceso ? 'Ve el curso completo.' : 'Solo ve el primer video; el resto, con candado.' }}</p>
      @endif
    </div>
  </section>

  @if ($ultimoVideo)
    <p class="ultimo">
      <span class="ultimo-titulo">Lo último que vio</span>
      Video {{ $ultimoVideo['id'] }} · {{ $ultimoVideo['titulo'] }},
      {{ $ultimo->updated_at->diffForHumans() }}@if (! $ultimo->visto_at && $ultimo->segundos > 0)
        (iba en {{ Curso::reloj($ultimo->segundos) }} de {{ $ultimoVideo['dur'] }})@endif.
    </p>
  @endif

  <section class="bloque" aria-labelledby="titulo-videos">
    <h2 class="bloque-titulo h" id="titulo-videos">Video por video</h2>

    @foreach ($modulos as $numero => $modulo)
      @php
        $vistosModulo = collect($modulo['videos'])->filter(fn ($v) => $v['progreso']?->visto_at)->count();
      @endphp
      <div class="modulo">
        <div class="modulo-cab">
          <h3 class="h">Módulo {{ $numero }} · {{ $modulo['nombre'] }}</h3>
          <span class="modulo-cuenta {{ $vistosModulo === count($modulo['videos']) ? 'completo' : '' }}">{{ $vistosModulo }} de {{ count($modulo['videos']) }}</span>
        </div>
        <ol class="videos">
          @foreach ($modulo['videos'] as $video)
            @php
              $p = $video['progreso'];
              $estado = $p?->visto_at ? 'visto' : ($p && $p->segundos > 0 ? 'empezado' : 'nuevo');
            @endphp
            <li class="video {{ $estado }}">
              <span class="video-num" aria-hidden="true">{{ $estado === 'visto' ? '✓' : $video['id'] }}</span>
              <span class="video-titulo">
                <span class="oculto">Video {{ $video['id'] }}:</span> {{ $video['titulo'] }}
                <span class="video-dur">{{ $video['dur'] }}</span>
              </span>
              <span class="video-estado">
                @if ($estado === 'visto')
                  Visto el {{ $p->visto_at->format('d/m/Y') }}
                @elseif ($estado === 'empezado')
                  <span class="barra mini" aria-hidden="true"><span style="width:{{ min(100, (int) round($p->segundos / max(1, $video['segundos']) * 100)) }}%"></span></span>
                  Va en {{ Curso::reloj($p->segundos) }}
                @else
                  Sin empezar
                @endif
              </span>
            </li>
          @endforeach
        </ol>
      </div>
    @endforeach
  </section>

  <section class="bloque" aria-labelledby="titulo-cuenta">
    <h2 class="bloque-titulo h" id="titulo-cuenta">La cuenta</h2>
    <dl class="cuenta">
      <div><dt>Alta</dt><dd>{{ $usuario->created_at?->format('d/m/Y') ?? '—' }}</dd></div>
      <div>
        <dt>Entra con</dt>
        <dd>
          @if ($usuario->usaGoogle() && $tieneClave) Google o su contraseña
          @elseif ($usuario->usaGoogle()) Google (no tiene contraseña)
          @else Su correo y contraseña
          @endif
        </dd>
      </div>
      <div><dt>Permisos</dt><dd>{{ $usuario->es_admin ? 'Administrador: entra a este panel' : 'Alumno' }}</dd></div>
      <div><dt>Teléfono</dt><dd>{{ $usuario->telefono ?: '—' }}</dd></div>
    </dl>
  </section>

  {{-- Lo que la persona llenó en «Mi perfil»: nombre completo, documento, ciudad. --}}
  <section class="bloque" aria-labelledby="titulo-personales">
    <h2 class="bloque-titulo h" id="titulo-personales">Datos personales</h2>
    <dl class="cuenta">
      @unless ($usuario->datosCompletos())
        <div><dt>Estado</dt><dd><span class="etiqueta pendiente">Incompletos</span> Aún no ha llenado su nombre completo y su documento en «Mi perfil».</dd></div>
      @endunless
      <div><dt>Nombre completo</dt><dd>{{ $usuario->nombre_completo ?: '—' }}</dd></div>
      <div>
        <dt>Documento</dt>
        <dd>
          @if ($usuario->tipo_documento && $usuario->numero_documento)
            {{ \App\Models\User::TIPOS_DOCUMENTO[$usuario->tipo_documento] ?? $usuario->tipo_documento }} {{ $usuario->numero_documento }}
          @else
            —
          @endif
        </dd>
      </div>
      <div><dt>Ciudad</dt><dd>{{ collect([$usuario->ciudad, $usuario->pais])->filter()->implode(', ') ?: '—' }}</dd></div>
    </dl>
  </section>
</main>
@endsection
