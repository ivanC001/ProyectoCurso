@extends('layouts.app')

@section('titulo', 'Mi perfil')

@push('estilos')
<style>
.perfil{width:100%;max-width:720px;margin:0 auto;padding:32px 20px 64px;display:flex;flex-direction:column;gap:20px}
.perfil-cabeza{display:flex;align-items:center;gap:16px;min-width:0}
.perfil-cabeza div{min-width:0}
.perfil-cabeza h1{margin:0;font-size:clamp(24px,3vw,30px);line-height:1.2;font-weight:800;letter-spacing:-.3px;overflow-wrap:anywhere}
.perfil-cabeza p{margin:4px 0 0;color:var(--muted);font-size:15px;overflow-wrap:anywhere}
.seccion{background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:26px 28px;display:flex;flex-direction:column;gap:18px}
.seccion h2{margin:0;font-size:19px;font-weight:800}
.seccion-sub{margin:-10px 0 0;color:var(--muted);font-size:14px;line-height:1.5}
.pendiente{display:flex;gap:12px;align-items:flex-start;border:1px solid rgba(212,225,87,.55);background:rgba(212,225,87,.1);border-radius:14px;padding:12px 16px;font-size:14px;line-height:1.5}
.pendiente svg{flex:0 0 auto;color:var(--acento);margin-top:1px}
.listo{color:var(--acento);font-weight:600;font-size:14px}
@media (max-width:560px){
  .perfil{padding:24px 16px 56px}
  .seccion{padding:22px 18px}
  .seccion .btn{width:100%}
}
</style>
@endpush

@php
  $tieneClave = filled($usuario->password);
  $campo = fn (string $nombre) => $errors->has($nombre) ? 'aria-invalid=true aria-describedby='.$nombre.'-error' : '';
@endphp

@section('contenido')
<main class="perfil">
  <div class="perfil-cabeza">
    @include('partials.avatar', ['usuario' => $usuario, 'tamano' => 64])
    <div>
      <h1 class="h">Mi perfil</h1>
      <p>{{ $usuario->email }} · {{ $usuario->usaGoogle() ? 'entras con Google' : 'entras con tu correo y contraseña' }}</p>
    </div>
  </div>

  @if (session('ok'))
    <div class="aviso ok" role="status">{{ session('ok') }}</div>
  @endif

  <form class="form" method="POST" action="{{ route('perfil.actualizar') }}" data-enviando="Guardando…" novalidate>
    @csrf
    @method('PUT')

    <section class="seccion" aria-labelledby="titulo-datos">
      <h2 class="h" id="titulo-datos">Tus datos</h2>
      <div class="dos">
        <div class="campo">
          <label for="name">¿Cómo te llamamos?</label>
          <input id="name" name="name" type="text" value="{{ old('name', $usuario->name) }}" required maxlength="255" autocomplete="nickname" {!! $campo('name') !!}>
          @error('name')<p class="error" id="name-error">{{ $message }}</p>@enderror
        </div>
        <div class="campo">
          <label for="telefono">Teléfono / WhatsApp</label>
          <input id="telefono" name="telefono" type="tel" value="{{ old('telefono', $usuario->telefono) }}" maxlength="30" autocomplete="tel" placeholder="+57 300 123 4567" {!! $campo('telefono') !!}>
          @error('telefono')<p class="error" id="telefono-error">{{ $message }}</p>@enderror
        </div>
      </div>
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" type="email" value="{{ $usuario->email }}" disabled aria-describedby="email-ayuda">
        <p class="ayuda" id="email-ayuda">Es con el que entras. Si necesitas cambiarlo, escríbenos por WhatsApp.</p>
      </div>
    </section>

    <section class="seccion" aria-labelledby="titulo-personales">
      <h2 class="h" id="titulo-personales">Datos personales</h2>
      <p class="seccion-sub">Escribe tu nombre completo tal como aparece en tu documento de identidad y revisa que todo esté correcto.</p>

      @if ($usuario->datosCompletos())
        <p class="listo">✓ Tus datos están completos.</p>
      @else
        <div class="pendiente">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
          <span>Faltan tu nombre completo y tu documento.</span>
        </div>
      @endif

      <div class="campo">
        <label for="nombre_completo">Nombre completo</label>
        {{-- Si aún no lo ha escrito, se le propone el nombre de su cuenta para que solo lo revise. --}}
        <input id="nombre_completo" name="nombre_completo" type="text" value="{{ old('nombre_completo', $usuario->nombre_completo ?? $usuario->name) }}" maxlength="255" autocomplete="name" aria-describedby="nombre-ayuda" {!! $campo('nombre_completo') !!}>
        @error('nombre_completo')<p class="error" id="nombre_completo-error">{{ $message }}</p>@enderror
        <p class="ayuda" id="nombre-ayuda">Nombres y apellidos, como en tu documento de identidad.</p>
      </div>
      <div class="dos">
        <div class="campo">
          <label for="tipo_documento">Tipo de documento</label>
          <select id="tipo_documento" name="tipo_documento" {!! $campo('tipo_documento') !!}>
            <option value="">Elige uno</option>
            @foreach (\App\Models\User::TIPOS_DOCUMENTO as $codigo => $nombre)
              <option value="{{ $codigo }}" @selected(old('tipo_documento', $usuario->tipo_documento) === $codigo)>{{ $nombre }}</option>
            @endforeach
          </select>
          @error('tipo_documento')<p class="error" id="tipo_documento-error">{{ $message }}</p>@enderror
        </div>
        <div class="campo">
          <label for="numero_documento">Número de documento</label>
          <input id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento', $usuario->numero_documento) }}" maxlength="30" autocomplete="off" inputmode="text" {!! $campo('numero_documento') !!}>
          @error('numero_documento')<p class="error" id="numero_documento-error">{{ $message }}</p>@enderror
        </div>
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
      <div><button class="btn primary" type="submit">Guardar mis datos</button></div>
    </section>
  </form>

  <form class="form" method="POST" action="{{ route('perfil.clave') }}" data-enviando="Guardando…">
    @csrf
    @method('PUT')
    <section class="seccion" aria-labelledby="titulo-clave">
      <h2 class="h" id="titulo-clave">{{ $tieneClave ? 'Cambiar contraseña' : 'Crear una contraseña' }}</h2>
      @unless ($tieneClave)
        <p class="seccion-sub">Entras con Google. Si creas una contraseña, también podrás entrar con tu correo.</p>
      @endunless

      @if (session('ok-clave'))
        <div class="aviso ok" role="status">{{ session('ok-clave') }}</div>
      @endif

      @if ($tieneClave)
        <div class="campo">
          <label for="clave_actual">Contraseña actual</label>
          <input id="clave_actual" name="clave_actual" type="password" autocomplete="current-password" required {!! $campo('clave_actual') !!}>
          @error('clave_actual')<p class="error" id="clave_actual-error">{{ $message }}</p>@enderror
        </div>
      @endif
      <div class="dos">
        <div class="campo">
          <label for="password">{{ $tieneClave ? 'Contraseña nueva' : 'Contraseña' }}</label>
          <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" {!! $campo('password') !!}>
          @error('password')<p class="error" id="password-error">{{ $message }}</p>@enderror
        </div>
        <div class="campo">
          <label for="password_confirmation">Repítela</label>
          <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8">
        </div>
      </div>
      <p class="ayuda">Mínimo 8 caracteres. Al cambiarla, se cierra tu sesión en los demás dispositivos.</p>
      <div><button class="btn" type="submit">{{ $tieneClave ? 'Cambiar contraseña' : 'Crear contraseña' }}</button></div>
    </section>
  </form>
</main>
@endsection
