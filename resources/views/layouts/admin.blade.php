@extends('layouts.app')

@push('estilos')
<style>
.pagina{width:100%;max-width:1080px;margin:0 auto;padding:32px 20px 64px;display:flex;flex-direction:column;gap:20px}
.cabecera{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.pagina h1{margin:0;font-size:clamp(26px,3vw,34px);line-height:1.15;font-weight:800;letter-spacing:-.4px}
.volver{font-size:14px;color:var(--muted);text-decoration:none}
.volver:hover{color:var(--lime)}
.oculto{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

.buscar{display:flex;gap:10px;flex-wrap:wrap}
.buscar input{flex:1 1 260px;min-width:0;background:var(--panel);border:1px solid var(--line2);border-radius:12px;padding:11px 14px;font-size:16px}
.buscar input:focus{border-color:var(--lime);outline:none}

.vacio{background:var(--panel);border:1px dashed var(--line2);border-radius:16px;padding:32px 20px;text-align:center;color:var(--muted);line-height:1.5}

.tabla{width:100%;border-collapse:separate;border-spacing:0;background:var(--panel);border:1px solid var(--line);border-radius:16px;overflow:hidden}
.tabla th{text-align:left;font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted);font-weight:700;padding:14px 16px;border-bottom:1px solid var(--line)}
.tabla td{padding:14px 16px;border-bottom:1px solid var(--line);vertical-align:middle}
.tabla tbody tr:last-child td{border-bottom:0}
.tabla form{margin:0}
.persona{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.correo{font-size:14px;color:var(--muted);margin-top:3px;overflow-wrap:anywhere}
.etiqueta{font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;background:var(--line);color:var(--lime);border-radius:6px;padding:3px 7px}
.etiqueta.tu{color:var(--text)}
.fecha{font-size:14px;color:var(--muted);font-variant-numeric:tabular-nums;white-space:nowrap}
.acciones-fila{text-align:right;white-space:nowrap}
.acciones-fila>*{display:inline-flex;vertical-align:middle;margin-left:6px}

.estado{font-size:14px;font-weight:600}
.estado.si{color:var(--lime)}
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
}
@media (max-width:480px){
  .pagina{padding:24px 16px 56px}
  .cabecera .btn{width:100%}
}
</style>
@endpush
