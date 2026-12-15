{{-- La foto de la persona (la de Google) o, si no tiene o no carga, sus iniciales.
     Uso: @include('partials.avatar', ['usuario' => $u, 'tamano' => 32]) --}}
<span class="avatar" style="--tam:{{ $tamano ?? 32 }}px" aria-hidden="true">
  <span class="avatar-letras">{{ $usuario->iniciales() }}</span>
  @if ($usuario->avatar)
    {{-- no-referrer: las fotos de Google a veces no cargan si se les manda de qué sitio viene la petición --}}
    <img src="{{ $usuario->avatar }}" alt="" referrerpolicy="no-referrer" loading="lazy" onerror="this.remove()">
  @endif
</span>
