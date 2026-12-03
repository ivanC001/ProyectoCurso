@if (session('ok'))
  <div class="aviso ok" role="status">{{ session('ok') }}</div>
@endif
@error('usuario')
  <div class="aviso mal" role="alert">{{ $message }}</div>
@enderror
