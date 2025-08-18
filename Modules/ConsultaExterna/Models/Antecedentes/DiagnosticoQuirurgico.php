<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoServicio;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class DiagnosticoQuirurgico extends ModelBase
{
    protected $table = 'A_quirurgico_diagnosticos';
    protected $primaryKey   = "IdQuirurgicoDiagnostico";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetalleQuirurgico',
        'IdDiagnostico',
        'FechaAntecedente',
        'MedicacionActual'
    ];

    public $casts = [
        'IdDetalleQuirurgico' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date',

    ];

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }

}
