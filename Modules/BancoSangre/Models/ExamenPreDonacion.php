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
        "plaquetas",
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

    public function tomoPrueba()
    {
        return $this->belongsTo(User::class, 'tomo_prueba_id', 'IdEmpleado');
    }

    public function validoPrueba()
    {
        return $this->belongsTo(User::class, 'valido_prueba_id');
    }

    public function storeOrUpdate(array $data)
    {
        $option = needle($data);
        $this->solicitud_id = $option->SolicitudId;
        $this->tomo_prueba_id = $option->TomoPruebaId;
        $this->valido_prueba_id = $option->ValidoPruebaId;
        $this->grupo_sanguineo = $option->GrupoSanguineo;
        $this->factor_rh = $option->FactorRh;
        $this->titulacion = $option->Titulacion;
        $this->score = $option->Score;
        $this->hemoglobina = $option->Hemoglobina;
        $this->hematocrito = $option->Hematocrito;
        $this->fenotipo_id = $option->FenotipoId;
        $this->plaquetas = $option->Plaquetas;
        $this->save();

        //update solicitud
        $this->solicitud->diferido = $option->Diferido;
        $this->solicitud->motivo_diferido = $option->MotivoDiferido;
        $this->solicitud->save();

        if ($option->AccesVenosoId) {
            $this->solicitud->examenFisico->acces_venoso_id = $option->AccesVenosoId;
            $this->solicitud->examenFisico->save();
        }

        return $this;
    }
}
