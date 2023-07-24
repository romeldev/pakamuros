<?php

namespace Modules\BancoSangre\Models;

use App\Models\ModelBase;
use App\User;

class ExamenPreDonacion extends ModelBase
{
    protected $table = "bs_examenes_pre_donacion";

    protected $fillable = [
        "solicitud_id",
        "tomo_prueba_id",
        "valido_prueba_id",
        // "gruposanguineo_id",
        "grupo_sanguineo",
        "factor_rh",
        "titulacion",
        "score",
        "hemoglobina",
        "hematocrito",
        "fenotipo_id",
    ];

    protected $casts = [
        'tomo_prueba_id'     => 'integer',
        'valido_prueba_id'   => 'integer',
        'gruposanguineo_id'  => 'integer',
        'fenotipo_id'        => 'integer',
        'solicitud_id'       => 'integer',
        'hematocrito'        => 'float',
        'hemoglobina'        => 'float',
        'titulacion'         => 'float',
        'score'              => 'float',
    ];

    public function getDiferidoAttribute()
    {
        return $this->solicitud->diferido;
    }

    public function getMotivoDiferidoAttribute()
    {
        return $this->solicitud->motivo_diferido;
    }

    public function getAccesVenosoIdAttribute()
    {
        return optional($this->solicitud->examenFisico)->acces_venoso_id;
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class);
    }

    public function fenotipo()
    {
        return $this->belongsTo(Fenotipo::class);
    }

    public function tomoPrueba(){
        return $this->belongsTo(User::class, 'tomo_prueba_id','IdEmpleado');
    }

    public function validoPrueba(){
        return $this->belongsTo(User::class, 'valido_prueba_id');
    }
}
