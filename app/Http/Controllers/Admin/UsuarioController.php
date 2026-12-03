<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Curso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * El panel: quién tiene cuenta, quién puede ver el curso y cuánto lleva cada uno.
 */
class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $usuarios = User::query()
            ->when($buscar !== '', fn ($consulta) => $consulta->where(
                fn ($consulta) => $consulta
                    ->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%")
            ))
            // Videos terminados, contando solo los que siguen en config/curso.php.
            ->withCount(['progresos as vistos' => fn ($consulta) => $consulta
                ->whereNotNull('visto_at')
                ->whereIn('video', Curso::ids())])
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.usuarios.index', [
            'usuarios' => $usuarios,
            'buscar' => $buscar,
            'total' => User::count(),
            'conAcceso' => User::where('tiene_acceso', true)->orWhere('es_admin', true)->count(),
            'totalVideos' => Curso::total(),
        ]);
    }

    /**
     * El detalle de una persona: su avance video por video, cuándo entró y su cuenta.
     */
    public function show(User $usuario): View
    {
        $videos = Curso::videos();
        $progresos = $usuario->progresos()->whereIn('video', array_keys($videos))->get()->keyBy('video');

        $modulos = [];
        foreach ($videos as $id => $video) {
            $modulos[$video['modulo']]['nombre'] ??= $video['moduloNombre'];
            $modulos[$video['modulo']]['videos'][] = $video + ['progreso' => $progresos->get($id)];
        }

        return view('admin.usuarios.show', [
            'usuario' => $usuario,
            'modulos' => $modulos,
            'vistos' => $progresos->whereNotNull('visto_at')->count(),
            'totalVideos' => count($videos),
            'ultimo' => $progresos->sortByDesc('updated_at')->first(),
            'videos' => $videos,
        ]);
    }

    public function create(): View
    {
        // Lo normal es crear la cuenta cuando la persona ya pagó, así que llega con acceso.
        return view('admin.usuarios.form', ['usuario' => new User(['tiene_acceso' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        $usuario = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => $datos['password'],
            'tiene_acceso' => $request->boolean('tiene_acceso'),
            'es_admin' => $request->boolean('es_admin'),
        ]);

        return redirect()->route('admin.usuarios.index')->with('ok',
            "Cuenta creada para {$usuario->name}. Envíale su correo y la contraseña que pusiste.");
    }

    public function edit(User $usuario): View
    {
        return view('admin.usuarios.form', ['usuario' => $usuario]);
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $this->validar($request, $usuario);
        $esUnoMismo = $usuario->is($request->user());

        $usuario->fill([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'tiene_acceso' => $request->boolean('tiene_acceso'),
            // Nadie se quita a sí mismo el permiso de administrador: se quedaría fuera del panel.
            'es_admin' => $esUnoMismo ? true : $request->boolean('es_admin'),
        ]);

        $cambioClave = filled($datos['password'] ?? null);
        if ($cambioClave) {
            $usuario->password = $datos['password'];
        }

        $usuario->save();

        if ($cambioClave) {
            // Si alguien más conocía la contraseña anterior, deja de estar dentro.
            $this->cerrarSesiones($usuario);
        }

        return redirect()->route('admin.usuarios.index')->with('ok', "Se guardaron los cambios de {$usuario->name}.");
    }

    /**
     * Da o quita el acceso al curso con un clic desde la lista.
     */
    public function acceso(User $usuario): RedirectResponse
    {
        $usuario->update(['tiene_acceso' => ! $usuario->tiene_acceso]);

        return back()->with('ok', $usuario->tiene_acceso
            ? "{$usuario->name} ya puede ver el curso."
            : "{$usuario->name} ya no puede ver el curso.");
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return back()->withErrors(['usuario' => 'No puedes eliminar tu propia cuenta.']);
        }

        $this->cerrarSesiones($usuario);
        $usuario->delete();

        return redirect()->route('admin.usuarios.index')->with('ok', "Se eliminó la cuenta de {$usuario->name}.");
    }

    /**
     * @return array{name: string, email: string, password?: string|null}
     */
    private function validar(Request $request, ?User $usuario = null): array
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($usuario)],
            'password' => [$usuario ? 'nullable' : 'required', 'string', Password::min(8)],
            'tiene_acceso' => ['boolean'],
            'es_admin' => ['boolean'],
        ]);
    }

    /**
     * Saca a la persona de todos los dispositivos donde tenga la sesión abierta
     * (menos de esta, si es uno mismo quien se cambia la contraseña).
     */
    private function cerrarSesiones(User $usuario): void
    {
        $usuario->setRememberToken(Str::random(60));
        $usuario->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $usuario->getKey())
                ->where('id', '!=', session()->getId())
                ->delete();
        }
    }
}
