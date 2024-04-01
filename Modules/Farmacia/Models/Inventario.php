<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;
use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;


use App\SIGH\Models\Common\FarmAlmacen;
use FarmEstadoInventario;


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
        'idUsuario' => 'integer',
        'idTipoInventario' => 'integer'
    ];


    public function almacen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function estadoinventario()
    {
        return $this->belongsTo(FarmEstadoInventario::class, 'idEstadoInventario', 'idEstadoInventario');
    }
    public function saveData($request)
    {
      
        $this->idAlmacen = $request->idAlmacen?? null;
        $this->numeroInventario = $request->numeroInventario?? null;
        $this->FechaCierre = $request->FechaCierre?? null;
        $this->FechaCreacion = $request->FechaCreacion?? null;
        $this->FechaModificacion = $request->FechaModificacion?? null;
        $this->idEstadoInventario = $request->idEstadoInventario?? null;
     
        $this->idUsuario = $request->idUsuario?? null;
        $this->idTipoInventario = $request->idTipoInventario?? null;
       

        $this->save();
        return $this;
    }

    
}
