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
        'IdTipoInatrumento',
      
    ];

    protected $casts = [
        'IdTipoInatrumento' => 'integer',
    ];
    public function tipo()
    {
        return $this->belongsTo(TipoIntrumentoQuirurgico::class, 'IdTipoInatrumento','IdTipoInatrumento');
    }


}
