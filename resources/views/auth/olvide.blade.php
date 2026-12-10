@extends('layouts.app')

@section('titulo', 'Recuperar contraseña')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">¿Olvidaste tu contraseña?</h1>
      <p class="sub">Escribe tu correo y te enviamos un enlace para elegir una nueva. También sirve si te registraste con Google y quieres entrar con contraseña.</p>
    </div>

    @if (session('ok'))
      <div class="aviso ok" role="status">{{ session('ok') }}</div>
    @endif

    <form class="form" method="POST" action="{{ route('password.email') }}" data-enviando="Enviando…">
      @csrf
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
          @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
      </div>
      <button class="btn primary" type="submit">Enviarme el enlace</button>
    </form>

    <p class="pie"><a href="{{ route('login') }}">Volver a entrar</a></p>
  </div>
</main>
@endsection
