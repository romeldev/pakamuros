<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class NumeroDocumento extends Model
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'caja_numero_documento';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'idNumDocumento';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [

        'IdCajaCaja',
        'IdTipoComprobante',

        'nroSerie',
        'nroDocumento',
        'nroDocInicial',
        'nroDocFinal',

        'seImprime',
        'facturaSinIGV',
    ];

    protected $casts = [
        'IdCajaCaja' => 'integer',
        'IdTipoComprobante' => 'integer',

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idNumDocumento,
                'text'  => $item->nroDocumento
            ];
        });
    }

    public function saveData($request)
    {
        $this->IdCajaCaja = $request->IdCajaCaja;
        $this->IdTipoComprobante = $request->IdTipoComprobante;

        $this->nroSerie = $request->nroSerie;
        $this->nroDocumento = $request->nroDocumento;
        $this->nroDocInicial = $request->nroDocInicial;
        $this->nroDocFinal = $request->nroDocFinal;
        $this->seImprime = $request->seImprime;
        $this->facturaSinIGV = $request->facturaSinIGV;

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
        return $this->belongsTo(TipoComprobante::class, 'IdTipoComprobante', 'id');
    }
    public function cajaCaja()
    {
        return $this->belongsTo(CajaCaja::class, 'IdCajaCaja', 'idcaja');
    }
}
