<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class EquipoBiomedicosDetalles extends ModelBase
{

    protected $table = 'cqx_EquiposBiomedicosDetalles';

    protected $primaryKey = 'IdEquipoBiomedicoDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdInstrumentoEnfermeria',
        'Cantidad',
        'Observaciones',
        'Nombre',
        'TotalPiezas',
        'FechaCreacion',
    ];

    protected $casts = [
        'IdInstrumentoEnfermeria' => 'integer',
        'FechaCreacion' => 'datetime',
    ];

   
    public function instrumentosEnfermeria()
    {

        return $this->belongsTo(InstrumentoEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
   

    public function deleteData()
    {
        return $this->delete();
    }
}
