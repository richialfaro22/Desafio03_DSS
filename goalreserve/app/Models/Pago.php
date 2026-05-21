<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pago extends Model
{
    use HasFactory;

    /** Campos que se pueden asignar masivamente */
    /*$fillable para protege la asignación masiva y permitir únicamente campos autorizados.*/
    protected $fillable = [
        'reserva_id',
        'monto',
        'metodo_pago',
        'estado_pago'
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class); /*relacion con la tabla de reservas*/
    }
}