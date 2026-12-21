{{-- Página de venta (pública, en /web). Las rutas a imágenes y videos salen de public/assets con asset(),
     así que og:image ya lleva la dirección completa del dominio donde esté publicada. --}}
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Growth Partner Inmobiliario · Blockers</title>
<meta name="description" content="Gana de 4 a 40 millones de pesos al mes vendiendo terrenos sin ser dueño de ninguno. Curso Growth Partner Inmobiliario de Blockers.">
<meta property="og:title" content="¿Te gustaría ganar de 4 hasta 40 millones de pesos al mes?">
<meta property="og:description" content="Vende terrenos económicos de alta rotación sin ser dueño de ninguno. Curso Growth Partner Inmobiliario de Blockers.">
<meta property="og:image" content="{{ asset('assets/img/posters/poster-video-inicial.jpg') }}">
<meta property="og:type" content="website">
<link rel="icon" href="{{ asset('assets/img/marca/logo-blockers.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap">
<style>
*{box-sizing:border-box}
/* scroll-padding-top: al saltar a #nivel2, #precio… la barra fija no tapa el principio de la sección. */
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{margin:0;background:#F5F5F0;font-family:Inter,system-ui,sans-serif;color:#1B1B3A;-webkit-font-smoothing:antialiased}
a{color:#1B1B3A}a:hover{color:#2E9E9B}
img,video{max-width:100%}
.h{font-family:'Plus Jakarta Sans',Inter,sans-serif}
.wrap{max-width:1200px;margin:0 auto;padding-left:24px;padding-right:24px}
.dark{background:#1B1B3A;color:#F5F5F0}
.kicker{font-size:13px;letter-spacing:2px;font-weight:700}
.card{background:#fff;border:1px solid #DCDCD4;border-radius:20px}
.grid{display:grid;gap:20px}
.muted{color:#4B4B6A}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;background:#D4E157;color:#1B1B3A;text-decoration:none;font-weight:700;font-size:17px;padding:18px 26px;border-radius:14px;font-family:'Plus Jakarta Sans',Inter,sans-serif}
.btn:hover{color:#1B1B3A;filter:brightness(1.05)}
.hidden{display:none!important}
details summary{list-style:none}
details summary::-webkit-details-marker{display:none}
details summary::after{content:"+";float:right;font-weight:700}
details[open] summary::after{content:"–"}
.wa-float{position:fixed;right:18px;bottom:18px;z-index:50;width:58px;height:58px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(0,0,0,.25)}
/* «Regístrate ahora»: una cápsula oscura translúcida (como la barra de arriba) con el icono en un
   círculo amarillo; flota a la izquierda del de WhatsApp, centrada con él. Solo sin sesión. */
.registro-float{position:fixed;right:88px;bottom:24px;z-index:50;display:inline-flex;align-items:center;gap:10px;height:46px;padding:0 18px 0 7px;border-radius:999px;
  background:rgba(27,27,58,.9);color:#F5F5F0;border:1px solid rgba(255,255,255,.14);
  font-family:'Plus Jakarta Sans',Inter,sans-serif;font-weight:700;font-size:15px;letter-spacing:.1px;text-decoration:none;white-space:nowrap;
  box-shadow:0 10px 28px rgba(13,13,31,.35),0 2px 6px rgba(13,13,31,.2);
  transition:opacity .25s ease,transform .25s ease,border-color .2s ease;animation:registro-entra .45s cubic-bezier(.2,.8,.2,1) .8s backwards}
@supports ((-webkit-backdrop-filter:blur(1px)) or (backdrop-filter:blur(1px))){
  .registro-float{background:rgba(27,27,58,.78);-webkit-backdrop-filter:blur(14px) saturate(150%);backdrop-filter:blur(14px) saturate(150%)}
}
.registro-icono{flex:0 0 auto;display:grid;place-items:center;width:32px;height:32px;border-radius:50%;background:#D4E157;color:#1B1B3A}
.registro-float:hover{color:#FFFFFF;border-color:rgba(212,225,87,.65)}
.registro-float:focus-visible{outline:2px solid #D4E157;outline-offset:3px}
/* Se aparta mientras se ve el bloque de crear cuenta del precio (ahí ya están los botones) y
   mientras la persona baja leyendo; vuelve en cuanto sube un poco. */
.registro-float.oculta,.registro-float.escondida{opacity:0;transform:translateY(14px);pointer-events:none}
@keyframes registro-entra{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
/* Teléfono: los dos botones flotantes más compactos y despegados del borde de abajo. */
@media (max-width:560px){
  .wa-float{width:52px;height:52px;right:14px;bottom:calc(14px + env(safe-area-inset-bottom))}
  .wa-float svg{width:27px;height:27px}
  .registro-float{right:76px;bottom:calc(18px + env(safe-area-inset-bottom));height:44px;gap:8px;padding:0 15px 0 6px;font-size:14px}
  .registro-icono{width:30px;height:30px}
  .registro-icono svg{width:16px;height:16px}
}
/* Que los dos botones flotantes no tapen el final del pie de página. */
body:has(.registro-float) .pie-base{padding-bottom:96px}
.price-card>div{flex-wrap:wrap}
/* Nivel 1: el video vertical centrado sobre un fondo negro a todo el ancho del bloque, con un
   leve halo en el centro. El alto se ajusta a la pantalla para que el video se vea entero. */
.escenario-negro{display:flex;justify-content:center;height:min(78vh,720px);background:radial-gradient(ellipse 60% 75% at 50% 45%,#1e1e3a 0%,#0b0b16 55%,#000 100%)}
.escenario-video{height:100%;aspect-ratio:9/16}
@media (max-width:640px){
  .escenario-negro{height:auto}
  .escenario-video{width:100%;height:auto}
}
/* Debajo del precio: crear la cuenta (con Google o con los datos) o iniciar sesión */
.price-card>.cuenta-venta{display:flex;flex-direction:column;flex-wrap:nowrap;gap:10px;margin-top:6px;padding-top:18px;border-top:1px solid #3D3D6B}
.cuenta-titulo{margin:0;font-size:15px;font-weight:600;line-height:1.4;text-align:center;color:#F5F5F0}
.btn-google,.btn-cuenta{display:flex;align-items:center;justify-content:center;gap:10px;min-height:50px;padding:12px 18px;border-radius:14px;font-weight:700;font-size:16px;text-decoration:none;font-family:'Plus Jakarta Sans',Inter,sans-serif;text-align:center}
.btn-google{background:#fff;color:#1F1F1F}
.btn-google:hover{color:#1F1F1F;filter:brightness(.95)}
.btn-cuenta{background:none;color:#F5F5F0;border:1px solid #4B4B7A}
.btn-cuenta:hover{color:#D4E157;border-color:#D4E157}
.cuenta-pie{margin:2px 0 0;font-size:14px;color:#A8A8C0;text-align:center}
.cuenta-pie a{color:#D4E157;font-weight:600;display:inline-block;padding:10px 2px}
.cuenta-pie a:hover{color:#E6F07A}

/* Barra de arriba: se queda pegada al hacer scroll. Translúcida con desenfoque donde el navegador
   lo soporta; en cuanto la página baja gana una sombra (clase is-scrolled, la pone el script). */
.nav{position:sticky;top:0;z-index:40;background:#1B1B3A;color:#F5F5F0;border-bottom:1px solid #2E2E55;transition:box-shadow .25s ease}
@supports ((-webkit-backdrop-filter:blur(1px)) or (backdrop-filter:blur(1px))){
  .nav{background:rgba(27,27,58,.93);-webkit-backdrop-filter:blur(14px) saturate(140%);backdrop-filter:blur(14px) saturate(140%)}
}
.nav.is-scrolled{box-shadow:0 10px 30px -12px rgba(10,10,30,.55)}
.nav-in{padding-top:18px;padding-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:12px}

/* Pie */
.pie{background:#1B1B3A;color:#A8A8C0;font-size:15px;line-height:1.6}
.pie a{color:#E4E4EC;text-decoration:none}
.pie a:hover{color:#D4E157}
.pie-grid{display:grid;gap:40px 32px;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr) minmax(0,1fr);padding-top:64px;padding-bottom:48px}
.pie-logo{display:inline-flex;align-items:center;gap:10px}
.pie-logo img{height:30px;width:auto;display:block}
.pie-logo span{font-weight:600;font-size:14px;color:#D4E157;white-space:nowrap}
.pie-marca p{margin:16px 0 22px;max-width:380px}
.pie .pie-cta{display:inline-flex;align-items:center;gap:8px;border:1px solid #4B4B7A;border-radius:12px;padding:10px 16px;font-weight:600;color:#F5F5F0}
.pie .pie-cta:hover{border-color:#D4E157;color:#D4E157}
.pie-tit{margin:0 0 16px;font-size:13px;letter-spacing:2px;font-weight:700;color:#F5F5F0;text-transform:uppercase}
.pie ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
/* Enlaces a niveles que aún no se han abierto: con candado y sin clic hasta terminar el video. */
.pie a[aria-disabled="true"]{pointer-events:none;color:#8A8AA8}
.pie a[aria-disabled="true"]::before{content:"🔒";margin-right:8px;font-size:12px}
.pie-nota{margin:14px 0 0;font-size:13px;color:#8A8AA8}
/* padding-right: deja libre la esquina donde flota el botón de WhatsApp. */
.pie-base{border-top:1px solid #2E2E55;padding:22px 64px 28px 0;display:flex;justify-content:space-between;gap:6px 24px;flex-wrap:wrap;font-size:13px}
@media (max-width:860px){
  .pie-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
  .pie-marca{grid-column:1/-1}
}
@media (max-width:520px){
  .pie-grid{grid-template-columns:minmax(0,1fr);gap:36px;padding-top:48px;padding-bottom:40px}
}

/* Teléfono: por debajo de ~414 px el rótulo «Growth Partner» se montaba sobre «Escríbenos»
   y las cifras grandes se salían de la tarjeta del precio. */
@media (max-width:440px){
  .nav-in{padding-top:12px;padding-bottom:12px}
  .brand{flex-direction:column!important;align-items:flex-start!important;gap:4px!important}
  .brand-tag{margin-left:0!important;font-size:12px!important}
  /* «Inicia sesión» + «Escríbenos» junto al logo: botones más justos, y el logo no se encoge
     (si se encoge, se deforma). */
  .nav-in{gap:8px!important}
  .brand{flex-shrink:0}
  .brand img{height:26px!important}
  .nav-acciones{gap:2px!important}
  .nav-entrar{font-size:14px!important;padding:10px 8px!important}
  .nav-acciones .js-wa{font-size:14px!important;padding:9px 12px!important}
  .price-box{padding:28px 20px!important}
  .price-card{padding:22px 18px!important}
}
/* Teléfonos de 320 px (y plegables más estrechos): «Inicia sesión» + «Escríbenos» no caben junto al
   logo y la página se movía de lado. Márgenes de 16 px, logo y botones más justos y, si aun así no
   caben, bajan a una segunda línea en vez de salirse. */
@media (max-width:360px){
  .wrap{padding-left:16px;padding-right:16px}
  .nav-in{flex-wrap:wrap;row-gap:8px}
  .brand img{height:22px!important}
  .brand-tag{font-size:11px!important}
  .nav-entrar{padding:10px 6px!important}
  .nav-acciones .js-wa{padding:8px 10px!important}
}
/* Pantallas táctiles: los enlaces del pie medían 19 px de alto, difíciles de tocar con el dedo. */
@media (pointer:coarse){
  .pie ul{gap:0}
  .pie ul a{display:inline-block;padding:9px 0}
}
/* Quien pidió menos movimiento en su teléfono salta a cada sección sin desplazamiento animado. */
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  .registro-float{animation:none;transition:none}
}
</style>
</head>
<body>

<header id="nav" class="nav">
  <div class="wrap nav-in">
    <a href="#inicio" class="h brand" style="display:flex;align-items:center;gap:10px;text-decoration:none">
      <img src="{{ asset('assets/img/marca/logo-blockers.png') }}" alt="Blockers" style="height:30px;width:auto;display:block">
      <span class="brand-tag" style="font-weight:600;font-size:14px;color:#D4E157;margin-left:4px;white-space:nowrap">Growth Partner</span>
    </a>
    <div class="nav-acciones" style="display:flex;align-items:center;gap:6px">
      {{-- Para quien ya tiene cuenta: sin sesión lleva al login, con sesión directo al curso. --}}
      <a class="nav-entrar" href="{{ route('curso') }}" style="color:#C9C9D6;text-decoration:none;font-size:15px;font-weight:600;padding:10px 10px;white-space:nowrap">{{ auth()->check() ? 'Ir al curso' : 'Inicia sesión' }}</a>
      <a class="js-wa" href="#" target="_blank" rel="noopener" style="color:#F5F5F0;text-decoration:none;font-size:15px;font-weight:600;border:1px solid #4B4B7A;padding:10px 16px;border-radius:12px;white-space:nowrap">Escríbenos</a>
    </div>
  </div>
</header>

<!-- NIVEL 1: VIDEO -->
<section id="inicio" class="dark">
  <div style="max-width:960px;margin:0 auto;padding:64px 24px 80px;display:flex;flex-direction:column;align-items:center;gap:28px;text-align:center">
    <span style="border:1px solid #D4E157;color:#D4E157;border-radius:999px;padding:8px 16px;font-size:13px;letter-spacing:2px;font-weight:600">NIVEL 1 · MIRA ESTE VIDEO</span>
    <h1 class="h" style="margin:0;font-size:clamp(34px,5vw,60px);line-height:1.06;font-weight:800;letter-spacing:-1.5px">¿Te gustaría ganar de <span style="color:#D4E157">4 hasta 40 millones</span> de pesos al mes?</h1>
    <p style="margin:0;font-size:18px;color:#C9C9D6">≈ US$1.200 a US$12.000 al mes · vendiendo terrenos sin ser dueño de ninguno</p>

    {{-- El video principal es vertical (9:16). En el ordenador va centrado sobre un fondo negro a
         todo el ancho (.escenario-negro), para que no quede un hueco vacío a los lados; en el
         teléfono ocupa todo el ancho y el fondo no se ve. --}}
    <div style="width:100%;border-radius:22px;overflow:hidden;background:#2E2E55;border:1px solid #3D3D6B">
      <div class="escenario-negro">
      <div class="escenario-video" style="position:relative">
        <video id="v1" src="{{ asset('assets/video/video-principal.mp4') }}" poster="{{ asset('assets/img/posters/poster-video-principal.jpg') }}" controls playsinline preload="metadata" controlslist="nodownload noplaybackrate" disablepictureinpicture style="width:100%;height:100%;object-fit:cover;display:block;background:#000"></video>
        {{-- Etiqueta flotante sobre el video, por encima de los controles. pointer-events:none deja
             pasar los clics al video (play, pausa, volumen). --}}
        <img src="{{ asset('assets/img/avisos/aviso-whatsapp.webp') }}" alt="Nunca te pediremos dinero por WhatsApp. No caigas en estafas." width="1520" height="208" style="position:absolute;left:4%;bottom:max(12%,66px);width:min(92%,340px);height:auto;display:block;pointer-events:none">
      </div>
      </div>
      <div style="height:6px;background:#1B1B3A"><div id="bar" style="height:6px;background:#D4E157;width:0%"></div></div>
    </div>

    <div id="lockMsg" role="status" style="display:flex;align-items:center;gap:14px;background:#2E2E55;border:1px dashed #D4E157;border-radius:16px;padding:18px 22px;text-align:left">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#D4E157" stroke-width="2" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
      <div style="display:flex;flex-direction:column;gap:2px">
        <strong class="h" style="font-size:17px">Termina de ver el video para desbloquear el siguiente nivel</strong>
        <span style="font-size:14px;color:#C9C9D6">Ahí verás los proyectos, los casos de éxito y cómo empezar.</span>
      </div>
    </div>
    <a id="unlockMsg" href="#nivel2" class="btn hidden">¡Nivel 2 desbloqueado! Sigue bajando ↓</a>
    <p style="margin:0;font-size:13px;color:#A8A8C0">Visto: <span id="pct">0%</span> · No se puede adelantar el video.</p>
  </div>
</section>

<!-- AVANCE BLOQUEADO -->
<section id="locked">
  <div class="wrap grid" style="padding-top:64px;padding-bottom:96px;grid-template-columns:repeat(auto-fit,minmax(min(260px,100%),1fr))">
    <div style="background:#ECECE4;border:1px solid #DCDCD4;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:10px"><strong class="h" style="font-size:20px">🔒 Nivel 2 · Los proyectos</strong><span class="muted">Qué vas a vender y por qué se vende rápido.</span></div>
    <div style="background:#ECECE4;border:1px solid #DCDCD4;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:10px"><strong class="h" style="font-size:20px">🔒 Nivel 3 · Casos reales</strong><span class="muted">Gente del equipo contando cuánto gana hoy.</span></div>
    <div style="background:#ECECE4;border:1px solid #DCDCD4;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:10px"><strong class="h" style="font-size:20px">🔒 Nivel 4 · Cómo empezar</strong><span class="muted">Los pasos para arrancar como Growth Partner.</span></div>
  </div>
</section>

<div id="unlocked" class="hidden">

<!-- NIVEL 2: PROYECTOS -->
<section id="nivel2">
  <div class="wrap" style="padding-top:88px;padding-bottom:88px;display:flex;flex-direction:column;gap:36px">
    <div style="display:flex;flex-direction:column;gap:12px;max-width:760px">
      <span class="kicker" style="color:#1F7A78">NIVEL 2 · LO QUE VAS A VENDER</span>
      <h2 class="h" style="margin:0;font-size:clamp(30px,3.6vw,44px);line-height:1.1;font-weight:800">Terrenos económicos en Flandes, Tolima. Por eso se venden rápido.</h2>
      <p class="muted" style="margin:0;font-size:18px;line-height:1.6">Lotes desde 9 hasta 24 millones, con energía, acometida de agua, vías, portería y zonas sociales. El cliente separa con 500 mil pesos y financia a 12 o 15 meses.</p>
    </div>
    {{-- El video de Nicolás (antes el del nivel 1). Ocupa el mismo ancho que las tarjetas de abajo
         para que los bordes queden alineados. preload="none": no se descarga hasta que le dan play. --}}
    <div style="width:100%;border-radius:20px;overflow:hidden;background:#000;border:1px solid #DCDCD4;box-shadow:0 12px 32px rgba(27,27,58,.12)">
      <video src="{{ asset('assets/video/video-inicial.mp4') }}" poster="{{ asset('assets/img/posters/poster-video-inicial.jpg') }}" controls playsinline preload="none" controlslist="nodownload" style="width:100%;aspect-ratio:16/9;display:block;background:#000"></video>
    </div>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),1fr))">
      <div class="card" style="overflow:hidden">
        <img src="{{ asset('assets/img/proyectos/altos-de-kamala.jpg') }}" alt="Portería de Altos de Kamala" loading="lazy" style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block">
        <div style="padding:24px;display:flex;flex-direction:column;gap:12px">
          <h3 class="h" style="margin:0;font-size:22px">Altos de Kamala</h3>
          <p class="muted" style="margin:0">348 lotes · 99% vendido · ya hay casas en construcción</p>
          <div style="height:8px;border-radius:99px;background:#ECECE4"><div style="width:99%;height:8px;border-radius:99px;background:#1B1B3A"></div></div>
        </div>
      </div>
      <div class="card" style="overflow:hidden">
        <img src="{{ asset('assets/img/proyectos/altos-de-kamala-2.jpg') }}" alt="Entrada de Altos de Kamala 2" loading="lazy" style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block">
        <div style="padding:24px;display:flex;flex-direction:column;gap:12px">
          <h3 class="h" style="margin:0;font-size:22px">Altos de Kamala 2</h3>
          <p class="muted" style="margin:0">990 lotes · 60% vendido · obras avanzando</p>
          <div style="height:8px;border-radius:99px;background:#ECECE4"><div style="width:60%;height:8px;border-radius:99px;background:#1B1B3A"></div></div>
        </div>
      </div>
      <div class="card" style="overflow:hidden">
        <img src="{{ asset('assets/img/proyectos/la-cumbre.jpg') }}" alt="Render de la zona social de La Cumbre" loading="lazy" style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block">
        <div style="padding:24px;display:flex;flex-direction:column;gap:12px">
          <h3 class="h" style="margin:0;font-size:22px">La Cumbre</h3>
          <p class="muted" style="margin:0">400 lotes · 12% vendido · el que más inventario tiene (imagen: render)</p>
          <div style="height:8px;border-radius:99px;background:#ECECE4"><div style="width:12%;height:8px;border-radius:99px;background:#1B1B3A"></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- NIVEL 3: CASOS -->
<section id="casos" class="dark">
  <div class="wrap" style="padding-top:96px;padding-bottom:96px;display:flex;flex-direction:column;gap:56px">
    <div style="display:flex;flex-direction:column;gap:12px;max-width:780px">
      <span class="kicker" style="color:#D4E157">NIVEL 3 · CASOS REALES</span>
      <h2 class="h" style="margin:0;font-size:clamp(32px,4vw,50px);line-height:1.06;font-weight:800">No te lo contamos nosotros. Míralo tú mismo.</h2>
      <p style="margin:0;color:#C9C9D6;font-size:18px;line-height:1.6">Fotos, videos y comprobantes reales del equipo. Sin actores ni fotos de stock.</p>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:32px;background:#2E2E55;border-radius:26px;padding:clamp(20px,3vw,36px);align-items:center">
      <div style="flex:1 1 420px;min-width:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px">
        <img src="{{ asset('assets/img/casos/quinti-bmw-1.jpg') }}" alt="Quinti sentado sobre su BMW" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
        <img src="{{ asset('assets/img/casos/quinti-bmw-2.jpg') }}" alt="Quinti caminando junto a su BMW" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
      </div>
      <div style="flex:1 1 380px;min-width:0;display:flex;flex-direction:column;gap:20px">
        <span style="align-self:flex-start;background:#D4E157;color:#1B1B3A;border-radius:999px;padding:6px 14px;font-size:13px;font-weight:700">CASO DESTACADO</span>
        <h3 class="h" style="margin:0;font-size:clamp(28px,3.2vw,40px);line-height:1.12">Quinti: 5 meses vendiendo terrenos. Hoy maneja su propio BMW.</h3>
        <p style="margin:0;font-size:18px;line-height:1.6;color:#E4E4EC">Entró al equipo como Growth Partner, aprendió el proceso y empezó a cerrar ventas por WhatsApp. Con sus comisiones se compró el carro.</p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <div style="flex:1 1 140px;background:#1B1B3A;border-radius:14px;padding:16px"><span style="font-size:13px;color:#A8A8C0">TIEMPO</span><div class="h" style="font-weight:800;font-size:26px;margin-top:4px">5 meses</div></div>
          <div style="flex:1 1 140px;background:#1B1B3A;border-radius:14px;padding:16px"><span style="font-size:13px;color:#A8A8C0">RESULTADO</span><div class="h" style="font-weight:800;font-size:26px;margin-top:4px;color:#D4E157">Su BMW</div></div>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-wrap:wrap;gap:32px;align-items:center">
      <div style="flex:0 1 300px;min-width:0;margin:0 auto">
        <video src="{{ asset('assets/video/quinti.mp4') }}" poster="{{ asset('assets/img/posters/poster-video-quinti.jpg') }}" controls playsinline preload="none" style="width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:22px;display:block;background:#000"></video>
        <p style="margin:10px 0 0;font-size:14px;color:#C9C9D6;text-align:center">Quinti en la sala de ventas de Altos de Kamala</p>
      </div>
      <div style="flex:1 1 520px;min-width:0;display:flex;flex-direction:column;gap:18px">
        <h3 class="h" style="margin:0;font-size:26px">Cuánto ganan hoy al mes nuestros Growth Partners</h3>
        <div style="display:flex;flex-direction:column;gap:6px">
          <span style="color:#C9C9D6">El que menos gana</span>
          <div style="display:flex;align-items:center;gap:14px"><div style="flex:1 1 auto;height:40px;background:#2E2E55;border-radius:12px"><div style="width:10%;min-width:56px;height:40px;background:#2E9E9B;border-radius:12px"></div></div><strong class="h" style="font-size:18px">4 M</strong></div>
          <span style="font-size:13px;color:#A8A8C0">≈ US$1.200 al mes</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px">
          <span style="color:#C9C9D6">Varios chicos, en 0 a 5 meses</span>
          <div style="display:flex;align-items:center;gap:14px"><div style="flex:1 1 auto;height:40px;background:#2E2E55;border-radius:12px"><div style="width:25%;height:40px;background:#2E9E9B;border-radius:12px"></div></div><strong class="h" style="font-size:18px">8–10 M</strong></div>
          <span style="font-size:13px;color:#A8A8C0">≈ US$2.400–3.000 al mes</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px">
          <span style="color:#C9C9D6">Los que más venden</span>
          <div style="display:flex;align-items:center;gap:14px"><div style="flex:1 1 auto;height:40px;background:#2E2E55;border-radius:12px"><div style="width:100%;height:40px;background:#D4E157;border-radius:12px"></div></div><strong class="h" style="font-size:18px">30–40 M+</strong></div>
          <span style="font-size:13px;color:#A8A8C0">≈ US$9.000–12.000 al mes</span>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
      <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
        <h3 class="h" style="margin:0;font-size:26px">Pruebas, no promesas: transferencias reales</h3>
        <span style="font-size:14px;color:#A8A8C0">Datos personales difuminados</span>
      </div>
      <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(160px,100%),1fr));gap:14px">
        <img src="{{ asset('assets/img/comprobantes/comprobante-1.jpg') }}" alt="Comprobante de transferencia por 3.365.000 pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
        <img src="{{ asset('assets/img/comprobantes/comprobante-2.jpg') }}" alt="Comprobante de transferencia por 4.000.000 de pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
        <img src="{{ asset('assets/img/comprobantes/comprobante-3.jpg') }}" alt="Comprobante de transferencia por 2.500.000 pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
        <img src="{{ asset('assets/img/comprobantes/comprobante-4.jpg') }}" alt="Comprobante de transferencia por 2.000.000 de pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
        <img src="{{ asset('assets/img/comprobantes/comprobante-5.jpg') }}" alt="Comprobante de transferencia por 1.500.000 pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
        <img src="{{ asset('assets/img/comprobantes/comprobante-6.jpg') }}" alt="Comprobante de transferencia por 1.375.000 pesos" loading="lazy" style="width:100%;aspect-ratio:9/16;object-fit:cover;object-position:top;border-radius:14px;display:block;background:#F5F5F0">
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px">
      <h3 class="h" style="margin:0;font-size:26px">A dónde te puede llevar este modelo</h3>
      <p style="margin:0;color:#C9C9D6;font-size:17px;line-height:1.6;max-width:760px">Nicolás quebró más de 20 empresas antes de encontrar la venta de terrenos. Hoy viaja por el mundo y vende desde donde esté.</p>
      <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(220px,100%),1fr));gap:14px">
        <img src="{{ asset('assets/img/casos/nicolas-roma.jpg') }}" alt="Nicolás frente al Coliseo de Roma" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
        <img src="{{ asset('assets/img/casos/blockers-nieve.jpg') }}" alt="La palabra Blockers escrita en la nieve" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
        <img src="{{ asset('assets/img/casos/nicolas-disney.jpg') }}" alt="Nicolás frente al castillo de Disneyland" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
        <img src="{{ asset('assets/img/casos/casa-carros.jpg') }}" alt="Casa y carros de alta gama" loading="lazy" style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:18px;display:block">
      </div>
      <p style="margin:0;font-size:13px;color:#A8A8C0">No prometemos ganancias: tus resultados dependen de tu trabajo. Estos son casos reales del equipo.</p>
    </div>
  </div>
</section>

<!-- NIVEL 4: CÓMO EMPEZAR -->
<section id="empezar">
  <div class="wrap" style="padding-top:88px;padding-bottom:88px;display:flex;flex-direction:column;gap:36px">
    <div style="display:flex;flex-direction:column;gap:12px;max-width:720px">
      <span class="kicker" style="color:#1F7A78">NIVEL 4 · CÓMO EMPEZAR</span>
      <h2 class="h" style="margin:0;font-size:clamp(30px,3.6vw,44px);line-height:1.1;font-weight:800">No tienes que grabar ni saber de anuncios. Solo vender.</h2>
    </div>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr))">
      <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:12px"><span class="h" style="width:44px;height:44px;border-radius:12px;background:#1B1B3A;color:#D4E157;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px">1</span><h3 class="h" style="margin:0;font-size:21px">Te capacitas</h3><p class="muted" style="margin:0;line-height:1.55">Videos de un minuto: terrenos, financiación, escrituras, WhatsApp y cierre.</p></div>
      <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:12px"><span class="h" style="width:44px;height:44px;border-radius:12px;background:#1B1B3A;color:#D4E157;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px">2</span><h3 class="h" style="margin:0;font-size:21px">Activamos tus anuncios</h3><p class="muted" style="margin:0;line-height:1.55">Facebook y TikTok, con videos y material que ya están vendiendo.</p></div>
      <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:12px"><span class="h" style="width:44px;height:44px;border-radius:12px;background:#1B1B3A;color:#D4E157;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px">3</span><h3 class="h" style="margin:0;font-size:21px">Respondes por WhatsApp</h3><p class="muted" style="margin:0;line-height:1.55">Resumen del proyecto, plano de lotes, visita y apartado. Desde donde estés.</p></div>
      <div class="card" style="padding:28px;display:flex;flex-direction:column;gap:12px"><span class="h" style="width:44px;height:44px;border-radius:12px;background:#1B1B3A;color:#D4E157;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px">4</span><h3 class="h" style="margin:0;font-size:21px">Cobras tu comisión</h3><p class="muted" style="margin:0;line-height:1.55">De 1 a 2 millones por terreno. Te pagamos el 100%, de contado o a crédito, cuando el contrato queda autenticado.</p></div>
    </div>
  </div>
</section>

<!-- PRECIO -->
<section id="precio">
  <div class="wrap" style="padding-bottom:88px">
    <div class="dark price-box" style="border-radius:28px;padding:clamp(32px,5vw,64px);display:flex;flex-wrap:wrap;gap:48px;align-items:center">
      <div style="flex:1 1 420px;min-width:0;display:flex;flex-direction:column;gap:16px">
        <span class="kicker" style="color:#D4E157">INVERSIÓN</span>
        <div class="h" style="font-size:clamp(52px,7vw,84px);font-weight:800;line-height:1;color:#D4E157">Gratis</div>
        <p style="margin:0;color:#C9C9D6">$0 COP · sin costo de inscripción</p>
        <p style="margin:0;font-size:18px;line-height:1.6;color:#E4E4EC">El curso es totalmente gratis. No tienes que pagar nada para empezar: te registras, te capacitas y empiezas a vender.</p>
        <p style="margin:0;font-size:14px;color:#A8A8C0">No es multinivel: es un gana-gana. Si tú vendes, nosotros ganamos y te pagamos muy bien.</p>
      </div>
      <div class="price-card" style="flex:1 1 340px;min-width:0;background:#2E2E55;border-radius:20px;padding:28px;display:flex;flex-direction:column;gap:14px">
        <div style="display:flex;justify-content:space-between;gap:12px"><span style="color:#C9C9D6">Inscripción al curso</span><strong>Gratis</strong></div>
        <div style="height:1px;background:#3D3D6B"></div>
        <div style="display:flex;justify-content:space-between;gap:12px"><span>Para empezar</span><strong class="h" style="font-size:22px;color:#D4E157">$0</strong></div>
        <a class="btn js-wa" href="#" target="_blank" rel="noopener" style="margin-top:8px">Quiero ser Growth Partner →</a>
        <span style="font-size:13px;color:#A8A8C0;text-align:center">Te escribimos por WhatsApp para inscribirte</span>

        {{-- Con la cuenta ya se ve la primera clase; el resto, cuando el administrador activa el acceso. --}}
        <div class="cuenta-venta">
          @auth
            <p class="cuenta-titulo">Ya tienes tu cuenta</p>
            <a class="btn-cuenta" href="{{ route('curso') }}">Ir al curso →</a>
          @else
            <p class="cuenta-titulo">Crea tu cuenta gratis y mira la primera clase del curso</p>
            @if (\App\Http\Controllers\GoogleController::activo())
              <a class="btn-google" href="{{ route('google') }}">@include('auth.partials.logo-google') Regístrate con Google</a>
            @endif
            <a class="btn-cuenta" href="{{ route('registro') }}">Regístrate con tus datos</a>
            <p class="cuenta-pie">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq">
  <div style="max-width:860px;margin:0 auto;padding:0 24px 96px;display:flex;flex-direction:column;gap:14px">
    <h2 class="h" style="margin:0 0 12px;font-size:clamp(28px,3.2vw,40px);font-weight:800">Preguntas frecuentes</h2>
    <details class="card" style="border-radius:14px;padding:20px 22px"><summary class="h" style="font-weight:700;font-size:18px;cursor:pointer">¿Es un multinivel?</summary><p class="muted" style="margin:12px 0 0;line-height:1.6">No. Ganas por cada terreno que vendes, no por meter gente.</p></details>
    <details class="card" style="border-radius:14px;padding:20px 22px"><summary class="h" style="font-weight:700;font-size:18px;cursor:pointer">¿Tengo que vivir en Girardot o Flandes?</summary><p class="muted" style="margin:12px 0 0;line-height:1.6">No. Las visitas al proyecto las hacen asesores con experiencia. Tú vendes por WhatsApp desde cualquier lugar.</p></details>
    <details class="card" style="border-radius:14px;padding:20px 22px"><summary class="h" style="font-weight:700;font-size:18px;cursor:pointer">¿Tengo que grabar videos o saber de anuncios?</summary><p class="muted" style="margin:12px 0 0;line-height:1.6">No. Te entregamos el material que ya funciona y activamos tus anuncios en Facebook y TikTok. Si quieres, también aprendes a manejarlos tú mismo.</p></details>
    <details class="card" style="border-radius:14px;padding:20px 22px"><summary class="h" style="font-weight:700;font-size:18px;cursor:pointer">¿Cuándo me pagan la comisión?</summary><p class="muted" style="margin:12px 0 0;line-height:1.6">Te pagamos el 100% de la comisión, sea venta de contado o a crédito, cuando el contrato queda autenticado por el representante legal de la constructora y por el cliente.</p></details>
  </div>
</section>

</div><!-- /unlocked -->

<footer class="pie">
  <div class="wrap">
    <div class="pie-grid">
      <div class="pie-marca">
        <a href="#inicio" class="h pie-logo">
          <img src="{{ asset('assets/img/marca/logo-blockers.png') }}" alt="Blockers">
          <span>Growth Partner</span>
        </a>
        <p>Vende terrenos económicos de alta rotación en Flandes, Tolima, sin ser dueño de ninguno. Te capacitamos, activamos tus anuncios y tú cierras la venta por WhatsApp.</p>
        <a class="h pie-cta js-wa" href="#" target="_blank" rel="noopener">Escríbenos por WhatsApp →</a>
      </div>

      {{-- Los niveles 2 en adelante están ocultos hasta terminar el video: sus enlaces salen con
           candado (aria-disabled) y el script los abre en unlock(). --}}
      <nav aria-label="Secciones de la página">
        <h2 class="h pie-tit">El recorrido</h2>
        <ul>
          <li><a href="#inicio">Nivel 1 · El video</a></li>
          <li><a class="js-nivel" href="#nivel2" aria-disabled="true" tabindex="-1">Nivel 2 · Los proyectos</a></li>
          <li><a class="js-nivel" href="#casos" aria-disabled="true" tabindex="-1">Nivel 3 · Casos reales</a></li>
          <li><a class="js-nivel" href="#empezar" aria-disabled="true" tabindex="-1">Nivel 4 · Cómo empezar</a></li>
          <li><a class="js-nivel" href="#precio" aria-disabled="true" tabindex="-1">Inversión</a></li>
          <li><a class="js-nivel" href="#faq" aria-disabled="true" tabindex="-1">Preguntas frecuentes</a></li>
        </ul>
        <p id="pieNota" class="pie-nota">Termina el video para abrir los niveles.</p>
      </nav>

      <div>
        <h2 class="h pie-tit">Contacto</h2>
        <ul>
          <li><a class="js-wa" href="#" target="_blank" rel="noopener">WhatsApp · <span class="js-wa-num">escríbenos</span></a></li>
          <li><a href="https://blockersgroup.com" target="_blank" rel="noopener">blockersgroup.com</a></li>
          <li><a href="{{ route('curso') }}">Entrar al curso</a></li>
        </ul>
        <p class="pie-nota">Proyectos en Flandes, Tolima · Colombia</p>
      </div>
    </div>

    <div class="pie-base">
      <span>© {{ date('Y') }} Blockers Group · Growth Partner Inmobiliario</span>
      <span>No es multinivel. No prometemos ganancias: tus resultados dependen de tu trabajo.</span>
    </div>
  </div>
</footer>

@guest
  <a class="registro-float" href="{{ route('registro') }}">
    <span class="registro-icono" aria-hidden="true"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
    Regístrate ahora
  </a>
@endguest
<a class="wa-float js-wa" href="#" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
  <svg width="30" height="30" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .1-1.3c0-.1-.2-.2-.4-.3z"/></svg>
</a>

<script>
/* ===== CONFIGURACIÓN: cambia solo estas dos líneas ===== */
var WHATSAPP = "573224235467"; // número con indicativo, sin + ni espacios. Ej: 573001234567
var MENSAJE  = "Hola, vi el video de Growth Partner Inmobiliario y quiero más información.";
/* ======================================================= */

(function () {
  var link = "https://wa.me/" + WHATSAPP + "?text=" + encodeURIComponent(MENSAJE);
  document.querySelectorAll(".js-wa").forEach(function (a) { a.href = link; });

  // El número que se ve en el pie sale de WHATSAPP, así solo hay que cambiarlo arriba.
  var num = /^57\d{10}$/.test(WHATSAPP)
    ? "+57 " + WHATSAPP.slice(2, 5) + " " + WHATSAPP.slice(5, 8) + " " + WHATSAPP.slice(8)
    : "+" + WHATSAPP;
  document.querySelectorAll(".js-wa-num").forEach(function (el) { el.textContent = num; });

  // La barra de arriba gana sombra en cuanto la página baja.
  var nav = document.getElementById("nav");
  function sombra() { nav.classList.toggle("is-scrolled", window.scrollY > 4); }
  window.addEventListener("scroll", sombra, { passive: true });
  sombra();

  // Al saltar a una sección, la barra no tapa su título: el margen es el alto real de la barra,
  // que en teléfonos de 320 px ocupa dos líneas. Se recalcula cuando la barra puede cambiar de
  // alto: al girar el teléfono y cuando termina de cargar la tipografía.
  function margenSaltos() { document.documentElement.style.scrollPaddingTop = (nav.offsetHeight + 4) + "px"; }
  margenSaltos();
  window.addEventListener("resize", margenSaltos);
  window.addEventListener("load", margenSaltos);
  if (document.fonts) document.fonts.ready.then(margenSaltos);

  // «Regístrate ahora» se aparta mientras se ve el bloque de crear cuenta del precio, y mientras
  // la persona baja leyendo (para no tapar el contenido); al subir un poco, vuelve.
  var registro = document.querySelector(".registro-float");
  var bloqueCuenta = document.querySelector(".cuenta-venta");
  if (registro && bloqueCuenta && "IntersectionObserver" in window) {
    new IntersectionObserver(function (vistos) {
      registro.classList.toggle("oculta", vistos[0].isIntersecting);
    }).observe(bloqueCuenta);
  }
  if (registro) {
    var antes = window.scrollY;
    window.addEventListener("scroll", function () {
      var ahora = window.scrollY;
      if (Math.abs(ahora - antes) < 12) return;
      registro.classList.toggle("escondida", ahora > antes && ahora > 240);
      antes = ahora;
    }, { passive: true });
  }

  var KEY = "gp_video_visto";
  var v = document.getElementById("v1");
  var bar = document.getElementById("bar");
  var pctEl = document.getElementById("pct");
  var maxT = 0, done = false;

  function setPct(p) { bar.style.width = p + "%"; pctEl.textContent = p + "%"; }
  // remember: solo se guarda «visto» cuando de verdad se vio. Si se abre porque el video
  // falló, la próxima visita vuelve a pedirlo (el día que el video esté, se verá).
  function unlock(remember) {
    if (done) return;
    done = true; setPct(100);
    document.getElementById("lockMsg").classList.add("hidden");
    document.getElementById("unlockMsg").classList.remove("hidden");
    document.getElementById("locked").classList.add("hidden");
    document.getElementById("unlocked").classList.remove("hidden");
    document.querySelectorAll(".js-nivel").forEach(function (a) {
      a.removeAttribute("aria-disabled");
      a.removeAttribute("tabindex");
    });
    document.getElementById("pieNota").classList.add("hidden");
    if (remember) { try { localStorage.setItem(KEY, "1"); } catch (e) {} }
  }

  try { if (localStorage.getItem(KEY) === "1") unlock(false); } catch (e) {}

  v.addEventListener("timeupdate", function () {
    if (v.currentTime <= maxT + 1.5) maxT = Math.max(maxT, v.currentTime);
    if (!v.duration) return;
    var p = Math.min(100, Math.floor(maxT / v.duration * 100));
    if (!done) setPct(p);
    if (p >= 98) unlock(true);
  });
  v.addEventListener("seeking", function () {
    if (!done && v.currentTime > maxT + 1.5) v.currentTime = maxT;
  });
  v.addEventListener("ended", function () { unlock(true); });
  // Si el video no carga, no dejamos la página bloqueada para siempre.
  // Ojo: NO mirar networkState === 3 aquí. Todo video recién creado vale 3 («sin fuente»)
  // un instante mientras empieza a cargar, y eso desbloqueaba la página en cada primera visita.
  v.addEventListener("error", function () { unlock(false); });
  if (v.error) unlock(false);
})();
</script>
</body>
</html>
