@extends('layouts.admin')

@php
  $editando = $usuario->exists;
  $esUnoMismo = $editando && $usuario->is(auth()->user());
@endphp

@section('titulo', $editando ? 'Panel · Editar cuenta' : 'Panel · Añadir persona')

@section('contenido')
<main class="pagina">
  <div>
    <a class="volver" href="{{ route('admin.usuarios.index') }}">← Personas</a>
    <h1 class="h">{{ $editando ? 'Editar a '.$usuario->name : 'Añadir persona' }}</h1>
  </div>

  <div class="caja">
    <form class="form" method="POST" action="{{ $editando ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}">
      @csrf
      @if ($editando) @method('PUT') @endif

      <div class="campo">
        <label for="name">Nombre</label>
        <input id="name" name="name" type="text" value="{{ old('name', $usuario->name) }}" required maxlength="255" autocomplete="off"
          @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name')<p class="error" id="name-error">{{ $message }}</p>@enderror
      </div>

      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email', $usuario->email) }}" required maxlength="255" autocomplete="off"
          @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
        <p class="ayuda">Con este correo entra al curso.</p>
      </div>

      <div class="campo">
        <label for="password">{{ $editando ? 'Contraseña nueva' : 'Contraseña' }}</label>
        <div class="clave">
          <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" @unless ($editando) required @endunless
            aria-describedby="password-ayuda @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
          <button class="btn" type="button" id="ver-clave" aria-pressed="false">Mostrar</button>
          <button class="btn" type="button" id="generar-clave">Generar</button>
        </div>
        @error('password')<p class="error" id="password-error">{{ $message }}</p>@enderror
        <p class="ayuda" id="password-ayuda">
          Mínimo 8 caracteres.
          @if ($editando)
            Déjala en blanco para no cambiarla. Si la cambias, se cierra su sesión en todos sus dispositivos.
          @else
            Envíasela a la persona junto con su correo.
          @endif
        </p>
      </div>

      <input type="hidden" name="tiene_acceso" value="0">
      <label class="check">
        <input type="checkbox" name="tiene_acceso" value="1" @checked(old('tiene_acceso', $usuario->tiene_acceso))>
        <span>Puede ver el curso<small>Desmárcalo para que la cuenta exista pero no vea los videos (por ejemplo, mientras confirmas el pago).</small></span>
      </label>

      @if ($esUnoMismo)
        <label class="check off">
          <input type="checkbox" checked disabled>
          <span>Es administrador<small>Es tu cuenta: no puedes quitarte este permiso a ti mismo.</small></span>
        </label>
      @else
        <input type="hidden" name="es_admin" value="0">
        <label class="check">
          <input type="checkbox" name="es_admin" value="1" @checked(old('es_admin', $usuario->es_admin))>
          <span>Es administrador<small>Entra a este panel, da y quita accesos y crea cuentas. Siempre ve el curso.</small></span>
        </label>
      @endif

      <div class="botones">
        <button class="btn primary" type="submit">{{ $editando ? 'Guardar cambios' : 'Crear cuenta' }}</button>
        <a class="btn" href="{{ route('admin.usuarios.index') }}">Cancelar</a>
      </div>
    </form>
  </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
  var campo = document.getElementById("password");
  var ver = document.getElementById("ver-clave");

  function mostrar(si) {
    campo.type = si ? "text" : "password";
    ver.textContent = si ? "Ocultar" : "Mostrar";
    ver.setAttribute("aria-pressed", si ? "true" : "false");
  }

  ver.addEventListener("click", function () { mostrar(campo.type === "password"); });

  // Sin letras que se confunden (l, 1, O, 0) para que sea fácil dictarla o copiarla.
  document.getElementById("generar-clave").addEventListener("click", function () {
    var letras = "abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    var azar = new Uint32Array(10);
    window.crypto.getRandomValues(azar);
    var clave = "";
    for (var i = 0; i < azar.length; i++) clave += letras[azar[i] % letras.length];
    campo.value = clave;
    mostrar(true);
    campo.focus();
    campo.select();
  });
})();
</script>
@endpush
