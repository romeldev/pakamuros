<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DetalleAlergia extends ModelBase
{
    protected $table = 'Detalles_A_Alergias';
    protected $primaryKey   = "IdDetalleAlergia";
    public $timestamps      = false;

    protected $fillable = [
        'IdPacienteAntecedente',
        'IdPaciente',
        'IdAtencion',
        'IdEmpleado',
        'IdTipoAntecedente',
        'IdTipoAlergia',
        'Codigo',
        'Descripcion',
        'IdEstado',
        'FechaCreacion',

    ];

    public $casts = [
        'FechaCreacion' => 'date',
        'IdEstado' => 'integer',
        'IdTipoAntecedente' => 'integer',
        'IdTipoAlergia' => 'integer',
        'IdEmpleado' => 'integer',
        'IdPacienteAntecedente' => 'integer',
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',

    ];

    public function antecedentes()
    {
        return $this->belongsTo(PacienteAntecedentes::class, 'IdPacienteAntecedente', 'IdPacienteAntecedente')->withDefault();
    }
    public function tipoAlergia()
    {
        return $this->belongsTo(TipoAlergia::class, 'IdTipoAlergia', 'IdTipoAlergia')->withDefault();
    }
}
