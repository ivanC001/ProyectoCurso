@extends('layouts.app')

@section('titulo', 'Curso Growth Partner')

@push('estilos')
<style>
main{width:100%;max-width:1280px;margin:0 auto;padding:24px 20px 56px;display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:24px;align-items:start}
.player{display:flex;flex-direction:column;gap:18px;min-width:0}
.frame{position:relative;border-radius:18px;overflow:hidden;background:#000;border:1px solid var(--line)}
video{display:block;width:100%;aspect-ratio:16/9;background:#000}
/* Videos verticales (las presentaciones de cada módulo): el marco se vuelve alto, centrado sobre
   negro, en vez de dejar el video pequeño en medio de una franja horizontal. */
.frame.vertical video{width:auto;max-width:100%;height:min(78vh,78dvh,720px);aspect-ratio:9/16;margin:0 auto}
.fail{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;text-align:center;padding:24px;background:#000;color:#A8A8C0;font-size:15px;line-height:1.5}
.meta{display:flex;flex-direction:column;gap:8px}
.kicker{font-size:12px;letter-spacing:2px;font-weight:700;color:var(--acento);text-transform:uppercase}
.player h1{margin:0;font-size:clamp(22px,2.6vw,32px);line-height:1.15;font-weight:800;letter-spacing:-.5px}
.nav{display:flex;gap:10px;flex-wrap:wrap}

aside{background:var(--panel);border:1px solid var(--line);border-radius:18px;overflow:hidden;position:sticky;top:16px;max-height:calc(100vh - 32px);display:flex;flex-direction:column}
.aside-head{padding:18px 18px 16px;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:10px}
.aside-head strong{font-size:17px}
.bar{height:6px;border-radius:99px;background:var(--line);overflow:hidden}
.bar div{height:6px;background:var(--lime);width:0%;transition:width .3s ease}
.count{font-size:13px;color:var(--muted)}
.list{overflow-y:auto;overscroll-behavior:contain;padding-bottom:8px}
.mod h2{margin:0;padding:16px 18px 6px;font-size:12px;letter-spacing:1.5px;color:var(--muted);text-transform:uppercase;font-weight:700}
.item{display:flex;gap:12px;align-items:flex-start;width:100%;text-align:left;background:none;border:0;padding:10px 18px;cursor:pointer}
.item:hover{background:var(--panel2)}
.item[aria-current="true"]{background:var(--panel2);box-shadow:inset 3px 0 0 var(--acento)}
.num{flex:0 0 auto;min-width:38px;height:24px;border-radius:7px;background:var(--line);color:var(--muted);font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center}
.item.seen .num{background:var(--teal);color:#fff}
.item[aria-current="true"] .num{background:var(--lime);color:#1B1B3A}
.t{flex:1 1 auto;min-width:0;font-size:14px;line-height:1.35}
.d{flex:0 0 auto;font-size:12px;color:var(--muted);font-variant-numeric:tabular-nums;padding-top:2px}

/* Sin acceso al curso: el aviso de arriba, los videos con candado y lo que sale en su lugar */
.franja{grid-column:1/-1}
.alerta{grid-column:1/-1;display:flex;align-items:center;justify-content:space-between;gap:14px 24px;flex-wrap:wrap;background:rgba(212,225,87,.08);border:1px solid rgba(212,225,87,.5);border-radius:16px;padding:16px 20px}
.alerta.suave{background:var(--panel);border-color:var(--line2)}
.alerta-texto{display:flex;gap:14px;align-items:flex-start;flex:1 1 340px;min-width:0}
.alerta-texto svg{flex:0 0 auto;color:var(--acento);margin-top:1px}
.alerta strong{display:block;font-size:16px;line-height:1.35}
.alerta p{margin:4px 0 0;color:var(--muted);font-size:14px;line-height:1.45}
.bloqueo{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;text-align:center;padding:24px;aspect-ratio:16/9;color:#F5F5F0;background:radial-gradient(circle at 50% 35%,#26264d,#0d0d1f 70%)}
.bloqueo svg{color:#D4E157}
.bloqueo strong{font-size:clamp(16px,2vw,20px);line-height:1.3}
.bloqueo p{margin:0 0 4px;color:#A8A8C0;font-size:14px;line-height:1.5;max-width:420px}
.item.locked .t{color:var(--muted)}
.item.locked .num{background:none;border:1px solid var(--line2)}
.item.locked[aria-current="true"] .num{background:var(--line2);color:var(--text);border-color:var(--line2)}
.item.locked .d{display:flex;align-items:center;gap:5px}

@media (max-width:900px){
  main{grid-template-columns:minmax(0,1fr)}
  aside{position:static;max-height:none}
}
@media (max-width:480px){
  main{padding:16px 16px 48px}
  .alerta{padding:14px 16px}
  .alerta .btn{width:100%}
  .bloqueo{padding:16px}
  .bloqueo p{font-size:13px}
}
</style>
@endpush

@php
  $candado = '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>';
  $whatsapp = 'https://wa.me/'.config('curso.whatsapp').'?text='.rawurlencode(
    'Hola, tengo mi cuenta del curso Growth Partner con el correo '.auth()->user()->email.' y quiero solicitar el acceso al curso completo.');
@endphp

@section('contenido')
<main>
  @if (session('ok'))
    <div class="aviso ok franja" role="status">{{ session('ok') }}</div>
  @endif

  @unless ($completo)
    <div class="alerta">
      <div class="alerta-texto">
        {!! sprintf($candado, 22) !!}
        <div>
          <strong>Solicita al administrador el acceso al curso completo</strong>
          <p>Por ahora puedes ver el primer video. Los demás se desbloquean cuando el administrador active tu acceso.</p>
        </div>
      </div>
      <a class="btn primary" href="{{ $whatsapp }}" target="_blank" rel="noopener">Solicitar acceso por WhatsApp</a>
    </div>
  @endunless

  {{-- Con el curso abierto, se le recuerda llenar sus datos (nombre completo y documento) mientras falten. --}}
  @if ($completo && ! auth()->user()->datosCompletos())
    <div class="alerta suave">
      <div class="alerta-texto">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="12" r="2.5"/><path d="M14 10h4M14 14h4"/></svg>
        <div>
          <strong>Completa tus datos</strong>
          <p>Escribe tu nombre completo y tu documento, y revisa que estén correctos.</p>
        </div>
      </div>
      <a class="btn" href="{{ route('perfil') }}">Completar mis datos</a>
    </div>
  @endif

  <section class="player" aria-label="Reproductor">
    <div class="frame">
      <video id="video" controls controlslist="nodownload" playsinline preload="metadata"></video>
      <div id="fail" class="fail" hidden>No se pudo cargar este video. Vuelve a cargar la página: si tu sesión caducó, te pedirá entrar de nuevo.</div>
      @unless ($completo)
        <div id="bloqueo" class="bloqueo" hidden>
          {!! sprintf($candado, 32) !!}
          <strong>Este video es parte del curso completo</strong>
          <p>Solicita al administrador el acceso al curso completo para verlo.</p>
          <a class="btn primary" href="{{ $whatsapp }}" target="_blank" rel="noopener">Solicitar acceso por WhatsApp</a>
        </div>
      @endunless
    </div>
    <div class="meta">
      <span id="kicker" class="kicker"></span>
      <h1 id="title" class="h"></h1>
    </div>
    <div class="nav">
      <button id="prev" class="btn" type="button">← Anterior</button>
      <button id="next" class="btn primary" type="button">Siguiente →</button>
    </div>
  </section>

  <aside aria-label="Contenido del curso">
    <div class="aside-head">
      <strong class="h">Contenido del curso</strong>
      <div class="bar" aria-hidden="true"><div id="bar"></div></div>
      <span id="count" class="count"></span>
    </div>
    <nav id="list" class="list"></nav>
  </aside>
</main>
@endsection

@push('scripts')
<script>
/* La lista sale de config/curso.php. Cada video se pide a /video/<número>, que comprueba
   la sesión y el permiso antes de entregarlo. */
var MODULOS = @json($modulos);
// Lo que el servidor ya tiene como visto (en cualquier dispositivo) y adónde avisar del avance.
var VISTOS_SERVIDOR = @json($vistos);
var PROGRESO_URL = @json(route('progreso', '__ID__'));
var TOKEN = @json(csrf_token());
// El candado de la lista (los videos que aún no puede ver quien no tiene acceso al curso).
var CANDADO = @json(sprintf($candado, 13));

(function () {
  var LISTA = [];
  MODULOS.forEach(function (m, mi) {
    m.videos.forEach(function (v) {
      LISTA.push({ id: v.id, titulo: v.titulo, dur: v.dur, modulo: mi + 1, moduloNombre: m.nombre, src: v.src, bloqueado: v.bloqueado });
    });
  });

  var video = document.getElementById("video");
  var fail = document.getElementById("fail");
  var marco = video.parentNode;  // .frame
  var bloqueo = document.getElementById("bloqueo");
  var list = document.getElementById("list");
  var prev = document.getElementById("prev");
  var next = document.getElementById("next");
  var actual = -1;

  // Lo visto se recuerda en este navegador. Si el almacenamiento no está disponible
  // (modo privado, bloqueado), la página funciona igual y simplemente no recuerda.
  var vistos = {};
  function leer(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function guardar(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  try { (JSON.parse(leer("curso_vistos")) || []).forEach(function (id) { vistos[id] = true; }); } catch (e) {}

  // Avisa al servidor hasta qué segundo llegó en un video; es el avance que ve el administrador.
  // Si un aviso falla no pasa nada: el siguiente lleva otra vez el punto más lejano.
  function enviar(id, segundos, completo, alSalir) {
    var datos = new FormData();
    datos.append("_token", TOKEN);
    datos.append("segundos", Math.floor(segundos));
    if (completo) datos.append("completo", "1");
    var url = PROGRESO_URL.replace("__ID__", encodeURIComponent(id));
    // Al cerrar la pestaña, sendBeacon es lo único que el navegador deja terminar.
    if (alSalir && navigator.sendBeacon && navigator.sendBeacon(url, datos)) return;
    try {
      fetch(url, { method: "POST", body: datos, credentials: "same-origin", keepalive: true, headers: { Accept: "application/json" } })
        .catch(function () {});
    } catch (e) {}
  }

  // Lo que se vio antes de que existiera el seguimiento (o en un navegador que el servidor no
  // conocía) se le cuenta también, para que el panel no lo enseñe como pendiente.
  var enServidor = {};
  var bloqueados = {};
  LISTA.forEach(function (v) { if (v.bloqueado) bloqueados[v.id] = true; });
  VISTOS_SERVIDOR.forEach(function (id) { enServidor[id] = true; });
  Object.keys(vistos).forEach(function (id) { if (!enServidor[id] && !bloqueados[id]) enviar(id, 0, true); });
  VISTOS_SERVIDOR.forEach(function (id) { vistos[id] = true; });
  guardar("curso_vistos", JSON.stringify(Object.keys(vistos)));

  var lejos = {};    // id → segundo más lejano al que llegó en esta visita
  var enviado = {};  // id → último segundo que ya se mandó
  function avisar(i, completo, alSalir) {
    if (i < 0 || LISTA[i].bloqueado) return;
    var id = LISTA[i].id;
    var seg = Math.floor(lejos[id] || 0);
    if (!completo && seg <= (id in enviado ? enviado[id] : -1)) return;
    enviado[id] = seg;
    enviar(id, seg, completo, alSalir);
  }

  var botones = [];
  MODULOS.forEach(function (m, mi) {
    var bloque = document.createElement("div");
    bloque.className = "mod";
    var h = document.createElement("h2");
    h.textContent = "Módulo " + (mi + 1) + " · " + m.nombre;
    bloque.appendChild(h);
    LISTA.forEach(function (v, i) {
      if (v.modulo !== mi + 1) return;
      var b = document.createElement("button");
      b.type = "button";
      b.className = "item";
      b.innerHTML = '<span class="num"></span><span class="t"></span><span class="d"></span>';
      b.children[0].textContent = v.id;
      b.children[1].textContent = v.titulo;
      b.children[2].textContent = v.dur;
      if (v.bloqueado) {
        b.classList.add("locked");
        b.children[2].insertAdjacentHTML("afterbegin", CANDADO);
        b.setAttribute("aria-label", "Video " + v.id + ": " + v.titulo + " (bloqueado: pide el acceso al curso completo)");
      }
      b.addEventListener("click", function () {
        elegir(i, true);
        if (window.matchMedia("(max-width: 900px)").matches) {
          document.querySelector(".player").scrollIntoView({ behavior: "smooth", block: "start" });
        }
      });
      bloque.appendChild(b);
      botones[i] = b;
    });
    list.appendChild(bloque);
  });

  function pintarProgreso() {
    var n = 0;
    LISTA.forEach(function (v, i) {
      var visto = !!vistos[v.id];
      if (visto) n++;
      botones[i].classList.toggle("seen", visto);
    });
    document.getElementById("bar").style.width = Math.round(n / LISTA.length * 100) + "%";
    document.getElementById("count").textContent = n + " de " + LISTA.length + " videos vistos";
  }

  function marcarVisto(i) {
    var id = LISTA[i].id;
    if (vistos[id]) return;
    vistos[id] = true;
    guardar("curso_vistos", JSON.stringify(Object.keys(vistos)));
    pintarProgreso();
    avisar(i, true);
  }

  function elegir(i, reproducir) {
    if (i < 0 || i >= LISTA.length) return;
    var v = LISTA[i];
    if (i !== actual) {
      avisar(actual);  // hasta dónde llegó en el que deja
      actual = i;
      fail.hidden = true;
      marco.classList.remove("vertical");  // se vuelve a poner si el nuevo video es vertical
      if (v.bloqueado) {
        // En su lugar, el recuadro con el candado y el botón para pedir el acceso.
        video.pause();
        video.removeAttribute("src");
        video.load();
        video.hidden = true;
        bloqueo.hidden = false;
      } else {
        if (bloqueo) bloqueo.hidden = true;
        video.hidden = false;
        video.src = v.src;
        guardar("curso_ultimo", v.id);
      }
      document.getElementById("kicker").textContent = "Módulo " + v.modulo + " · " + v.moduloNombre;
      document.getElementById("title").textContent = "Video " + v.id + " · " + v.titulo;
      document.title = "Video " + v.id + " · " + v.titulo + " · Curso Growth Partner";
      botones.forEach(function (b, j) { b.setAttribute("aria-current", j === i ? "true" : "false"); });
      prev.disabled = i === 0;
      next.disabled = i === LISTA.length - 1;
      if (history.replaceState) history.replaceState(null, "", "#video-" + v.id);
      // En escritorio la lista tiene su propio scroll: se mueve solo la lista para que se vea el
      // video elegido. (scrollIntoView movía también la página entera.)
      if (window.matchMedia("(min-width: 901px)").matches) {
        var caja = list.getBoundingClientRect(), fila = botones[i].getBoundingClientRect();
        // Si es el primero de su módulo, que se vea también el título del módulo.
        var anterior = botones[i].previousElementSibling;
        var arriba = anterior && anterior.tagName === "H2" ? botones[i].parentNode.getBoundingClientRect().top : fila.top;
        if (arriba < caja.top) list.scrollTop -= caja.top - arriba;
        else if (fila.bottom > caja.bottom) list.scrollTop += fila.bottom - caja.bottom;
      }
    }
    if (reproducir && !v.bloqueado) { var p = video.play(); if (p && p.catch) p.catch(function () {}); }
  }

  function indicePorId(id) {
    for (var i = 0; i < LISTA.length; i++) if (LISTA[i].id === id) return i;
    return -1;
  }

  prev.addEventListener("click", function () { elegir(actual - 1, true); });
  next.addEventListener("click", function () { elegir(actual + 1, true); });
  video.addEventListener("timeupdate", function () {
    if (LISTA[actual].bloqueado) return;
    var id = LISTA[actual].id;
    lejos[id] = Math.max(lejos[id] || 0, video.currentTime);
    if (video.duration && video.currentTime / video.duration >= 0.9) marcarVisto(actual);
    // Mientras se reproduce, un aviso cada 15 segundos de avance.
    else if (lejos[id] - (id in enviado ? enviado[id] : 0) >= 15) avisar(actual);
  });
  video.addEventListener("play", function () { avisar(actual); });
  video.addEventListener("pause", function () { avisar(actual); });
  document.addEventListener("visibilitychange", function () {
    if (document.visibilityState === "hidden") avisar(actual, false, true);
  });
  window.addEventListener("pagehide", function () { avisar(actual, false, true); });
  video.addEventListener("ended", function () {
    marcarVisto(actual);
    if (actual < LISTA.length - 1) elegir(actual + 1, true);
  });
  video.addEventListener("error", function () { if (!LISTA[actual].bloqueado) fail.hidden = false; });
  // En cuanto se sabe el tamaño del video, el marco se adapta si es vertical.
  video.addEventListener("loadedmetadata", function () {
    marco.classList.toggle("vertical", video.videoHeight > video.videoWidth);
  });
  window.addEventListener("hashchange", function () {
    var i = indicePorId(location.hash.replace("#video-", ""));
    if (i >= 0) elegir(i, false);
  });

  pintarProgreso();
  var inicio = indicePorId(location.hash.replace("#video-", ""));
  if (inicio < 0) inicio = indicePorId(leer("curso_ultimo"));
  // Sin acceso, se abre en el primer video que sí puede ver (aunque otra cuenta de este
  // navegador se hubiera quedado en uno bloqueado).
  if (inicio < 0 || (LISTA[inicio].bloqueado && !location.hash)) {
    inicio = 0;
    for (var k = 0; k < LISTA.length; k++) if (!LISTA[k].bloqueado) { inicio = k; break; }
  }
  elegir(inicio, false);
})();
</script>
@endpush
