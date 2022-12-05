<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use App\User;

class ExamenFisico extends ModelBase
{
    protected $table = "bs_examenes_fisicos";

    protected $fillable = [
        'peso',
        'talla',
        'presion_diastolica',
        'presion_sistolica',
        'frec_cardiaca',
        'temperatura',
        'acces_venoso_id',
        'especialista_id',
        'observacion',
        'solicitud_id',
    ];

    protected $casts = [
        'especialista_id' => 'integer',
        'acces_venoso_id' => 'integer',
        'solicitud_id' => 'integer',
    ];

    public function getEstadoexamenfisicoIdAttribute()
    {
        return $this->solicitud->estadoexamenfisico_id;
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function especialistaEvalua()
    {
        return $this->belongsTo(User::class,'especialista_id');
    }

    public function accesoVenoso()
    {
        return $this->belongsTo(AccesoVenoso::class,'acces_venoso_id');
    }
}
