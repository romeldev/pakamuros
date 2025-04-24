<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SetEquipoRopaDetalles extends ModelBase
{

    protected $table = 'cqx_SetEquipoRopaDetalles';

    protected $primaryKey = 'IdSetEquipoRopaDetalles';

    public $timestamps = false;

    protected $fillable = [
        'IdSetEquipoRopa',
        //'IdInstrumento',
      //  'IdTipoInstrumento',
        'Cantidad',
        'Contenido',
        'Observaciones',
        'Nombre',
        'FechaCreacion',
        'TotalPiezas',
        'Procedencia',
        'IdInstrumentoEnfermeria',
    ];

    protected $casts = [
        'IdSetEquipoRopa' => 'integer',
      //  'IdInstrumento' => 'integer',
      //  'IdTipoInstrumento' => 'integer',
        'IdInstrumentoEnfermeria' => 'integer',
        'FechaCreacion' => 'datetime',
    ];

    public function setMateriales()
    {
        return $this->belongsTo(SetEquipoRopa::class, 'IdSetEquipoRopa', 'IdSetEquipoRopa');
    }
    // public function instrumentos()
    // {
    //     return $this->belongsTo(InstrumentosQuirurgicos::class, 'IdInstrumento', 'IdInstrumento');
    // }
    public function tipos()
    {

        return $this->belongsTo(TipoIntrumentoQuirurgico::class, 'IdTipoInstrumento', 'IdTipoInstrumento');
    }
    public function instrumentosEnfermeria()
    {

        return $this->belongsTo(InstrumentoEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
    // public function procedencias()
    // {
    //     return $this->belongsTo(Procedencia::class, 'IdProcedencia','IdProcedencia');
    // }

 

    public function deleteData()
    {
        return $this->delete();
    }
}
