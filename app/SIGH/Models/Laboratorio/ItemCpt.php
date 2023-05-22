<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Awobaz\Compoships\Compoships;

class ItemCpt extends ModelSIGH {

    use Compoships;

    protected $table = 'LabItemsCpt';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idProductoCpt',    //PK
        'ordenXresultado',  //PK
        'idGrupo',
        'idItemGrupo',
        'idItem',
        'ValorSiEsCombo',
        'ValorReferencial',
        'Metodo',
        'SoloNumero',
        'SoloTexto',
        'SoloCombo',
        'SoloCheck',
    ];

    protected $casts = [
        'idProductoCpt' => 'integer',
        'ordenXresultado' => 'integer',
        'idGrupo' => 'integer',
        'idItemGrupo' => 'integer',
        'idItem' => 'integer',

        'SoloNumero' => 'boolean',
        'SoloTexto' => 'boolean',
        'SoloCombo' => 'boolean',
        'SoloCheck' => 'boolean',
    ];
    
    public function itemGrupo()
    {
        return $this->belongsTo(ItemGrupo::class, 'idItemGrupo', 'idItemGrupo');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'idItem', 'idItem');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'idGrupo', 'idGrupo');
    }
    
    public function productoCpt()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProductoCpt', 'IdProducto');
    }
}