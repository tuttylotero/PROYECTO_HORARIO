<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
    ];
    public function students():HasMany
    {
        return $this->hasMany(Student::class);
    }
}
