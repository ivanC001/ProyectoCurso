<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo', 'Curso Growth Partner') · Blockers</title>
<meta name="robots" content="noindex">
<link rel="icon" href="{{ asset('assets/img/marca/logo-blockers.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap">
<style>
:root{--bg:#14142B;--panel:#1B1B3A;--panel2:#24244A;--line:#2E2E55;--line2:#4B4B7A;--text:#F5F5F0;--muted:#A8A8C0;--lime:#D4E157;--teal:#2E9E9B;--rojo:#FF8A80}
*{box-sizing:border-box}
/* Sin esto, cualquier regla con display le gana al atributo hidden. */
[hidden]{display:none!important}
body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,system-ui,sans-serif;-webkit-font-smoothing:antialiased;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column}
.h{font-family:'Plus Jakarta Sans',Inter,sans-serif}
a{color:inherit}
button,input{font:inherit;color:inherit}

header.sitio{background:var(--panel);border-bottom:1px solid var(--line)}
.top{max-width:1280px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;min-width:0}
.brand img{height:26px;width:auto;display:block}
.brand span{font-weight:600;font-size:14px;color:var(--lime);white-space:nowrap}
.acciones{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.acciones form{margin:0}
.ext{display:inline-block;background:none;cursor:pointer;text-decoration:none;font-size:14px;font-weight:600;border:1px solid var(--line2);padding:8px 14px;border-radius:10px;white-space:nowrap}
.ext:hover,.ext[aria-current="page"]{border-color:var(--lime);color:var(--lime)}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--panel2);border:1px solid var(--line);border-radius:12px;padding:11px 16px;font-weight:600;font-size:15px;cursor:pointer;text-decoration:none;white-space:nowrap}
.btn:hover:not(:disabled){border-color:var(--lime)}
.btn.primary{background:var(--lime);border-color:var(--lime);color:#1B1B3A}
.btn.primary:hover{filter:brightness(1.06)}
.btn.peligro:hover{border-color:var(--rojo);color:var(--rojo)}
.btn.chico{padding:7px 12px;font-size:14px;border-radius:10px}
.btn:disabled{opacity:.35;cursor:not-allowed}
.btn:focus-visible,.ext:focus-visible,.item:focus-visible,a:focus-visible,input:focus-visible,.switch:focus-visible{outline:2px solid var(--lime);outline-offset:2px}

/* Formularios */
.form{display:flex;flex-direction:column;gap:18px}
.campo{display:flex;flex-direction:column;gap:7px}
.campo label{font-size:14px;font-weight:600}
.campo input{width:100%;background:var(--bg);border:1px solid var(--line2);border-radius:12px;padding:12px 14px;font-size:16px;color:var(--text)}
.campo input:focus{border-color:var(--lime);outline:none}
.campo input[aria-invalid="true"]{border-color:var(--rojo)}
.ayuda{margin:0;font-size:13px;color:var(--muted);line-height:1.45}
.error{margin:0;font-size:14px;color:var(--rojo)}
.check{display:flex;gap:10px;align-items:flex-start;font-size:15px;line-height:1.4;cursor:pointer}
.check input{width:18px;height:18px;margin:1px 0 0;accent-color:var(--lime);flex:0 0 auto}
.check small{display:block;color:var(--muted);font-size:13px;margin-top:2px}
.check.off{cursor:not-allowed;opacity:.6}

.aviso{border-radius:12px;padding:12px 16px;font-size:15px;line-height:1.45;border:1px solid}
.aviso.ok{background:rgba(46,158,155,.14);border-color:var(--teal)}
.aviso.mal{background:rgba(255,138,128,.1);border-color:var(--rojo)}

/* Registro y login: Google, el separador «o» y los enlaces de ayuda */
.btn.google{background:#fff;border-color:#fff;color:#1F1F1F;gap:12px}
.btn.google:hover{filter:brightness(.96);border-color:#fff}
.btn.google svg{flex:0 0 auto}
.separador{display:flex;align-items:center;gap:12px;color:var(--muted);font-size:13px}
.separador::before,.separador::after{content:"";flex:1 1 auto;height:1px;background:var(--line)}
.fila-label{display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap}
.fila-label a{font-size:13px;color:var(--lime);text-decoration:none}
.fila-label a:hover{text-decoration:underline}

/* Páginas centradas: login y avisos */
.centro{flex:1 0 auto;display:flex;align-items:center;justify-content:center;padding:40px 16px}
.tarjeta{width:100%;max-width:420px;background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:32px 28px;display:flex;flex-direction:column;gap:22px}
.tarjeta h1{margin:0;font-size:26px;line-height:1.2;font-weight:800;letter-spacing:-.3px}
.sub{margin:6px 0 0;color:var(--muted);font-size:15px;line-height:1.5}
.pie{margin:0;font-size:14px;color:var(--muted);text-align:center}
.pie a{color:var(--lime)}

@media (max-width:480px){
  .top{padding:12px 16px}
  .brand span{font-size:12px}
  .tarjeta{padding:26px 20px}
}
/* Pantallas táctiles: botones y enlaces de al menos ~40 px de alto para tocarlos sin fallar. */
@media (pointer:coarse){
  .ext{padding:11px 14px}
  .btn.chico{min-height:40px}
  .fila-label a{display:inline-block;padding:10px 0}
}
</style>
@stack('estilos')
</head>
<body>

<header class="sitio">
  <div class="top">
    <a class="brand h" href="{{ auth()->check() ? route('curso') : route('venta') }}">
      <img src="{{ asset('assets/img/marca/logo-blockers.png') }}" alt="Blockers">
      <span>Growth Partner</span>
    </a>
    <nav class="acciones" aria-label="Menú">
      @auth
        @can('administrar')
          <a class="ext" href="{{ route('curso') }}" @if (request()->routeIs('curso')) aria-current="page" @endif>Curso</a>
          <a class="ext" href="{{ route('admin.usuarios.index') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Panel</a>
        @else
          <a class="ext" href="{{ route('venta') }}">Página de venta</a>
        @endcan
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="ext" type="submit">Salir</button>
        </form>
      @else
        <a class="ext" href="{{ route('venta') }}">Página de venta</a>
      @endauth
    </nav>
  </div>
</header>

@yield('contenido')

<script>
// Formularios con data-enviando: un segundo clic mientras el servidor responde los mandaría otra
// vez (al registrarse, eso daba «ya hay una cuenta con ese correo» o «demasiados intentos»).
document.querySelectorAll("form[data-enviando]").forEach(function (f) {
  var boton = f.querySelector('button[type="submit"]');
  var texto = boton ? boton.textContent : "";
  f.addEventListener("submit", function (e) {
    if (f.dataset.enviado) { e.preventDefault(); return; }
    f.dataset.enviado = "1";
    if (boton) { boton.textContent = f.dataset.enviando; boton.setAttribute("aria-disabled", "true"); boton.style.opacity = ".7"; }
  });
  // Al volver con «Atrás», el navegador puede mostrar la página tal como quedó: se reactiva.
  window.addEventListener("pageshow", function () {
    delete f.dataset.enviado;
    if (boton) { boton.textContent = texto; boton.removeAttribute("aria-disabled"); boton.style.opacity = ""; }
  });
});
</script>
@stack('scripts')
</body>
</html>
