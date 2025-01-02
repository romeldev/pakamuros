<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CajaCaja extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.CajaCaja';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdCaja';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'Codigo',
        'Descripcion',
        'loginPC',
        'ImpresoraDefault',
        'Impresora2',
        'idTipoComprobante',
        'SerieImpresoraDefault',
        'SerieImpresora2',
    ];

    protected $casts = [
        'idTipoComprobante' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCaja,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->Codigo = $request->Codigo;
        $this->Descripcion = $request->Descripcion;
        $this->loginPC = $request->loginPC;
        $this->ImpresoraDefault = $request->ImpresoraDefault;
        $this->Impresora2 = $request->Impresora2;

        $this->idTipoComprobante = $request->idTipoComprobante;
        $this->SerieImpresoraDefault = $request->SerieImpresoraDefault;
        $this->SerieImpresora2 = $request->SerieImpresora2;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }


    public function tipoComprobante()
    {                                                   //actual            pk de la otra tabla
        return $this->belongsTo(TipoComprobante::class, 'idTipoComprobante', 'IdTipoComprobante');
    }

    public function numeroDocumento()
    {
        return $this->hasMany(NumeroDocumento::class, 'IdCaja', 'IdNumDocumento');
    }

}
