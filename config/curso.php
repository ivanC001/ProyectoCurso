<?php

/*
| Los videos del curso.
|
| Cada video vive en <ruta>/<carpeta del módulo>/Video <número> - <título>.mp4, con el
| número y el título exactos de esta lista. Si renombras o añades un archivo, cámbialo
| también aquí: el reproductor solo enseña (y el servidor solo entrega) lo que está aquí.
|
| La carpeta queda fuera de public/, así que nadie llega a un video sin pasar por el login.
*/

return [

    'ruta' => env('CURSO_RUTA', base_path('curso')),

    // Cómo se llama el curso y su portada en «Mis cursos».
    'nombre' => 'Growth Partner Inmobiliario',
    'portada' => 'assets/img/posters/poster-video-inicial.jpg',

    // Cada módulo abre con su video de presentación (M1…M7, verticales); después vienen las clases.
    'modulos' => [
        ['dir' => 'Modulo 1 - Bienvenida', 'nombre' => 'Bienvenida', 'videos' => [
            ['M1', 'Bienvenido a Growth Partner Inmobiliario', '1:07'],
            ['01', 'Bienvenido, así funciona este curso', '0:44'],
            ['02', 'Qué necesitas para tomar este curso', '0:40'],
        ]],
        ['dir' => 'Modulo 2 - Los proyectos', 'nombre' => 'Los proyectos', 'videos' => [
            ['M2', 'Presentación del módulo', '0:33'],
            ['03', 'Dónde están nuestros terrenos', '0:40'],
            ['04', 'Altos de Kamala 1', '0:36'],
            ['05', 'Altos de Kamala 2', '0:34'],
            ['06', 'La Cumbre', '0:32'],
            ['07', 'Con qué se entrega el proyecto', '0:30'],
            ['08', 'Medidas de los lotes', '0:44'],
        ]],
        ['dir' => 'Modulo 3 - Construcción y escrituras', 'nombre' => 'Construcción y escrituras', 'videos' => [
            ['M3', 'Presentación del módulo', '0:50'],
            ['09', 'Qué es una PTAR', '0:36'],
            ['10', 'Construcción - qué se puede y cómo', '0:33'],
            ['11', 'Los tres tipos de escritura', '0:30'],
            ['12', 'La escritura pro indiviso, explicada fácil', '0:33'],
            ['13', 'Escrituración - costos y tiempos', '0:32'],
        ]],
        ['dir' => 'Modulo 4 - Pagos y ventas a distancia', 'nombre' => 'Pagos y ventas a distancia', 'videos' => [
            ['M4', 'Presentación del módulo', '0:36'],
            ['14', 'Las formas de pago', '0:32'],
            ['15', 'Vender a distancia y al extranjero', '0:27'],
        ]],
        ['dir' => 'Modulo 5 - Marketing digital y redes', 'nombre' => 'Marketing digital y redes', 'videos' => [
            ['M5', 'Presentación del módulo', '0:33'],
            ['16', 'WhatsApp Business, arma tu oficina', '1:06'],
            ['16B', 'Respuestas rápidas y mensajes automáticos', '1:03'],
            ['16C', 'Etiquetas, no pierdas ni un cliente', '0:53'],
            ['17', 'Facebook e Instagram Ads a WhatsApp', '1:43'],
            ['17B', 'TikTok Ads, tu número en el video', '1:14'],
            ['17C', 'Lee tus resultados y mejora', '1:08'],
            ['18', 'Instagram, tu vitrina', '1:18'],
        ]],
        ['dir' => 'Modulo 6 - Atención al cliente', 'nombre' => 'Atención al cliente', 'videos' => [
            ['M6', 'Presentación del módulo', '1:02'],
            ['19', 'El proceso de atención paso a paso', '0:34'],
            ['20', 'Las citas presenciales', '0:22'],
            ['21', 'Los referidos, tu mina de oro', '0:26'],
        ]],
        ['dir' => 'Modulo 7 - Comisiones', 'nombre' => 'Comisiones', 'videos' => [
            ['M7', 'Presentación del módulo', '1:29'],
            ['22', 'Cuándo y cómo te pagan', '0:35'],
        ]],
    ],

    /*
    | Los videos que ve cualquier cuenta, aunque el administrador aún no le haya dado acceso al
    | curso: la clase de muestra. El resto sale en la lista con candado.
    */
    'libres' => ['M1'],

    /*
    | La cuenta de administrador que crea `php artisan db:seed`. Los datos viven solo en el
    | .env (que no se sube a git): el repositorio es público y la contraseña no puede estar en él.
    */
    'admin' => [
        'nombre' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    | Registro abierto. Al registrarse se comprueba que el dominio del correo exista de verdad
    | (que tenga dónde recibir correo), además de mandar el enlace de confirmación.
    */
    'registro' => [
        'validar_dominio' => env('VALIDAR_DOMINIO_CORREO', true),
    ],

    // WhatsApp del equipo (con indicativo, sin + ni espacios): el botón de «activa tu acceso».
    'whatsapp' => env('WHATSAPP', '573224235467'),

];
