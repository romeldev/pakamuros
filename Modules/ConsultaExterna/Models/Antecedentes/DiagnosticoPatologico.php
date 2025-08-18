<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DiagnosticoPatologico extends ModelBase
{
    protected $table = 'A_patologico_diagnosticos';
    protected $primaryKey   = "IdPatologicoDiagnostico";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetallePatologico',
        'IdDiagnostico',
        'FechaAntecedente',
        'MedicacionActual'
    ];

    public $casts = [
        'IdDetallePatologico' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date',

    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
