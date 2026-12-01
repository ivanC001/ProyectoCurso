# ProyectoCurso — Growth Partner Inmobiliario (Blockers)

Curso en vídeo (voz de Horacio) y la página de venta que lo ofrece.

## Ver el curso

- **En internet:** https://ivanc001.github.io/ProyectoCurso/ (la página de venta, en `/web/`).
  Necesita GitHub Pages encendido: *Settings → Pages → Build and deployment → Deploy from a branch →
  `main` / `/ (root)` → Save*. Tarda uno o dos minutos en publicarse.
- **En el ordenador:** doble clic en `index.html`.

GitHub **no reproduce vídeos** en su vista de archivos: al abrir un `.mp4` del repositorio sale
«View raw» y lo descarga. Por eso existe `index.html`, que los reproduce por módulo, pasa solo al
siguiente al terminar y recuerda en el navegador lo que ya se vio.

## Estructura

```
ProyectoCurso/
├── index.html                     Reproductor del curso (la lista de vídeos está al final del archivo)
├── .nojekyll                      Le dice a GitHub Pages que sirva los archivos tal cual
├── curso/                         Los 26 vídeos del curso, por módulo
│   ├── Modulo 1 - Bienvenida/                    (vídeos 01–02)
│   ├── Modulo 2 - Los proyectos/                 (03–08)
│   ├── Modulo 3 - Construcción y escrituras/     (09–13)
│   ├── Modulo 4 - Pagos y ventas a distancia/    (14–15)
│   ├── Modulo 5 - Marketing digital y redes/     (16, 16B, 16C, 17, 17B, 17C, 18)
│   ├── Modulo 6 - Atención al cliente/           (19–21)
│   ├── Modulo 7 - Comisiones/                    (22)
│   └── Versiones anteriores/                     4 vídeos sustituidos por los actuales
├── web/                           La página de venta (HTML estático, sin compilar)
│   ├── index.html
│   └── assets/
│       ├── img/
│       │   ├── marca/          logo
│       │   ├── proyectos/      Altos de Kamala 1 y 2, La Cumbre
│       │   ├── casos/          Quinti, Nicolás, fotos del equipo
│       │   ├── comprobantes/   las seis transferencias
│       │   └── posters/        portadas de los dos vídeos de la página
│       └── video/              aquí van los dos vídeos de la página (ver «Pendiente»)
└── _respaldo/
    └── growth-partner-web.zip  la página tal como llegó (idéntica a la de web/ antes de ordenar)
```

Los vídeos actuales ya no llevan «(v2)» en el nombre: la versión vigente es la de su módulo y la
anterior está en `Versiones anteriores/` (el reproductor no las enseña).

**Si renombras o añades un vídeo**, cámbialo también en la lista `MODULOS` de `index.html`: el
reproductor arma cada ruta con la carpeta del módulo, el número y el título exactos.

## Cómo abrir la página

Doble clic en `web/index.html`. Las rutas son relativas, así que funciona igual abierta desde el
disco que subida a cualquier hosting (se sube el contenido de `web/` tal cual).

## Pendiente antes de publicar

1. **Los dos vídeos de la página.** Ninguno de los vídeos del curso es uno de estos. Copiarlos en
   `web/assets/video/` con estos nombres exactos:
   - `video-inicial.mp4` — el vídeo de venta («¿Te gustaría ganar de 4 hasta 40 millones…?»), horizontal 16:9.
   - `quinti.mp4` — Quinti en la sala de ventas, vertical 9:16.

   Mientras falte `video-inicial.mp4`, la página se desbloquea sola para no dejar a nadie atascado.
2. **El número de WhatsApp.** En `web/index.html`, al final, `var WHATSAPP = "57XXXXXXXXXX";`:
   hasta cambiarlo, todos los botones «Escríbenos» llevan a un número que no existe.
3. **La imagen al compartir el enlace** (`og:image`). Facebook y WhatsApp piden una dirección
   completa: cuando haya dominio, cambiarla a `https://<dominio>/assets/img/posters/poster-video-inicial.jpg`.
