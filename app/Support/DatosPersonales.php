<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Los datos personales de «Mi perfil» y de «Completa tus datos»: cómo se limpian y se validan.
 */
class DatosPersonales
{
    /**
     * Valida los datos personales que vengan en la petición y los devuelve limpios.
     * Con $obligatorios, el nombre completo y el documento no pueden quedar vacíos.
     *
     * @return array<string, string|null>
     */
    public static function validar(Request $request, bool $obligatorios = false, array $reglasExtra = []): array
    {
        // El documento sin puntos ni espacios; el teléfono sin espacios a los lados.
        $request->merge([
            'numero_documento' => preg_replace('/[\s.]+/', '', (string) $request->input('numero_documento')) ?: null,
            'telefono' => trim((string) $request->input('telefono')) ?: null,
        ]);

        $requerido = $obligatorios ? 'required' : 'nullable';

        $datos = $request->validate($reglasExtra + [
            'telefono' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{7,20}$/'],
            'nombre_completo' => [$requerido, 'string', 'max:255'],
            'tipo_documento' => [$requerido, 'required_with:numero_documento', Rule::in(array_keys(User::TIPOS_DOCUMENTO))],
            'numero_documento' => [$requerido, 'required_with:tipo_documento', 'string', 'max:30', 'regex:/^[A-Za-z0-9-]+$/'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
        ], [
            'telefono.regex' => 'Escribe el teléfono solo con números (puede empezar con +).',
            'numero_documento.regex' => 'Escribe el número de documento solo con números y letras.',
            'nombre_completo.required' => 'Escribe tu nombre completo.',
            'tipo_documento.required' => 'Elige el tipo de documento.',
            'tipo_documento.required_with' => 'Elige el tipo de documento.',
            'numero_documento.required' => 'Escribe el número de documento.',
            'numero_documento.required_with' => 'Escribe el número de documento.',
            'tipo_documento.in' => 'Elige un tipo de documento de la lista.',
        ], [
            'name' => 'nombre',
            'nombre_completo' => 'nombre completo',
        ]);

        return array_map(fn ($valor) => is_string($valor) ? trim($valor) : $valor, $datos);
    }
}
