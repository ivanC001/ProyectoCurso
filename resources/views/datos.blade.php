@extends('layouts.app')

@section('titulo', 'Completa tus datos')

@push('estilos')
<style>
.tarjeta.ancha{max-width:560px}
.datos-cabeza{display:flex;align-items:center;gap:14px}
.saltar-form{margin:0;text-align:center}
.saltar{background:none;border:0;padding:10px 12px;color:var(--muted);font-size:15px;font-weight:600;cursor:pointer;text-decoration:underline;text-underline-offset:3px}
.saltar:hover{color:var(--text)}
.saltar:focus-visible{outline:2px solid var(--acento);outline-offset:2px;border-radius:8px}
</style>
@endpush

@php
  $campo = fn (string $nombre) => $errors->has($nombre) ? 'aria-invalid=true aria-describedby='.$nombre.'-error' : '';
@endphp

@section('contenido')
<main class="centro">
  <div class="tarjeta ancha">
    @if (session('ok'))
      <div class="aviso ok" role="status">{{ session('ok') }}</div>
    @endif
    <div class="datos-cabeza">
      @include('partials.avatar', ['usuario' => $usuario, 'tamano' => 48])
      <div>
        <h1 class="h">Completa tus datos</h1>
      </div>
    </div>
    <p class="sub" style="margin-top:-8px">Hola, {{ $usuario->primerNombre() }}. Escribe tu nombre completo tal como aparece en tu documento de identidad y revisa que todo esté correcto.</p>

    <form class="form" method="POST" action="{{ route('datos.guardar') }}" data-enviando="Guardando…" novalidate>
      @csrf
      @method('PUT')

      <div class="campo">
        <label for="nombre_completo">Nombre completo</label>
        <input id="nombre_completo" name="nombre_completo" type="text" value="{{ old('nombre_completo', $usuario->nombre_completo ?? $usuario->name) }}" required maxlength="255" autocomplete="name" autofocus {!! $campo('nombre_completo') !!}>
        @error('nombre_completo')<p class="error" id="nombre_completo-error">{{ $message }}</p>@enderror
      </div>
      <div class="dos">
        <div class="campo">
          <label for="tipo_documento">Tipo de documento</label>
          <select id="tipo_documento" name="tipo_documento" required {!! $campo('tipo_documento') !!}>
            <option value="">Elige uno</option>
            @foreach (\App\Models\User::TIPOS_DOCUMENTO as $codigo => $nombre)
              <option value="{{ $codigo }}" @selected(old('tipo_documento', $usuario->tipo_documento) === $codigo)>{{ $nombre }}</option>
            @endforeach
          </select>
          @error('tipo_documento')<p class="error" id="tipo_documento-error">{{ $message }}</p>@enderror
        </div>
        <div class="campo">
          <label for="numero_documento">Número de documento</label>
          <input id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento', $usuario->numero_documento) }}" required maxlength="30" autocomplete="off" {!! $campo('numero_documento') !!}>
          @error('numero_documento')<p class="error" id="numero_documento-error">{{ $message }}</p>@enderror
        </div>
      </div>
      <div class="campo">
        <label for="telefono">Teléfono / WhatsApp</label>
        <input id="telefono" name="telefono" type="tel" value="{{ old('telefono', $usuario->telefono) }}" maxlength="30" autocomplete="tel" placeholder="+57 300 123 4567" {!! $campo('telefono') !!}>
        @error('telefono')<p class="error" id="telefono-error">{{ $message }}</p>@enderror
      </div>
      <div class="dos">
        <div class="campo">
          <label for="ciudad">Ciudad</label>
          <input id="ciudad" name="ciudad" type="text" value="{{ old('ciudad', $usuario->ciudad) }}" maxlength="100" autocomplete="address-level2" {!! $campo('ciudad') !!}>
          @error('ciudad')<p class="error" id="ciudad-error">{{ $message }}</p>@enderror
        </div>
        <div class="campo">
          <label for="pais">País</label>
          <input id="pais" name="pais" type="text" value="{{ old('pais', $usuario->pais ?? 'Colombia') }}" maxlength="100" autocomplete="country-name" {!! $campo('pais') !!}>
          @error('pais')<p class="error" id="pais-error">{{ $message }}</p>@enderror
        </div>
      </div>

      <button class="btn primary" type="submit">Guardar y continuar</button>
    </form>

    <form class="saltar-form" method="POST" action="{{ route('datos.saltar') }}">
      @csrf
      <button class="saltar" type="submit">Ahora no</button>
    </form>
    <p class="pie" style="margin-top:-12px">Si lo dejas para después, te lo pediremos la próxima vez que entres.</p>
  </div>
</main>
@endsection
