<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha_actividad',
        'fecha_finalizacion',
        'category_id',
    ];
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
