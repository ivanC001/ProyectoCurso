<?php

namespace App\Http\Controllers;

use App\Support\DatosPersonales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * «Completa tus datos»: aparece cada vez que alguien inicia sesión mientras le falten el nombre
 * completo o el documento (ver App\Http\Middleware\PedirDatos). Se puede saltar; en ese caso se
 * le vuelve a pedir la próxima vez que entre.
 */
class DatosController extends Controller
{
    /** La marca en la sesión que dice «a esta persona hay que pedirle sus datos». */
    public const MARCA = 'pedir_datos';

    public function pedir(Request $request): View|RedirectResponse
    {
        if ($request->user()->datosCompletos()) {
            $request->session()->forget(self::MARCA);

            return redirect()->intended(route('curso'));
        }

        return view('datos', ['usuario' => $request->user()]);
    }

    public function guardar(Request $request): RedirectResponse
    {
        $request->user()->fill(DatosPersonales::validar($request, obligatorios: true))->save();
        $request->session()->forget(self::MARCA);

        return redirect()->intended(route('curso'))->with('ok', 'Gracias, tus datos quedaron guardados.');
    }

    /** «Ahora no»: sigue a donde iba; se le pedirán otra vez la próxima vez que inicie sesión. */
    public function saltar(Request $request): RedirectResponse
    {
        $request->session()->forget(self::MARCA);

        return redirect()->intended(route('curso'));
    }
}
