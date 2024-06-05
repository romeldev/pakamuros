<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQSeguimiento extends ModelBase
{
    protected $table = 'CqxRQSeguimientos';
    public $primaryKey = 'IdSeguimiento';

    protected $fillable = [
        'IdTipo',
        'IdCuenta',
        'IdPaciente',
        'IdEspecialidad',
        'IdDiagnostico',
        'IdProcedimiento',
        'IdTipoRiesgo',
        'Apto',
        'DescripcionEKG',
    ];

    protected $casts = [
        'Apto' => 'boolean',
    ];

    public function tipo(){
        return $this->hasOne(RQTipo::class, 'IdTipo', 'IdTipo')->withDefault();
    }

    public function examenFisico()
    {
        return $this->hasOne(RQExamenFisico::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function antecedente()
    {
        return $this->hasOne(RQAntecedente::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function tipoRiesgo()
    {
        return $this->hasOne(RQTipoRiesgo::class, 'IdTipoRiesgo', 'IdTipoRiesgo')->withDefault();
    }
}
