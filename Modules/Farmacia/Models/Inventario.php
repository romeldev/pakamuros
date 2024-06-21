<?php

namespace Modules\Farmacia\Models;

use Carbon\Carbon;
use App\Models\ModelSIGH;
use FarmEstadoInventario;
use Awobaz\Compoships\Compoships;


use Illuminate\Support\Facades\DB;
//use Modules\Farmacia\Models\Almacen;
//use App\SIGH\Models\Common\FarmAlmacen;
use App\Models\Farmacia\FarmAlmacen;
use Modules\Farmacia\Models\TipoInventario;
use Modules\Farmacia\Models\EstadoInventario;
use Modules\Farmacia\Models\DetalleInventario;
use Modules\Farmacia\Models\InventarioCabecera;
use Modules\Farmacia\Models\InventarioCabeceraDetalle;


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
        // 'FechaCierre' => 'datetime',
        // 'FechaCreacion' => 'datetime',
        // 'FechaModificacion' => 'datetime',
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
    // public function detalleInventario()
    // {
    //     return $this->belongsTo(DetalleInventario::class, 'idInventario', 'idInventario');
    // }
    public function detalleInventario()
    {
        return $this->belongsTo(InventarioCabeceraDetalle::class, 'idInventario', 'idInventario');
    }

    public static function store($request)
    {
        // $detalles = $request['Detalles'];
        // if ($request['IdCuenta'] > 0) {
        //     $cuenta = Atencion::where('IdCuentaAtencion', $request['IdCuenta'])->first();
        //     $request['IdPaciente'] = $cuenta->IdPaciente;
        //     $request['IdFuenteFinanciamiento'] = $cuenta->idFuenteFinanciamiento;
        //     $request['IdTipoFinanciamiento'] = $cuenta->IdTipoFinanciamiento;
        // }

       // print_r($request);

        // tabla farmInventario
        $Inventario = new Inventario();
        $Inventario = $Inventario->saveData($request);

        $ultimoId = Inventario::latest('idInventario')->value('idInventario');

        $detalles = $request->Detalles;

        $InventarioCabecera = new InventarioCabecera();
        $InventarioC = $InventarioCabecera->saveData($detalles,$ultimoId);


        $InventarioCabeceraDetalle = new InventarioCabeceraDetalle();
        $detallesProductos = $request->DetallesProductos;
        $InventarioCabeceraDetalle = $InventarioCabeceraDetalle->saveData($detallesProductos,$ultimoId);


        return $Inventario;
    }


    public function saveData($request): Inventario
    {


        $nro = DB::table('sigh.dbo.farmInventario')->select('numeroInventario')->orderBy('numeroInventario', 'desc')->value('numeroInventario');
        $valornum = intval($nro);
        $numeroInventario = ($nro != null ) ? ($valornum+1):1;



        $this->idAlmacen = $request->idAlmacen?? null;
        $this->numeroInventario = $numeroInventario;
       // $this->FechaCreacion = $request->FechaCreacion = Carbon::now()->format('Y-m-d');
       $this->FechaCreacion = $request->FechaCreacion  = Carbon::now()->format('Y-m-d H:i:s');
        $this->FechaModificacion = $request->FechaModificacion = Carbon::now()->format('Y-m-d H:i:s');
        $this->FechaCierre = $request->FechaCierre = Carbon::now()->format('Y-m-d H:i:s');

        $this->idEstadoInventario = $request->idEstadoInventario?? null;
        $this->idUsuario = $request->idUsuario?? null;
        $this->idTipoInventario = $request->idTipoInventario?? null;


        $this->save();

        return $this;
    }
//     public function saveData($request): Inventario
// {
//     $nro = DB::table('sigh.dbo.farmInventario')->select('numeroInventario')->orderBy('numeroInventario', 'desc')->value('numeroInventario');
//     $numeroInventario = $nro !== null ? (intval($nro) + 1) : 1;

//    // $fechaCreacion = Carbon::now(); // Utiliza Carbon para obtener la fecha y hora actual
//     $fechaCreacion = $request->input('FechaCreacion') ? Carbon::parse($request->input('FechaCreacion')) : null;
//     $fechaCierre = $request->input('FechaCierre') ? Carbon::parse($request->input('FechaCierre')) : null; // Formatea la fecha de cierre si existe
//     $fechaModificacion = $request->input('FechaModificacion') ? Carbon::parse($request->input('FechaModificacion')) : null;
//     //  $fechaModificacion = Carbon::now(); // Utiliza Carbon para obtener la fecha y hora actual

//     $this->idAlmacen = $request->input('idAlmacen');
//     $this->numeroInventario = $numeroInventario;
//     $this->FechaCierre = $fechaCierre;
//     $this->FechaCreacion = $fechaCreacion;
//     $this->FechaModificacion = $fechaModificacion;
//     $this->idEstadoInventario = $request->input('idEstadoInventario');
//     $this->idUsuario = $request->input('idUsuario');
//     $this->idTipoInventario = $request->input('idTipoInventario');

//     $this->save();

//     return $this;
// }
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
