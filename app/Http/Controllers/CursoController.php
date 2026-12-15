<?php

namespace App\Http\Controllers;

use App\Support\Curso;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CursoController extends Controller
{
    /** Bytes por respuesta al entregar un video: 512 KB, un par de segundos de imagen. */
    private const TROZO = 512 * 1024;

    /**
     * El reproductor. Quien aún no tiene acceso ve el curso entero en la lista, pero solo puede
     * reproducir los videos de muestra: el resto sale con candado y un aviso para pedir el acceso.
     */
    public function index(Request $request): View
    {
        $completo = $request->user()->puedeVerCurso();
        $libres = Curso::libres();

        $modulos = array_map(fn (array $modulo) => [
            'nombre' => $modulo['nombre'],
            'videos' => array_map(function (array $video) use ($completo, $libres) {
                $bloqueado = ! $completo && ! in_array($video[0], $libres, true);

                return [
                    'id' => $video[0],
                    'titulo' => $video[1],
                    'dur' => $video[2],
                    'bloqueado' => $bloqueado,
                    'src' => $bloqueado ? null : route('video', $video[0]),
                ];
            }, $modulo['videos']),
        ], config('curso.modulos'));

        // Lo visto en cualquier dispositivo; el reproductor lo junta con lo que recuerda el navegador.
        $vistos = $request->user()->progresos()->whereNotNull('visto_at')->pluck('video');

        return view('curso', ['modulos' => $modulos, 'vistos' => $vistos, 'completo' => $completo]);
    }

    /**
     * «Mis cursos»: los cursos de la cuenta, con su avance. Por ahora hay uno solo.
     */
    public function lista(Request $request): View
    {
        $usuario = $request->user();
        $videos = Curso::videos();
        $progresos = $usuario->progresos()->whereIn('video', array_keys($videos))->get();

        // Dónde seguir: el siguiente al último que terminó, o el mismo si lo dejó a medias.
        $ultimo = $progresos->sortByDesc('updated_at')->first();
        $seguir = null;
        if ($ultimo) {
            $ids = array_keys($videos);
            $posicion = array_search($ultimo->video, $ids, true);
            $seguir = $ultimo->visto_at && isset($ids[$posicion + 1]) ? $ids[$posicion + 1] : $ultimo->video;
        }

        return view('mis-cursos', [
            'curso' => [
                'nombre' => config('curso.nombre'),
                'portada' => asset(config('curso.portada')),
                'total' => count($videos),
                'modulos' => count(config('curso.modulos')),
                'minutos' => (int) ceil(array_sum(array_column($videos, 'segundos')) / 60),
                'vistos' => $progresos->whereNotNull('visto_at')->count(),
                'completo' => $usuario->puedeVerCurso(),
                'seguir' => $seguir ? $videos[$seguir] : null,
            ],
        ]);
    }

    /**
     * El reproductor avisa hasta qué segundo va llegando en un video y si ya lo terminó.
     * Es lo que el administrador ve como avance en el panel.
     */
    public function progreso(Request $request, string $id): Response
    {
        $video = Curso::videos()[$id] ?? null;
        abort_if($video === null, 404);

        $datos = $request->validate([
            'segundos' => ['required', 'integer', 'min:0'],
            'completo' => ['boolean'],
        ]);

        // createOrFirst: si llegan dos avisos a la vez (al cerrar la pestaña, por ejemplo)
        // no choca con la regla de una fila por persona y video.
        $progreso = $request->user()->progresos()->createOrFirst(['video' => $id]);

        // Hasta dónde llegó, nunca hacia atrás: volver a ver el principio no le quita avance.
        $progreso->segundos = min($video['segundos'], max($progreso->segundos, $datos['segundos']));

        if ($request->boolean('completo') && $progreso->visto_at === null) {
            $progreso->visto_at = now();
            $progreso->segundos = $video['segundos'];
        }

        // touch: aunque no cambie nada, updated_at dice cuándo lo estuvo viendo por última vez.
        $progreso->isDirty() ? $progreso->save() : $progreso->touch();

        return response()->noContent();
    }

    /**
     * Entrega un video del curso. La ruta pasa por el login y por el permiso «ver-video».
     *
     * Solo se sirven los videos de config/curso.php: el número se busca en esa lista y la
     * ruta del archivo se arma desde ella, nunca desde lo que llega en la URL. Admite
     * peticiones por rangos, que es lo que deja adelantar el video.
     */
    public function video(Request $request, string $id): BinaryFileResponse
    {
        $archivo = $this->archivoDelVideo($id);

        abort_if($archivo === null || ! is_file($archivo), 404);

        // El navegador pide «desde el byte N hasta el final». Se le responde con un trozo y
        // él mismo pide el siguiente: así ninguna petición se queda abierta mientras se ve el
        // video (con `php artisan serve`, que atiende de una en una, eso bloqueaba la página).
        if (preg_match('/^bytes=(\d+)-$/', (string) $request->headers->get('Range'), $rango)) {
            $desde = (int) $rango[1];
            $request->headers->set('Range', 'bytes='.$desde.'-'.($desde + self::TROZO - 1));
        }

        return response()->file($archivo, ['Content-Type' => 'video/mp4']);
    }

    private function archivoDelVideo(string $id): ?string
    {
        foreach (config('curso.modulos') as $modulo) {
            foreach ($modulo['videos'] as [$numero, $titulo]) {
                if ($numero === $id) {
                    return implode(DIRECTORY_SEPARATOR, [
                        config('curso.ruta'), $modulo['dir'], "Video {$numero} - {$titulo}.mp4",
                    ]);
                }
            }
        }

        return null;
    }
}
