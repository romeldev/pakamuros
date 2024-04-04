<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoSubsector;

/*El servio es un alias vinculado a la tabla especialidades */
class DetalleInventario  extends ModelSIGH
{
    protected $table = 'farmInventarioDetalle';

    protected $primaryKey = 'idInventario';
    
    protected $fillable = [
        'idInventario',
        'idProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Cantidad',
        'Precio',
        'RegistroSanitario',
        'CantidadSaldo',
        'CantidadFaltante',
        'CantidadSobrante',
        'EsHistoricoSaldo',

     
        
    ];
    protected $casts = [
        'idInventario'=>'integer',
        'idProducto'=>'integer',
        'Lote'=>'string',
        'FechaVencimiento'=>'datetime',
        'IdTipoSalidaBienInsumo'=>'integer',
        'Cantidad'=>'integer',
        'Precio'=>'float',
        'RegistroSanitario'=>'string',
        'CantidadSaldo'=>'integer',
        'CantidadFaltante'=>'integer',
        'CantidadSobrante'=>'integer',
        'EsHistoricoSaldo'=>'integer',

             
    
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idInventario,
                'text'  => $item->Lote,
            ];
        });
    }

    public function saveData($request){                  
             
        $this->Lote=$request->Lote;   
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 

}
