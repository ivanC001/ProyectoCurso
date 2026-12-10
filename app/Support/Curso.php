<?php

namespace App\Support;

/**
 * La lista de videos de config/curso.php, en el orden del curso y con la duración en segundos.
 */
class Curso
{
    /**
     * @return array<string, array{id: string, titulo: string, dur: string, segundos: int, modulo: int, moduloNombre: string}>
     */
    public static function videos(): array
    {
        $videos = [];

        foreach (config('curso.modulos') as $i => $modulo) {
            foreach ($modulo['videos'] as [$id, $titulo, $dur]) {
                [$min, $seg] = array_map('intval', explode(':', $dur));

                $videos[$id] = [
                    'id' => $id,
                    'titulo' => $titulo,
                    'dur' => $dur,
                    'segundos' => $min * 60 + $seg,
                    'modulo' => $i + 1,
                    'moduloNombre' => $modulo['nombre'],
                ];
            }
        }

        return $videos;
    }

    /** @return list<string> */
    public static function ids(): array
    {
        return array_keys(self::videos());
    }

    /**
     * Los videos que se ven sin acceso al curso (config/curso.php → libres).
     *
     * @return list<string>
     */
    public static function libres(): array
    {
        return array_values(array_intersect(config('curso.libres', []), self::ids()));
    }

    public static function total(): int
    {
        return count(self::videos());
    }

    /** «1:05» a partir de 65 segundos. */
    public static function reloj(int $segundos): string
    {
        return intdiv($segundos, 60).':'.str_pad((string) ($segundos % 60), 2, '0', STR_PAD_LEFT);
    }
}
