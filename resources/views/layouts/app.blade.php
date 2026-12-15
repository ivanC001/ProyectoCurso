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
<script>
// Modo claro u oscuro antes de pintar nada (si no, la página parpadea en el otro). Manda lo que la
// persona eligió con el botón; si nunca eligió, lo que use su teléfono u ordenador.
(function () {
  var tema = null;
  try { tema = localStorage.getItem("tema"); } catch (e) {}
  if (tema !== "light" && tema !== "dark") {
    tema = window.matchMedia && window.matchMedia("(prefers-color-scheme: light)").matches ? "light" : "dark";
  }
  document.documentElement.setAttribute("data-theme", tema);
})();
</script>
<style>
/* --lime es el amarillo de la marca para fondos (botones, barras); --acento es el mismo color
   cuando va como texto o borde, más oscuro en modo claro para que se lea sobre blanco. */
:root{--bg:#14142B;--panel:#1B1B3A;--panel2:#24244A;--line:#2E2E55;--line2:#4B4B7A;--text:#F5F5F0;--muted:#A8A8C0;--lime:#D4E157;--acento:#D4E157;--teal:#2E9E9B;--rojo:#FF8A80;--sombra:0 12px 32px rgba(0,0,0,.45);color-scheme:dark}
:root[data-theme="light"]{--bg:#F4F4EF;--panel:#FFFFFF;--panel2:#EEEEE6;--line:#E0E0D7;--line2:#C6C6BB;--text:#1B1B3A;--muted:#5C5C78;--acento:#5E6B00;--teal:#217A77;--rojo:#C62828;--sombra:0 12px 32px rgba(27,27,58,.16);color-scheme:light}
*{box-sizing:border-box}
/* Sin esto, cualquier regla con display le gana al atributo hidden. */
[hidden]{display:none!important}
body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,system-ui,sans-serif;-webkit-font-smoothing:antialiased;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column}
.h{font-family:'Plus Jakarta Sans',Inter,sans-serif}
a{color:inherit}
button,input,select,textarea{font:inherit;color:inherit}

/* La barra de arriba es oscura en los dos modos: el logo amarillo no se lee sobre blanco. */
header.sitio{--panel:#1B1B3A;--panel2:#24244A;--line:#2E2E55;--line2:#4B4B7A;--text:#F5F5F0;--muted:#A8A8C0;--acento:#D4E157;--sombra:0 12px 32px rgba(0,0,0,.45);color-scheme:dark;background:var(--panel);color:var(--text);border-bottom:1px solid var(--line);position:relative;z-index:30}
.top{max-width:1280px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;min-width:0}
.brand img{height:26px;width:auto;display:block}
.brand span{font-weight:600;font-size:14px;color:var(--acento);white-space:nowrap}
.acciones{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.acciones form{margin:0}
.ext{display:inline-block;background:none;cursor:pointer;text-decoration:none;font-size:14px;font-weight:600;border:1px solid var(--line2);padding:8px 14px;border-radius:10px;white-space:nowrap}
.ext:hover,.ext[aria-current="page"]{border-color:var(--acento);color:var(--acento)}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--panel2);border:1px solid var(--line);border-radius:12px;padding:11px 16px;font-weight:600;font-size:15px;cursor:pointer;text-decoration:none;white-space:nowrap}
.btn:hover:not(:disabled){border-color:var(--acento)}
.btn.primary{background:var(--lime);border-color:var(--lime);color:#1B1B3A}
.btn.primary:hover{filter:brightness(1.06)}
.btn.peligro:hover{border-color:var(--rojo);color:var(--rojo)}
.btn.chico{padding:7px 12px;font-size:14px;border-radius:10px}
.btn:disabled{opacity:.35;cursor:not-allowed}
.btn:focus-visible,.ext:focus-visible,.item:focus-visible,a:focus-visible,input:focus-visible,.switch:focus-visible{outline:2px solid var(--acento);outline-offset:2px}

/* Formularios */
.form{display:flex;flex-direction:column;gap:18px}
.campo{display:flex;flex-direction:column;gap:7px}
.campo label{font-size:14px;font-weight:600}
.campo input{width:100%;background:var(--bg);border:1px solid var(--line2);border-radius:12px;padding:12px 14px;font-size:16px;color:var(--text)}
.campo input:focus{border-color:var(--acento);outline:none}
.campo input[aria-invalid="true"]{border-color:var(--rojo)}
/* Listas desplegables (tipo de documento) y campos de dos en dos: Mi perfil y Completa tus datos */
.dos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.campo select{width:100%;background:var(--bg);border:1px solid var(--line2);border-radius:12px;padding:12px 14px;font-size:16px;color:var(--text);appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23888' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;padding-right:40px}
.campo select:focus{border-color:var(--acento);outline:none}
.campo select[aria-invalid="true"]{border-color:var(--rojo)}
.campo input:disabled{opacity:.65;cursor:not-allowed}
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
.fila-label a{font-size:13px;color:var(--acento);text-decoration:none}
.fila-label a:hover{text-decoration:underline}

/* Páginas centradas: login y avisos */
.centro{flex:1 0 auto;display:flex;align-items:center;justify-content:center;padding:40px 16px}
.tarjeta{width:100%;max-width:420px;background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:32px 28px;display:flex;flex-direction:column;gap:22px}
.tarjeta h1{margin:0;font-size:26px;line-height:1.2;font-weight:800;letter-spacing:-.3px}
.sub{margin:6px 0 0;color:var(--muted);font-size:15px;line-height:1.5}
.pie{margin:0;font-size:14px;color:var(--muted);text-align:center}
.pie a{color:var(--acento)}

/* Botón de modo claro / oscuro: enseña el modo al que cambia */
.tema{display:inline-grid;place-items:center;width:38px;height:38px;padding:0;background:none;border:1px solid var(--line2);border-radius:10px;cursor:pointer;color:var(--text)}
.tema:hover{border-color:var(--acento);color:var(--acento)}
.tema .sol{display:none}
:root[data-theme="dark"] .tema .sol{display:block}
:root[data-theme="dark"] .tema .luna{display:none}

/* La foto (o las iniciales) de la persona */
.avatar{position:relative;flex:0 0 auto;display:inline-grid;place-items:center;width:var(--tam);height:var(--tam);border-radius:50%;overflow:hidden;background:var(--lime);color:#1B1B3A;font-family:'Plus Jakarta Sans',Inter,sans-serif;font-weight:800;font-size:calc(var(--tam) * .4);line-height:1}
.avatar img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}

/* Menú del perfil */
.perfil-menu{position:relative}
.perfil-boton{display:inline-flex;align-items:center;gap:8px;background:none;border:1px solid var(--line2);border-radius:999px;padding:3px 10px 3px 3px;cursor:pointer;color:var(--text);font-size:14px;font-weight:600}
.perfil-boton:hover,.perfil-boton[aria-expanded="true"]{border-color:var(--acento)}
.perfil-boton:focus-visible,.tema:focus-visible,.perfil-lista a:focus-visible,.perfil-lista button:focus-visible{outline:2px solid var(--acento);outline-offset:2px}
.perfil-nombre{max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.perfil-boton svg{color:var(--muted);transition:transform .15s ease}
.perfil-boton[aria-expanded="true"] svg{transform:rotate(180deg)}
.perfil-lista{position:absolute;right:0;top:calc(100% + 8px);z-index:60;min-width:250px;max-width:calc(100vw - 32px);background:var(--panel);border:1px solid var(--line);border-radius:14px;box-shadow:var(--sombra);padding:6px}
.perfil-quien{display:flex;align-items:center;gap:12px;padding:10px 10px 12px;border-bottom:1px solid var(--line);margin-bottom:6px}
.perfil-quien>div{min-width:0}
.perfil-quien>div>strong{display:block;font-size:15px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.perfil-quien>div>span{display:block;font-size:13px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.perfil-lista a,.perfil-lista button{display:flex;align-items:center;gap:10px;width:100%;padding:10px;border-radius:9px;background:none;border:0;text-align:left;text-decoration:none;font-size:15px;cursor:pointer;color:var(--text)}
.perfil-lista a:hover,.perfil-lista button:hover{background:var(--panel2)}
.perfil-lista svg{flex:0 0 auto;color:var(--muted)}
.perfil-lista form{margin:6px 0 0;padding-top:6px;border-top:1px solid var(--line)}
.perfil-pendiente{margin-left:auto;width:8px;height:8px;border-radius:50%;background:var(--lime)}

@media (max-width:560px){
  .dos{grid-template-columns:minmax(0,1fr)}
}
@media (max-width:480px){
  .top{padding:12px 16px}
  .brand span{font-size:12px}
  .tarjeta{padding:26px 20px}
  .perfil-nombre{display:none}
}
/* Pantallas táctiles: botones y enlaces de al menos ~40 px de alto para tocarlos sin fallar. */
@media (pointer:coarse){
  .ext{padding:11px 14px}
  .tema{width:42px;height:42px}
  .perfil-boton{padding:4px 12px 4px 4px}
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
      @else
        <a class="ext" href="{{ route('venta') }}">Página de venta</a>
      @endauth

      <button id="tema" class="tema" type="button" aria-label="Cambiar a modo claro" title="Cambiar a modo claro">
        <svg class="sol" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="luna" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>

      @auth
        @php $yo = auth()->user(); @endphp
        <div class="perfil-menu">
          <button id="perfil-boton" class="perfil-boton" type="button" aria-haspopup="true" aria-expanded="false" aria-controls="perfil-lista" aria-label="Mi cuenta: {{ $yo->name }}">
            @include('partials.avatar', ['usuario' => $yo, 'tamano' => 32])
            <span class="perfil-nombre">{{ $yo->primerNombre() }}</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div id="perfil-lista" class="perfil-lista" hidden>
            <div class="perfil-quien">
              @include('partials.avatar', ['usuario' => $yo, 'tamano' => 40])
              <div><strong>{{ $yo->name }}</strong><span>{{ $yo->email }}</span></div>
            </div>
            <a href="{{ route('perfil') }}">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
              Mi perfil
              @unless ($yo->datosCompletos())<span class="perfil-pendiente" title="Faltan datos en tu perfil"></span>@endunless
            </a>
            <a href="{{ route('mis-cursos') }}">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m10 9 5 3-5 3z"/></svg>
              Mis cursos
            </a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Salir
              </button>
            </form>
          </div>
        </div>
      @endauth
    </nav>
  </div>
</header>

@yield('contenido')

<script>
// Modo claro / oscuro: el botón cambia y se recuerda en este navegador.
(function () {
  var boton = document.getElementById("tema");
  var raiz = document.documentElement;
  function pintar() {
    var texto = raiz.getAttribute("data-theme") === "light" ? "Cambiar a modo oscuro" : "Cambiar a modo claro";
    boton.setAttribute("aria-label", texto);
    boton.title = texto;
  }
  boton.addEventListener("click", function () {
    var tema = raiz.getAttribute("data-theme") === "light" ? "dark" : "light";
    raiz.setAttribute("data-theme", tema);
    try { localStorage.setItem("tema", tema); } catch (e) {}
    pintar();
  });
  pintar();
})();

// El menú del perfil: se abre con la foto y se cierra al tocar fuera o con Escape.
(function () {
  var boton = document.getElementById("perfil-boton");
  var lista = document.getElementById("perfil-lista");
  if (!boton || !lista) return;
  function abrir(si) {
    lista.hidden = !si;
    boton.setAttribute("aria-expanded", si ? "true" : "false");
  }
  boton.addEventListener("click", function () { abrir(lista.hidden); });
  document.addEventListener("click", function (e) {
    if (!lista.hidden && !lista.contains(e.target) && !boton.contains(e.target)) abrir(false);
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && !lista.hidden) { abrir(false); boton.focus(); }
  });
})();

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
