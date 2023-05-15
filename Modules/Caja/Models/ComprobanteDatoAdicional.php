<?php

namespace Modules\Caja\Models;

use App\Models\ModelBase;

class ComprobanteDatoAdicional extends ModelBase
{
    protected $table        = "caja_comprobante_adicionales";

    protected $fillable = [
        "IdComprobantePago",
        'fact_doc_id',
        'idsis',
        "IdPreventa",
        "IdOrdenPago",
        "fact_doc_id_receptor",
        "nro_doc_receptor",
        "razon_social_receptor",
    ];

    public function factIdenDoc()
    {
        return $this->belongsTo(FactIdenDoc::class, 'fact_doc_id_receptor');
    }

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'IdComprobantePago');
    }
}
