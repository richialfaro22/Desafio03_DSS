<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cliente extends Model
{
    use HasFactory;
    /** Campos que se pueden asignar masivamente */
    /*$fillable para protege la asignación masiva y permitir únicamente campos autorizados.*/
    protected $fillable = [
        'nombre',
        'telefono',
        'correo'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class); /*relacion con la tabla de reservas*/
    }
}