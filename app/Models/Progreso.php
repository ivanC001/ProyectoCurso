<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Hasta dónde llegó una persona en un video del curso.
 */
#[Fillable(['video', 'segundos', 'visto_at'])]
class Progreso extends Model
{
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'segundos' => 'integer',
            'visto_at' => 'datetime',
        ];
    }
}
