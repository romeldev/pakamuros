<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SetMaterialesDetalles extends ModelBase
{

    protected $table = 'cqx_SetMaterialesDetalles';

    protected $primaryKey = 'IdSetMaterialesDetalles';

    public $timestamps = false;

    protected $fillable = [
        'IdSetMateriales',
       // 'IdInstrumento',
       // 'IdTipoInstrumento',
      //  'IdProcedencia',
        'Cantidad',
        'Contenido',
        'Observaciones',
        'Nombre',
        'FechaCreacion',
        'TotalPiezas',
        'IdInstrumentoEnfermeria',
    ];

    protected $casts = [
        'IdSetMateriales' => 'integer',
        //'IdInstrumento' => 'integer',
        //'IdTipoInstrumento' => 'integer',
        'IdInstrumentoEnfermeria' => 'integer',
      //  'IdProcedencia' => 'integer',
        'FechaCreacion' => 'datetime',
    ];

    public function setMateriales()
    {
        return $this->belongsTo(SetMaterialesQuirurgicos::class, 'IdSetMateriales', 'IdSetMateriales');
    }
    // public function procedencias()
    // {
    //     return $this->belongsTo(Procedencia::class, 'IdProcedencia', 'IdProcedencia');
    // }
    // public function instrumentos()
    // {
    //     return $this->belongsTo(InstrumentosQuirurgicos::class, 'IdInstrumento', 'IdInstrumento');
    // }
    // public function tipos()
    // {

    //     return $this->belongsTo(TipoIntrumentoQuirurgico::class, 'IdTipoInstrumento', 'IdTipoInstrumento');
    // }
    public function instrumentosEnfermeria()
    {

        return $this->belongsTo(InstrumentoEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }

 

    public function deleteData()
    {
        return $this->delete();
    }
}
