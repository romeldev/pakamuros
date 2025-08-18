<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DiagnosticoGinecologico extends ModelBase
{
    protected $table = 'A_ginecologico_diagnosticos';
    protected $primaryKey   = "IdGinecologicoDiagnostico";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetalleGinecologico',
        'IdDiagnostico',
        'FechaAntecedente',
        'MedicacionActual'
    ];

    public $casts = [
        'IdDetalleGinecologico' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date',

    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
