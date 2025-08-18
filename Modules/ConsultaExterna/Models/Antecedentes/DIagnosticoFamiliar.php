<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DIagnosticoFamiliar extends ModelBase
{
    protected $table = 'A_familiar_diagnosticos';
    protected $primaryKey   = "IdFamiliarDiagnostico";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetalleFamiliar',
        'IdDiagnostico',
        'FechaAntecedente',
        'MedicacionActual'

    ];

    public $casts = [
        'IdDetalleFamiliar' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date',

    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
