<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class FactCatalogoPaquete extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.FacturacionCatalogoPaquetes';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'idFactPaquete';


    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [

        'Codigo',
        'Descripcion',

        'idTipoFinanciamiento',

        'FechaCreacion',

        'idUsuario',
        'idEstado',
        'TipoPaquete',
        'IdPuntoCarga',

    ];

    protected $casts = [
        'idTipoFinanciamiento' => 'integer',
        'idUsuario' => 'integer',
        'idEstado' => 'integer',
        'TipoPaquete' => 'integer',
        'IdPuntoCarga' => 'integer',

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idFactPaquete,
                'text'  => $item->Codigo
            ];
        });
    }
    public function saveDaSDta($descripcion)
    {
        // Asigna la descripción al modelo
        $this->descripcion = $descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }

    public function saveData($Codigo, $Descripcion, $idTipoFinanciamiento, $FechaCreacion, $idUsuario, $idEstado, $TipoPaquete, $IdPuntoCarga)
    {


        $this->Codigo = $Codigo;
        $this->Descripcion = $Descripcion;

        $this->idTipoFinanciamiento = $idTipoFinanciamiento;

        $this->FechaCreacion = $FechaCreacion;

        $this->idUsuario = $idUsuario;
        $this->idEstado = $idEstado;
        $this->TipoPaquete = $TipoPaquete;
        $this->IdPuntoCarga = $IdPuntoCarga;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }


    // public function tipoComprobante()
    // {
    //     return $this->belongsTo(TipoComprobante::class, 'IdTipoComprobante', 'id');
    // }
    // public function cajaCaja()
    // {
    //     return $this->belongsTo(CajaCaja::class, 'IdCajaCaja', 'idcaja');
    // }
}
