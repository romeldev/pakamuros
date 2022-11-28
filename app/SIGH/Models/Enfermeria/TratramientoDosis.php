<?php

namespace App\SIGH\Models\Enfermeria;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\RecetaDetalleView;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class TratramientoDosis extends ModelSIGH {

    use HasCompositePrimaryKey, Compoships;

    protected $table = 'Enfermeria_TratamientoDosis';

    protected $primaryKey   = ['IdCuentaAtencion', 'IdVisita'];

    public $incrementing = false;

    protected $fillable = [
        'IdCuentaAtencion',
        'IdVisita',
        'IdDiaVisita',
        'IdReceta',
        'IdItem',
        'Dosis',
        'DatoProrenata',
    ];

    protected $casts = [
        'IdCuentaAtencion' => 'integer',
        'IdVisita' => 'integer',
        'IdDiaVisita' => 'integer',
        'IdReceta' => 'integer',
        'IdItem' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdItem', 'IdProducto');
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'IdReceta', 'idReceta');
    }

    public function recetaDetalle()
    {
        return $this->hasOne(RecetaDetalle::class,
            [ 'idReceta', 'idItem' ],
            [ 'IdReceta', 'IdItem' ],
        );
    }
}
