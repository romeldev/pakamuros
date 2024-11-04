<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class NumeroDocumento extends ModelSIGH
{
    use HasCompositePrimaryKey;
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.CajaNroDocumento';

    // Definir las claves primarias compuestas
    protected $primaryKey = ['IdCaja', 'IdTipoComprobante'];
    // Definir que no hay un campo auto-incremental
    public $incrementing = false;
    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [

        'IdCaja',
        'IdTipoComprobante',

        'NroSerie',
        'NroDocumento',
        'NroDocumentoInicial',
        'NroDocumentoFinal',

        'SeImprime',
        'FacturaSinIGV',
    ];

    protected $casts = [
        'IdCaja' => 'integer',
        'IdTipoComprobante' => 'integer',

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdNumDocumento,
                'text'  => $item->NroDocumento
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdCaja = $request->IdCaja;
        $this->IdTipoComprobante = $request->IdTipoComprobante;

        $this->NroSerie = $request->NroSerie;
        $this->NroDocumento = $request->NroDocumento;
        $this->NroDocumentoInicial = $request->NroDocumentoInicial;
        $this->NroDocumentoFinal = $request->NroDocumentoFinal;
        $this->SeImprime = $request->SeImprime;
        $this->FacturaSinIGV = $request->FacturaSinIGV;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }


    public function tipoComprobante()
    {
        return $this->belongsTo(TipoComprobante::class, 'IdTipoComprobante', 'IdTipoComprobante');
    }
    public function cajaCaja()
    {
        return $this->belongsTo(CajaCaja::class, 'IdCaja', 'IdCaja');
    }
}
