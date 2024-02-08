<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class PaqueteDocumento extends ModelBase {

    protected $table = 'FirmaPaquetesDocumentos';

    protected $primaryKey = 'IdPaqueteDocumento';

    public $timestamps = false;

    protected $fillable = [
        'IdPaquete',
        'IdDocumento',
    ];

    protected $casts = [
        'IdPaquete' => 'integer',
        'IdDocumento' => 'integer',
    ];

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'IdPaquete','IdPaquete');
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class, 'IdDocumento','IdDocumento');
    }
}
