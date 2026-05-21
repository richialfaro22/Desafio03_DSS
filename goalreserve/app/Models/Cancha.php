<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cancha extends Model
{
    use HasFactory;

    /** Campos que se pueden asignar masivamente */
    /*$fillable para protege la asignación masiva y permitir únicamente campos autorizados.*/
    protected $fillable = [
        'nombre',
        'tipo_cancha_id',
        'precio_hora',
        'estado'
    ];

    public function reservas()
    {
        return $this->hasMany(Reserva::class); /*relacion con la tabla de reservas*/
    }

    public function tipoCancha()
    {
        return $this->belongsTo(TipoCancha::class); /*relacion con la tabla tipo cancha */
    }
}