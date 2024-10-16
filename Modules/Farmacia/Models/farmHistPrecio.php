<?php

namespace Modules\Farmacia\Models;

use App\User;
use App\Models\Servicio;
use App\Models\ModelSIGH;
use Illuminate\Support\Facades\Log;


class farmHistPrecio extends ModelSIGH
{
    protected $table = 'farmHistPrecio';
    protected $primaryKey = 'idHistPrecio';

    protected $fillable = [
        'idHistPrecio',
        'idProducto',
        'fecha',
        'PrecioCompra',
        'PrecioDistribucion',
        'PrecioVenta',
        'PrecioDonacion',
        'IdUsuario'
    ];

    public $casts = [
        'idHistPrecio' => 'integer',
    ];
    
    public function catalogo()
    {
        return $this->hasOne(Precio::class, 'IdProducto', 'idProducto');
    }

    public function saveData($request)
    {
        // $this->IdProducto = $request->IdProducto;

       $this->idProducto = $request->idProducto;
       $this->PrecioCompra = $request->PrecioCompra;
       $this->PrecioDistribucion = $request->PrecioDistribucion;
       $this->PrecioVenta = $request->PrecioVenta;
       $this->PrecioDonacion = $request->PrecioDonacion;
       $this->save();

    //    $catalogo = new Precio();
    // //    $catalogo->Codigo = $request->Codigo;
    // //    $catalogo->Nombre = $request->Nombre;
    //    $catalogo->idTipoSalidaBienInsumo = $request->idTipoSalidaBienInsumo;
    //    $catalogo->save(); // Guardar el precio en la tabla farmHisPrecio
       Log::info('Datos del request: ', $request->all()); // Para ver todos los datos recibidos

       
        return $this;
    }
 

}
