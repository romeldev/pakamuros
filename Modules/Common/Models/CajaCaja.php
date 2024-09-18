<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class CajaCaja extends Model
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'caja_caja';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'idcaja';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'codigo',
        'descripcion',
        'loginPC',
        'impresoraDefault',
        'impresora2',
        'IdTipoComprobante',
        'serieImpresoraDefault',
        'serieImpresora2',
    ];

    protected $casts = [
        'IdTipoComprobante' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idcaja,
                'text'  => $item->descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->codigo = $request->codigo;
        $this->descripcion = $request->descripcion;
        $this->loginPC = $request->loginPC;
        $this->impresoraDefault = $request->impresoraDefault;
        $this->impresora2 = $request->impresora2;

        $this->IdTipoComprobante = $request->IdTipoComprobante;
        $this->serieImpresoraDefault = $request->serieImpresoraDefault;
        $this->serieImpresora2 = $request->serieImpresora2;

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

    public function numeroDocumento()
    {
        return $this->hasMany(NumeroDocumento::class, 'IdCajaCaja', 'idcaja');
    }

}
