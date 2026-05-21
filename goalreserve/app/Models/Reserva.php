<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reserva extends Model
{
    use HasFactory;

    /** Campos que se pueden asignar masivamente */
    /*$fillable para protege la asignación masiva y permitir únicamente campos autorizados.*/
    protected $fillable = [
        'cliente_id',
        'cancha_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'estado'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class); /*relacion con la tabla de clientes*/
    }

    public function cancha()
    {
        return $this->belongsTo(Cancha::class); /*relacion con la tabla de canchas*/
    }

    public function pago()
    {
        return $this->hasOne(Pago::class); /*relacion con la tabla de pagos, una reserva tiene un pago asociado*/
    }
}