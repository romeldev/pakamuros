<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class KardexSolucionInsumo extends ModelBase {
    protected $table = 'EnfKardexSolucionInsumos';
    protected $primaryKey = 'IdSolucionInsumo';
    public $timestamps = false;

    protected $fillable = [
        'IdSolucion',
        'IdInsumo',
        'Cantidad',
        'Unidad',
        'Precio',
        'Total',
    ];

    protected $casts = [
        'IdSolucion' => 'integer',
        'IdInsumo' => 'integer',
        'Cantidad' => 'float',
        'Precio' => 'float',
        'Total' => 'float',
    ];

    public function solucion()
    {
        return $this->belongsTo(KardexSolucion::class, 'IdSolucion')->withDefault();
    }

    public function insumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdInsumo', 'IdProducto');
    }


    public function saveData($data)
    {
        $exits = isset($this->IdSolucionInsumo);
        $this->IdSolucion = $data['IdSolucion'];
        $this->IdInsumo = $data['IdInsumo'];
        $this->Cantidad = $data['Cantidad'];
        $this->Unidad = $data['Unidad'];
        $this->Precio = $data['Precio'];
        $this->Total = $data['Cantidad'] * $data['Precio'];
        $this->save();

        $json = $exits ?  json_encode($this->getChanges()) : $this->toJson();
        $accion = $exits ? 'ACTUALIZO' : 'REGISTRO';
        auditStore($this, $accion, null, $json);
        return $this;
    }

    public function deleteData()
    {
        $json = $this->toJson();
        $this->delete();
        auditStore($this, 'ELIMINO', null, $json);
        return true;
    }
}

