<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;


/*El servio es un alias vinculado a la tabla especialidades */
class InventarioCabecera  extends ModelSIGH
{
    protected $table = 'farmInventarioCabecera';

    protected $primaryKey = 'idInventario';
    
    protected $fillable = [
        'idInventario',
        'idProducto',
        'Cantidad',
        'Precio',
        'Total',
        'CantidadSaldo',
        'CantidadFaltante',
        'CantidadSobrante',
        
    ];
    protected $casts = [
        'idTipoInventario' => 'integer',
        'idProducto' => 'integer',
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
        'CantidadSaldo' => 'integer',
        'CantidadFaltante' => 'integer',
        'CantidadSobrante' => 'integer',
          
    
    ];
    public function catalogoBienInsumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'idProducto');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoInventario,
                'text'  => $item->Cantidad,
            ];
        });
    }

    public function saveData($request){                  
             
        $this->Cantidad=$request->Cantidad;                  
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
