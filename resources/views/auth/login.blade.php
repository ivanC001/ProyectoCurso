@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
<main class="centro">
  <div class="tarjeta">
    <div>
      <h1 class="h">Entra al curso</h1>
      <p class="sub">Con el correo y la contraseña que te dio el equipo de Blockers.</p>
    </div>

    <form class="form" method="POST" action="{{ route('login') }}">
      @csrf
      <div class="campo">
        <label for="email">Correo</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
          @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
        @error('email')<p class="error" id="email-error">{{ $message }}</p>@enderror
      </div>
      <div class="campo">
        <label for="password">Contraseña</label>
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

    <p class="pie">¿Todavía no estás inscrito? <a href="{{ route('venta') }}">Mira cómo empezar</a></p>
  </div>
</main>
@endsection
