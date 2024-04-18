<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;
use App\Models\ModelSIGH;
use FarmEstadoInventario;


use Awobaz\Compoships\Compoships;
//use Modules\Farmacia\Models\Almacen;
//use App\SIGH\Models\Common\FarmAlmacen;
use App\Models\Farmacia\FarmAlmacen;
use Modules\Farmacia\Models\TipoInventario;
use Modules\Farmacia\Models\EstadoInventario;
use Modules\Farmacia\Models\DetalleInventario;
use Modules\Farmacia\Models\InventarioCabecera;


class Inventario extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmInventario";
    protected $primaryKey   = "idInventario";
    public $incrementing    = false;

    protected $fillable = [
        'idInventario',
        'idAlmacen',
        'numeroInventario',
        'FechaCierre',
        'FechaCreacion',
        'FechaModificacion',
        'idEstadoInventario',
        'idUsuario',
        'idTipoInventario'
    ];

    protected $casts = [
        'idInventario' => 'integer',
        'idAlmacen' => 'integer',
        'numeroInventario' => 'string',
        'FechaCierre' => 'datetime',
        'FechaCreacion' => 'datetime',
        'FechaModificacion' => 'datetime',
        'idEstadoInventario' => 'integer',
        //'idUsuario' => 'integer',
        'idTipoInventario' => 'integer'
    ];

    public function inventarioCabecera()
    {
        return $this->belongsTo(InventarioCabecera::class, 'idInventario', 'idInventario');
    }
    // public function almacen()
    // {
    //     return $this->belongsTo(Almacen::class, 'idAlmacen', 'idAlmacen');
    // }
    public function almacen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function estadoinventario()
    {
        return $this->belongsTo(EstadoInventario::class, 'idEstadoInventario', 'idEstadoInventario');
    }

    public function tipoinventario()
    {
        return $this->belongsTo(TipoInventario::class, 'idTipoInventario', 'idTipoInventario');
    }
    public function detalleInventario()
    {
        return $this->belongsTo(DetalleInventario::class, 'idInventario', 'idInventario');
    }


    public function saveData($request)
    {
      
      //  $this->idAlmacen = $request->idAlmacen?? null;

      $date = $this->FechaCreacion->format('Y-m-d H:i:s');
        $this->idAlmacen = $request->idAlmacen?? null;
        $this->numeroInventario = $request->numeroInventario?? null;
        $this->FechaCierre = $request->FechaCierre?? null;
       // $this->FechaCreacion = $request->FechaCreacion?? null;
        $this->FechaModificacion = $request->FechaModificacion?? null;
        $this->idEstadoInventario = $request->idEstadoInventario?? null;
       // $this->idUsuario = $request->idUsuario?? null;
        $this->idTipoInventario = $request->idTipoInventario?? null;
       

        $this->save();
       
        return $this;
    }
    public function saveAlmacen($data)
    {
        $data = collect($data);

        $data = $data->mapWithKeys(function($row){
            return [
                $row['idAlmacen'] => [
                    'descripcion' => $this->descripcion,
                ]
            ];
        })->toArray();

        $this->Almacen()->sync($data);
    }
    public function deleteData(){
        return $this->delete();
    } 
}
