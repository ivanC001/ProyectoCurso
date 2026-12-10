@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">Crea tu cuenta</h1>
      <p class="sub">Después de registrarte, el equipo de Blockers activa tu acceso al curso cuando confirmas tu inscripción.</p>
    </div>

    @include('auth.partials.google', ['texto' => 'Regístrate con Google'])

    <form class="form" method="POST" action="{{ route('registro') }}" data-enviando="Creando tu cuenta…">
      @csrf
      <div class="campo">
        <label for="name">Nombre</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="255" autofocus
          @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name')<p class="error" id="name-error">{{ $message }}</p>@enderror
      </div>
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255"
          aria-describedby="email-ayuda @error('email') email-error @enderror" @error('email') aria-invalid="true" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
        <p class="ayuda" id="email-ayuda">Con este correo inicias sesión.</p>
      </div>
      <div class="campo">
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"
          aria-describedby="password-ayuda @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
        @error('password')<p class="error" id="password-error">{{ $message }}</p>@enderror
        <p class="ayuda" id="password-ayuda">Mínimo 8 caracteres.</p>
      </div>
      <div class="campo">
        <label for="password_confirmation">Repite la contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8">
      </div>
      <button class="btn primary" type="submit">Crear mi cuenta</button>
    </form>

    <p class="pie">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
  </div>
</main>
@endsection
