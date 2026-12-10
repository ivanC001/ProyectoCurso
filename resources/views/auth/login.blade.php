@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">Entra al curso</h1>
      <p class="sub">Con tu correo y contraseña, o con tu cuenta de Google.</p>
    </div>

    @if (session('ok'))
      <div class="aviso ok" role="status">{{ session('ok') }}</div>
    @endif

    @include('auth.partials.google')

    <form class="form" method="POST" action="{{ route('login') }}" data-enviando="Entrando…">
      @csrf
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
          @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
      </div>
      <div class="campo">
        <div class="fila-label">
          <label for="password">Contraseña</label>
          <a href="{{ route('password.request') }}">¿La olvidaste?</a>
        </div>
        <input id="password" name="password" type="password" autocomplete="current-password" required
          @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
        @error('password')<p class="error" id="password-error">{{ $message }}</p>@enderror
      </div>
      <label class="check">
        <input type="checkbox" name="recordar" value="1" @checked(old('recordar'))>
        <span>Mantener la sesión iniciada en este dispositivo</span>
      </label>
      <button class="btn primary" type="submit">Entrar</button>
    </form>

    <p class="pie">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
  </div>
</main>
@endsection
