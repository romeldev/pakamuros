<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class InstrumentosQuirurgicos extends ModelBase {

    protected $table = 'cqx_instrumentos';

    protected $primaryKey = 'IdInstrumento';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'IdTipoInsttrumento',
      
    ];

    protected $casts = [
        'IdTipoInsttrumento' => 'integer',
    ];
    public function tipo()
    {
        return $this->belongsTo(TipoIntrumentoQuirurgico::class, 'IdTipoInstrumento','IdTipoInstrumento');
    }


}
