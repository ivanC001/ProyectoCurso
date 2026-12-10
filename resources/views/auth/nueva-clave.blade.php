@extends('layouts.app')

@section('titulo', 'Nueva contraseña')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">Elige una contraseña nueva</h1>
      <p class="sub">Al guardarla se cierra tu sesión en los demás dispositivos.</p>
    </div>

    <form class="form" method="POST" action="{{ route('password.update') }}" data-enviando="Guardando…">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="username" required
          @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
      </div>
      <div class="campo">
        <label for="password">Contraseña nueva</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" autofocus
          aria-describedby="password-ayuda @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
        @error('password')<p class="error" id="password-error">{{ $message }}</p>@enderror
        <p class="ayuda" id="password-ayuda">Mínimo 8 caracteres.</p>
      </div>
      <div class="campo">
        <label for="password_confirmation">Repite la contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8">
      </div>
      <button class="btn primary" type="submit">Guardar contraseña</button>
    </form>
  </div>
</main>
@endsection
