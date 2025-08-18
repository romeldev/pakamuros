<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DiagnosticoNeuro extends ModelBase
{
    protected $table = 'A_Neuro_diagnosticos';
    protected $primaryKey   = "IdNeuroDiagnostico";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetalleNeuro',
        'IdDiagnostico',
        'FechaAntecedente',
        'MedicacionActual'
    ];

    public $casts = [
        'IdDetalleNeuro' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date',

    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
