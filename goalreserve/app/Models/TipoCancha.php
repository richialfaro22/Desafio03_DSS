<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TipoCancha extends Model
{
    use HasFactory;

    /** Campos que se pueden asignar masivamente */
    /*$fillable para protege la asignación masiva y permitir únicamente campos autorizados.*/
    protected $fillable = [
        'nombre'
    ];

    public function canchas()
    {
        return $this->hasMany(Cancha::class); /*relacion con la tabla de canchas, un tipo de cancha puede tener muchas canchas asociadas*/
    }
}