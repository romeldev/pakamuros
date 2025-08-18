<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\CatalogoServicio;
use Modules\CentroQuirurgico\Models\CatalogoDiagnostico;

class ProcedimientoQuirurgico extends ModelBase
{
    protected $table = 'A_quirurgico_procedimientos';
    protected $primaryKey   = "IdQuirurgicoProcedimiento";
    public $timestamps      = false;

    protected $fillable = [
        'IdDetalleQuirurgico',
        'IdProducto',
        'IdDiagnostico',
        'Tipo',
        'EstablecimientoProcedimiento',
        'FechaAntecedente'
    ];

    public $casts = [
        'IdDetalleQuirurgico' => 'integer',
        'IdProducto' => 'integer',
        'IdDiagnostico' => 'integer',
        'FechaAntecedente' => 'date'
    ];

    public function procedimiento()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto')->withDefault();
    }

    public function diagnostico()
    {
        return $this->belongsTo(CatalogoDiagnostico::class, 'IdDiagnostico', 'IdDiagnostico')->withDefault();
    }
}
