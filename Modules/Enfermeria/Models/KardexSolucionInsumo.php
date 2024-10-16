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

    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdInsumo', 'IdProducto');
    }


    public function saveData($data)
    {
        $exits = isset($this->IdItem);
        $this->IdSolucion = $data['IdSolucion'];
        $this->IdInsumo = $data['IdInsumo'];
        $this->Cantidad = $data['Cantidad'];
        $this->Precio = $data['Precio'];
        $this->Total = $data['Total'];

        auditStore($this, $exits ? 'ACTUALIZO' : 'REGISTRO');
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

