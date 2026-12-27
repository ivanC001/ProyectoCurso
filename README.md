# ProyectoCurso — Growth Partner Inmobiliario (Blockers)

Curso en vídeo (voz de Horacio) y la página de venta que lo ofrece, sobre Laravel 13.

| Dirección | Qué es | Quién entra |
|---|---|---|
| `/` | La página de venta (portada del sitio) | Cualquiera |
| `/curso` | El reproductor del curso | Quien tiene cuenta **y** acceso |
| `/login` | Entrar (enlace «Inicia sesión» en la cabecera de la venta) | — |
| `/registro` | Crear cuenta, con correo o con Google | Cualquiera |
| `/recuperar` | «¿Olvidaste tu contraseña?» | — |
| `/mis-cursos` | Los cursos de la cuenta con su avance (por ahora, uno) | Quien tiene cuenta |
| `/perfil` | Mi perfil: datos personales y contraseña | Quien tiene cuenta |
| `/completa-tus-datos` | Se abre al iniciar sesión mientras falten el nombre completo o el documento | Quien tiene cuenta |
| `/admin` | El panel: quién tiene cuenta, quién ve el curso y cuánto lleva cada uno | Solo administradores |

`/web`, donde estaba antes la página de venta, redirige a `/` para que no se rompan los enlaces ya
compartidos.

## Cómo funciona el acceso

Hay dos formas de tener cuenta, y en las dos **tener cuenta no es lo mismo que ver el curso**: con
cuenta se ve el primer video; el curso completo lo da el administrador con el interruptor del panel,
cuando la persona se inscribe.

**Registro abierto** (`/registro`):

- **Con correo y contraseña.** Se comprueba que el correo esté bien escrito y que su dominio exista.
  No se manda enlace de confirmación: la cuenta queda lista al momento.
- **Con Google** («Continuar con Google» / «Regístrate con Google»). Si ya había una cuenta con ese
  correo, se vincula a ella. Como el registro con contraseña no comprueba que el correo sea de quien lo
  escribe (y Google sí), al vincularla se le quita esa contraseña: así, quien registró un correo ajeno
  pierde la entrada. Las cuentas creadas por el administrador conservan la suya.
- Sin acceso, la persona entra al reproductor y puede ver **el primer video** (la presentación del curso, `M1`). Los demás salen en la
  lista con candado, y arriba un aviso: «Solicita al administrador el acceso al curso completo», con un
  botón de WhatsApp que ya lleva su correo en el mensaje. Qué videos se ven sin acceso se cambia en
  `config/curso.php` → `libres`.
- **¿Olvidaste tu contraseña?** (`/recuperar`) manda un enlace para elegir una nueva. También sirve a
  quien entró con Google y quiere poder entrar con contraseña.

**Creadas por el administrador** desde `/admin` (las de siempre).

En el panel, cada persona lleva una etiqueta **Google** si entra con Google. Además:

- **Añadir persona**: nombre, correo y contraseña (el botón «Generar» inventa una fácil de dictar).
  Hay que enviársela a la persona: esta acción no manda correo.
- **El interruptor «Ve el curso»** da o quita el acceso con un clic. Quitarlo corta los vídeos al
  momento, aunque la persona tenga la sesión abierta: vuelve a ver solo el primero, con el resto bloqueado.
- **La columna «Avance»** dice cuántos videos terminó cada uno. Al hacer clic en el nombre se abre su
  **ficha**: el avance video por video (visto, a medias o sin empezar), lo último que vio, cuándo entró
  por última vez, cuántas veces inició sesión y cómo entra (Google o contraseña).
- **Editar**: cambiar nombre, correo, contraseña o permisos. Cambiar la contraseña saca a esa persona
  de todos los dispositivos donde tenía la sesión abierta (útil si compartió su clave).
- **Administrador**: entra al panel y siempre ve el curso. Nadie puede quitarse ese permiso a sí mismo
  ni borrar su propia cuenta, para no quedarse fuera.

Los vídeos del curso están en `curso/`, **fuera de `public/`**: solo se llega a ellos por `/video/<número>`,
que comprueba la sesión y el permiso en cada petición. Se entregan en trozos de 512 KB, que es como los
piden los navegadores: así se puede adelantar y ninguna petición se queda ocupada mientras se ve el vídeo.

### El primer administrador

Hay dos formas:

- **Cargado desde el `.env`** (la que se usa en este equipo). Se ponen los datos en el `.env`, que no se
  sube a git, y se carga con el seeder:

  ```ini
  ADMIN_NAME="Blockers"
  ADMIN_EMAIL=<correo>
  ADMIN_PASSWORD=<contraseña>
  ```

  ```bash
  php artisan db:seed --force
  ```

  Se puede repetir sin miedo: si la cuenta ya existe, solo se asegura de que siga siendo
  administradora y **no toca su contraseña**, así que no deshace un cambio hecho desde el panel.
  La contraseña nunca va en el código ni en este README: el repositorio es público.

- **Preguntando en la terminal** (sirve también para devolverle el permiso a una cuenta que ya existe):

  ```bash
  php artisan curso:admin
  ```

Después de entrar por primera vez, conviene cambiar la contraseña desde el panel (*Editar* en tu propia
cuenta) por una larga, y borrar `ADMIN_PASSWORD` del `.env`.

## Perfil y modo claro u oscuro

- **Menú de arriba**: la foto de la persona (la de su cuenta de Google; si no tiene, sus iniciales)
  abre un menú con *Mi perfil*, *Mis cursos* y *Salir*. Al lado, un botón cambia entre **modo claro y
  oscuro**; se recuerda en cada navegador y, si nunca se eligió, sigue el del teléfono u ordenador.
  La página de venta tiene su propio diseño y no cambia.
- **Mi perfil** (`/perfil`): nombre, teléfono y los **datos personales**: nombre completo,
  tipo y número de documento, ciudad y país. Son opcionales, pero mientras falten el nombre completo o
  el documento, **cada vez que inicia sesión** (con contraseña, con Google, al registrarse o al volver
  con «recordarme») se le abre «Completa tus datos» (`/completa-tus-datos`) antes de seguir. Puede
  pulsar «Ahora no» y continuar; se le vuelve a pedir en el siguiente inicio de sesión, y mientras
  tanto el curso le muestra un recordatorio. También se cambia (o se crea, si entra con Google)
  la contraseña. El correo no se cambia desde aquí.
- El administrador ve esos datos en la **ficha** de cada persona, en «Datos personales». A los alumnos no se les menciona ningún certificado: solo se les pide
  completar sus datos y revisar que estén correctos.
- Estos campos llegan con una migración nueva: en la VPS hay que correr `php artisan migrate --force`
  (ya está en los pasos para actualizar).

## En el ordenador

Hace falta PHP 8.3 o más nuevo con **SQLite activado**. En `php.ini` hay que quitar el `;` de estas
dos líneas (en este equipo están en `C:\php\php.ini` y vienen comentadas):

```ini
extension=pdo_sqlite
extension=sqlite3
```

La primera vez:

```bash
composer setup
```

`composer setup` instala las dependencias, crea el `.env`, la base de datos (`database/database.sqlite`)
y sus tablas. Luego se crea el administrador (ver arriba: `ADMIN_*` en el `.env` y
`php artisan db:seed --force`, o `php artisan curso:admin`). Después, para verlo:

```bash
php artisan serve
```

y abrir la dirección que indique (http://localhost:8000, o el siguiente puerto si ese está ocupado).

No hay nada que compilar: las páginas llevan su CSS dentro y no usan npm ni Vite.

## Los correos (cambiar la contraseña)

La plataforma solo manda un correo: el de «¿Olvidaste tu contraseña?». Con `MAIL_MAILER=log` (como
viene) **no sale**: se escribe en `storage/logs/laravel.log`, y de ahí se puede copiar el enlace para
probar en el ordenador. En la VPS hace falta un servidor de correo de verdad para que la gente pueda
recuperar su contraseña. Por ejemplo, con una cuenta de Gmail y una
[contraseña de aplicación](https://myaccount.google.com/apppasswords) (pide tener la verificación en
dos pasos activada):

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=<la cuenta de Gmail>
MAIL_PASSWORD=<la contraseña de aplicación, 16 letras>
MAIL_FROM_ADDRESS=<la misma cuenta>
MAIL_FROM_NAME="Curso Growth Partner"
```

Gmail sirve para empezar (unos cientos de correos al día). Si crece, un servicio como Resend, Brevo o
Amazon SES llega mejor a la bandeja de entrada.

## Entrar con Google

El botón «Continuar con Google» solo aparece cuando están `GOOGLE_CLIENT_ID` y `GOOGLE_CLIENT_SECRET`
en el `.env`. Para conseguirlos, en [Google Cloud Console](https://console.cloud.google.com/apis/credentials):

1. Crea un proyecto y configura la *pantalla de consentimiento* (tipo «Externo», nombre «Curso Growth
   Partner», tu correo de contacto). Mientras esté en modo «Prueba», solo entran los correos que pongas
   como usuarios de prueba: publícala cuando funcione.
2. *Crear credenciales → ID de cliente de OAuth → Aplicación web*.
3. En **URIs de redireccionamiento autorizados** pon `https://blockersgroup.com/api/auth/google/callback`
   y, para probar en el ordenador, `http://localhost:8000/api/auth/google/callback`. La app arma la
   vuelta con `APP_URL`, así que esa variable tiene que ser exactamente `https://blockersgroup.com` en
   la VPS y `http://localhost:8000` en el ordenador. Si alguien abre el sitio con otra dirección
   (`127.0.0.1`, `www.`…), al pulsar el botón de Google pasa primero a la de `APP_URL`.
4. Copia el ID y el secreto al `.env`:

```ini
GOOGLE_CLIENT_ID=<...>.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=<...>
```

El secreto va solo en el `.env`, nunca en git: el repositorio es público.

## En la VPS (el sitio de verdad)

> **La raíz de nginx cambia.** Hasta ahora servía la carpeta entera, y eso incluye `curso/` con todos
> los vídeos: cualquiera que conociera la dirección los veía sin cuenta. Ahora tiene que apuntar a
> `public/` (configuración más abajo). Cámbiala justo después del primer `git pull` con esta versión y
> antes de crear la base de datos, para que `database/database.sqlite` nunca quede a la vista.

Necesita PHP 8.3+ con php-fpm y las extensiones `sqlite3`, `mbstring`, `xml`, `curl` y `zip`
(en Ubuntu: `sudo apt install php8.3-fpm php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip`),
y Composer.

**La primera vez**, dentro de la carpeta del proyecto: `git pull`, cambiar nginx a `public/` y
recargarlo (`sudo nginx -t && sudo systemctl reload nginx`), y después:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
```

Edita el `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<dominio>` y los datos
`ADMIN_NAME`, `ADMIN_EMAIL` y `ADMIN_PASSWORD` del administrador. `APP_DEBUG=false` es importante:
con `true`, un error enseña la configuración en pantalla. Después:

```bash
php artisan key:generate
touch database/database.sqlite
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
sudo chown -R www-data:www-data storage bootstrap/cache database
```

Si después borras `ADMIN_PASSWORD` del `.env`, vuelve a correr `php artisan optimize`: guarda una copia
de la configuración.

**nginx** (ajusta la ruta, el dominio y la versión de PHP):

```nginx
server {
    listen 80;
    server_name <dominio>;
    root /ruta/a/ProyectoCurso/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**Para actualizar** después:

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

Las cuentas viven en `database/database.sqlite`, que no está en git: un `git pull` no las toca.
Conviene copiar ese archivo de vez en cuando como respaldo.

Si prefieres MySQL en vez de SQLite, cambia `DB_CONNECTION=mysql` y los datos `DB_*` en el `.env`.

## Estructura

```
ProyectoCurso/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php           Entrar y salir (5 intentos fallidos → un minuto de espera)
│   │   ├── RegistroController.php       Crear cuenta con correo y contraseña
│   │   ├── VerificacionController.php   Confirmar el correo (aviso, enlace, reenvío)
│   │   ├── ClaveController.php          «¿Olvidaste tu contraseña?»
│   │   ├── GoogleController.php         «Continuar con Google»
│   │   ├── CursoController.php          El reproductor y la entrega de los vídeos
│   │   └── Admin/UsuarioController.php  El panel de personas
│   ├── Models/User.php                  tiene_acceso, es_admin
│   └── Providers/AppServiceProvider.php Los permisos «ver-video» y «administrar»
├── config/curso.php                     La lista de módulos y vídeos
├── curso/                               Los 33 vídeos, por módulo (fuera de public/)
│   └── Versiones anteriores/            4 vídeos sustituidos (no se sirven)
├── database/                            La tabla de usuarios y database.sqlite (no está en git)
├── lang/es/                             Los mensajes en español
├── public/
│   ├── index.php                        La entrada de Laravel
│   └── assets/                          Imágenes y vídeos de la página de venta (públicos)
├── resources/views/
│   ├── venta.blade.php                  La página de venta
│   ├── curso.blade.php                  El reproductor
│   ├── auth/                            Entrar, registro, recuperar contraseña
│   ├── admin/usuarios/                  La lista, la ficha de cada persona y el formulario
│   └── errors/                          403, 404 y 419 en español
├── routes/
│   ├── web.php                          Todas las direcciones
│   └── console.php                      El comando curso:admin
├── tests/Feature/                       Pruebas del acceso, del panel y del registro
└── _respaldo/growth-partner-web.zip     La página de venta tal como llegó
```

**Si renombras o añades un vídeo**, cámbialo también en `config/curso.php`: el reproductor arma cada
ruta con la carpeta del módulo, el número y el título exactos, y solo entrega los vídeos de esa lista.

Los vídeos de la página de venta se cambian reemplazando el archivo con el mismo nombre en
`public/assets/video/` (ver el `LEEME.txt` de esa carpeta).

## Pruebas

```bash
composer test
```

Comprueban que sin sesión no se ve nada, que una cuenta sin acceso no recibe los vídeos, que quitar
el acceso corta al momento, que solo un administrador entra al panel, y el resto del panel.

## Pendiente antes de publicar

**El repositorio de GitHub es público**, y con él los vídeos del curso: cualquiera los descarga
desde github.com sin pasar por el login. Hay que hacerlo privado en *Settings → General → Danger
Zone → Change visibility*. Después, la VPS necesita permiso para hacer `git pull` (una *deploy key*
de solo lectura en *Settings → Deploy keys*).

## WhatsApp y enlaces compartidos

Los botones «Escríbenos», «Quiero ser Growth Partner» y el botón flotante de la página de venta abren
WhatsApp con el +57 322 423 5467 y un mensaje ya escrito. Los dos se cambian al final de
`resources/views/venta.blade.php`, en `var WHATSAPP` (con indicativo, sin `+` ni espacios) y `var MENSAJE`.

La imagen al compartir el enlace (`og:image`) ya sale con la dirección completa del dominio donde esté
publicada la página, que es lo que piden Facebook y WhatsApp.
