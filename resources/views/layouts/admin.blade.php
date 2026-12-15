@extends('layouts.app')

@push('estilos')
<style>
.pagina{width:100%;max-width:1080px;margin:0 auto;padding:32px 20px 64px;display:flex;flex-direction:column;gap:20px}
.cabecera{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.pagina h1{margin:0;font-size:clamp(26px,3vw,34px);line-height:1.15;font-weight:800;letter-spacing:-.4px}
.volver{font-size:14px;color:var(--muted);text-decoration:none}
.volver:hover{color:var(--acento)}
.oculto{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

.buscar{display:flex;gap:10px;flex-wrap:wrap}
.buscar input{flex:1 1 260px;min-width:0;background:var(--panel);border:1px solid var(--line2);border-radius:12px;padding:11px 14px;font-size:16px}
.buscar input:focus{border-color:var(--acento);outline:none}

.vacio{background:var(--panel);border:1px dashed var(--line2);border-radius:16px;padding:32px 20px;text-align:center;color:var(--muted);line-height:1.5}

.tabla{width:100%;border-collapse:separate;border-spacing:0;background:var(--panel);border:1px solid var(--line);border-radius:16px;overflow:hidden}
.tabla th{text-align:left;font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted);font-weight:700;padding:14px 16px;border-bottom:1px solid var(--line)}
.tabla td{padding:14px 16px;border-bottom:1px solid var(--line);vertical-align:middle}
.tabla tbody tr:last-child td{border-bottom:0}
.tabla form{margin:0}
.persona{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.correo{font-size:14px;color:var(--muted);margin-top:3px;overflow-wrap:anywhere}
.etiqueta{font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;background:var(--line);color:var(--acento);border-radius:6px;padding:3px 7px}
.etiqueta.tu{color:var(--text)}
.fecha{font-size:14px;color:var(--muted);font-variant-numeric:tabular-nums;white-space:nowrap}
.acciones-fila{text-align:right;white-space:nowrap}
.acciones-fila>*{display:inline-flex;vertical-align:middle;margin-left:6px}

.estado{font-size:14px;font-weight:600}
.estado.si{color:var(--acento)}
.estado.no{color:var(--muted)}
.switch{display:inline-flex;align-items:center;gap:10px;background:none;border:0;padding:4px 0;cursor:pointer;border-radius:8px}
.pista{width:42px;height:24px;border-radius:99px;background:var(--line2);position:relative;flex:0 0 auto;transition:background .15s ease}
.pista span{position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:var(--text);transition:transform .15s ease}
.switch[aria-checked="true"] .pista{background:var(--lime)}
.switch[aria-checked="true"] .pista span{transform:translateX(18px);background:#1B1B3A}

.paginas{display:flex;align-items:center;justify-content:center;gap:14px;font-size:14px;color:var(--muted)}
.paginas [aria-disabled="true"]{opacity:.35;pointer-events:none}

.caja{background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:28px;max-width:640px;width:100%}
.clave{display:flex;gap:8px}
.clave input{flex:1 1 auto;min-width:0}
.botones{display:flex;gap:10px;flex-wrap:wrap;padding-top:4px}

/* Lista: el nombre lleva a la ficha y la columna de avance */
.nombre{text-decoration:underline;text-decoration-color:var(--line2);text-underline-offset:4px}
.nombre:hover{color:var(--acento);text-decoration-color:var(--acento)}
.avance{display:flex;flex-direction:column;gap:6px;min-width:110px;font-size:14px;color:var(--muted);font-variant-numeric:tabular-nums}
.barra{display:block;height:6px;border-radius:99px;background:var(--line);overflow:hidden}
.barra>span{display:block;height:100%;border-radius:inherit;background:var(--lime)}
.barra.mini{display:inline-block;width:44px;vertical-align:middle;margin-right:6px}

/* Ficha de una persona */
.ficha-quien{display:flex;flex-direction:column;gap:6px;min-width:0}
.ficha-quien .correo{margin:0}
.ficha-nombre{display:flex;align-items:center;gap:14px;min-width:0}
.ficha-nombre h1{min-width:0;overflow-wrap:anywhere}
.etiqueta.pendiente{background:rgba(255,138,128,.14);color:var(--rojo);margin-right:6px}
.resumen{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}
.dato{background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:18px 20px;display:flex;flex-direction:column;gap:8px;min-width:0}
.dato form{margin:0}
.dato-titulo{margin:0;font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted);font-weight:700}
.dato-valor{margin:0;font-size:26px;font-weight:800;line-height:1.1;font-variant-numeric:tabular-nums}
.dato-valor.apagado{color:var(--muted)}
.dato-nota{margin:0;font-size:13px;color:var(--muted);line-height:1.4}
.ultimo{margin:0;background:var(--panel);border:1px solid var(--line);border-left:3px solid var(--teal);border-radius:12px;padding:12px 16px;font-size:15px;line-height:1.5}
.ultimo-titulo{display:block;font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted);font-weight:700;margin-bottom:2px}
.bloque{display:flex;flex-direction:column;gap:12px}
.bloque-titulo{margin:8px 0 0;font-size:20px;font-weight:800}
.modulo{background:var(--panel);border:1px solid var(--line);border-radius:16px;overflow:hidden}
.modulo-cab{display:flex;justify-content:space-between;align-items:baseline;gap:12px;padding:14px 18px;border-bottom:1px solid var(--line)}
.modulo-cab h3{margin:0;font-size:15px;font-weight:700}
.modulo-cuenta{font-size:13px;color:var(--muted);white-space:nowrap;font-variant-numeric:tabular-nums}
.modulo-cuenta.completo{color:var(--acento);font-weight:600}
.videos{list-style:none;margin:0;padding:0}
.video{display:grid;grid-template-columns:32px minmax(0,1fr) auto;align-items:center;gap:12px;padding:11px 18px;border-bottom:1px solid var(--line)}
.video:last-child{border-bottom:0}
.video-num{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;font-size:12px;font-weight:700;background:var(--line);color:var(--muted);font-variant-numeric:tabular-nums}
.video.visto .video-num{background:var(--lime);color:#1B1B3A;font-size:14px}
.video.empezado .video-num{background:none;border:2px solid var(--teal);color:var(--text)}
.video-titulo{font-size:15px;line-height:1.35;overflow-wrap:anywhere}
.video-dur{color:var(--muted);font-size:13px;margin-left:6px;font-variant-numeric:tabular-nums;white-space:nowrap}
.video-estado{font-size:13px;color:var(--muted);text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
.video.visto .video-estado{color:var(--acento)}
.video.empezado .video-estado{color:var(--text)}
.cuenta{margin:0;background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:6px 0}
.cuenta>div{display:grid;grid-template-columns:140px minmax(0,1fr);gap:12px;padding:10px 20px}
.cuenta dt{font-size:14px;color:var(--muted)}
.cuenta dd{margin:0;font-size:15px;overflow-wrap:anywhere}

/* Teléfono: cada persona pasa a ser una tarjeta */
@media (max-width:720px){
  .tabla,.tabla tbody,.tabla tr,.tabla td{display:block}
  .tabla thead{display:none}
  .tabla{background:none;border:0;border-radius:0;display:flex;flex-direction:column;gap:12px}
  .tabla tbody{display:flex;flex-direction:column;gap:12px}
  .tabla tr{background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:6px 0}
  .tabla td{border:0;padding:8px 16px}
  .tabla td.fecha::before{content:"Alta: "}
  .acciones-fila{text-align:left}
  .acciones-fila>*{margin:0 6px 0 0}
  .caja{padding:22px 18px}
  .avance{max-width:220px}
  /* Ficha: los cuatro datos de dos en dos para no ocupar cuatro pantallas */
  .resumen{grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:10px}
  .dato{padding:14px 16px}
  .dato-valor{font-size:22px}
  /* Ficha: el estado de cada video baja debajo del título */
  .video{grid-template-columns:32px minmax(0,1fr);row-gap:4px;padding:11px 16px}
  .video-estado{grid-column:2;text-align:left;white-space:normal}
  .modulo-cab{padding:14px 16px}
  .cuenta>div{grid-template-columns:1fr;gap:2px;padding:10px 18px}
}
/* Pantallas táctiles: el interruptor y «← Personas» eran pequeños para el dedo. */
@media (pointer:coarse){
  .volver{display:inline-block;padding:10px 0}
  .switch{min-height:40px}
}
@media (max-width:480px){
  .pagina{padding:24px 16px 56px}
  .cabecera .btn{width:100%}
}
</style>
@endpush
