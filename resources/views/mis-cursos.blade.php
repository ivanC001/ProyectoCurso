@extends('layouts.app')

@section('titulo', 'Mis cursos')

@push('estilos')
<style>
.cursos{width:100%;max-width:1080px;margin:0 auto;padding:32px 20px 64px;display:flex;flex-direction:column;gap:24px}
.cursos h1{margin:0;font-size:clamp(26px,3vw,34px);line-height:1.15;font-weight:800;letter-spacing:-.4px}
.cursos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(320px,100%),1fr));gap:20px}
.curso-tarjeta{background:var(--panel);border:1px solid var(--line);border-radius:20px;overflow:hidden;display:flex;flex-direction:column;transition:border-color .15s ease,transform .15s ease}
.curso-tarjeta:hover{border-color:var(--line2)}
.curso-portada{position:relative;display:block;aspect-ratio:16/9;background:#0d0d1f}
.curso-portada img{width:100%;height:100%;object-fit:cover;display:block}
.curso-portada::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(13,13,31,.75),transparent 55%)}
.curso-play{position:absolute;left:50%;top:50%;z-index:1;width:58px;height:58px;margin:-29px 0 0 -29px;border-radius:50%;background:var(--lime);color:#1B1B3A;display:grid;place-items:center;box-shadow:0 8px 24px rgba(0,0,0,.35);transition:transform .15s ease}
.curso-portada:hover .curso-play{transform:scale(1.06)}
.curso-estado{position:absolute;left:12px;bottom:12px;z-index:1;font-size:12px;font-weight:700;letter-spacing:.5px;padding:5px 10px;border-radius:999px;background:rgba(13,13,31,.8);color:#F5F5F0;display:inline-flex;align-items:center;gap:6px}
.curso-estado.completo{background:var(--lime);color:#1B1B3A}
.curso-cuerpo{padding:20px 22px 22px;display:flex;flex-direction:column;gap:12px;flex:1 1 auto}
.curso-cuerpo h2{margin:0;font-size:20px;line-height:1.25;font-weight:800}
.curso-meta{margin:0;color:var(--muted);font-size:14px}
.curso-avance{display:flex;flex-direction:column;gap:7px;font-size:14px;color:var(--muted);font-variant-numeric:tabular-nums}
.curso-barra{height:6px;border-radius:99px;background:var(--line);overflow:hidden}
.curso-barra span{display:block;height:100%;border-radius:inherit;background:var(--lime)}
.curso-seguir{margin:0;font-size:14px;line-height:1.45}
.curso-seguir span{color:var(--muted)}
.curso-acciones{display:flex;flex-direction:column;gap:10px;margin-top:auto;padding-top:4px}
.curso-acciones .btn{width:100%}
.curso-nota{margin:0;font-size:13px;color:var(--muted);text-align:center;line-height:1.45}
.curso-nota a{color:var(--acento);font-weight:600}
@media (max-width:480px){
  .cursos{padding:24px 16px 56px}
}
</style>
@endpush

@php
  $pct = $curso['total'] > 0 ? (int) round($curso['vistos'] / $curso['total'] * 100) : 0;
  $destino = route('curso').($curso['seguir'] ? '#video-'.$curso['seguir']['id'] : '');
  $empezado = $curso['vistos'] > 0 || $curso['seguir'];
  $whatsapp = 'https://wa.me/'.config('curso.whatsapp').'?text='.rawurlencode(
    'Hola, tengo mi cuenta del curso Growth Partner con el correo '.auth()->user()->email.' y quiero solicitar el acceso al curso completo.');
@endphp

@section('contenido')
<main class="cursos">
  <div>
    <h1 class="h">Mis cursos</h1>
    <p class="sub">Los cursos de tu cuenta. Entra a uno para seguir donde lo dejaste.</p>
  </div>

  <div class="cursos-grid">
    <article class="curso-tarjeta">
      <a class="curso-portada" href="{{ $destino }}" aria-label="{{ $empezado ? 'Continuar' : 'Empezar' }} {{ $curso['nombre'] }}">
        <img src="{{ $curso['portada'] }}" alt="" loading="lazy">
        <span class="curso-play" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg></span>
        @if ($curso['completo'])
          <span class="curso-estado completo">Acceso completo</span>
        @else
          <span class="curso-estado">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            Solo la clase de muestra
          </span>
        @endif
      </a>
      <div class="curso-cuerpo">
        <h2 class="h">{{ $curso['nombre'] }}</h2>
        <p class="curso-meta">{{ $curso['total'] }} videos · {{ $curso['modulos'] }} módulos · {{ $curso['minutos'] }} min</p>

        <div class="curso-avance">
          <span>{{ $curso['vistos'] }} de {{ $curso['total'] }} videos vistos · {{ $pct }} %</span>
          <div class="curso-barra" role="progressbar" aria-label="Avance del curso" aria-valuemin="0" aria-valuemax="{{ $curso['total'] }}" aria-valuenow="{{ $curso['vistos'] }}"><span style="width:{{ $pct }}%"></span></div>
        </div>

        @if ($curso['seguir'])
          <p class="curso-seguir"><span>Sigues en:</span> Video {{ $curso['seguir']['id'] }} · {{ $curso['seguir']['titulo'] }}</p>
        @endif

        <div class="curso-acciones">
          <a class="btn primary" href="{{ $destino }}">{{ $empezado ? 'Continuar el curso' : 'Empezar el curso' }}</a>
          @unless ($curso['completo'])
            <p class="curso-nota">Tienes el primer video. <a href="{{ $whatsapp }}" target="_blank" rel="noopener">Solicita el acceso completo</a></p>
          @endunless
        </div>
      </div>
    </article>
  </div>
</main>
@endsection
