{{-- «Continuar con Google» y el separador. No aparece si faltan las credenciales en el .env. --}}
@if (\App\Http\Controllers\GoogleController::activo())
  <a class="btn google" href="{{ route('google') }}">
    @include('auth.partials.logo-google')
    {{ $texto ?? 'Continuar con Google' }}
  </a>
  <div class="separador" role="presentation">o con tu correo</div>
@endif
