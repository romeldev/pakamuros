<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetalleObstetrico extends ModelBase
{
    protected $table = 'DetallesAObstetricos';
    protected $primaryKey   = "IdDetalleObstetrico";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'Codigo',
        'FUR',
        'Gestaciones',
        'Parto',
        'Preterminos',
        'Abortos',
        'HijosVivos',
        'Resultado',
        'IdEstado',
        'FechaCreacion'
    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdEstado' => 'integer',
        'IdTipoAntecedente' => 'integer',
        'IdEmpleado' => 'integer',
        'IdPacienteAntecedente' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    
   
}
