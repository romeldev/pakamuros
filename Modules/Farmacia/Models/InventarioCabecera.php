<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\Inventario;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Carbon\Carbon;
use Modules\Farmacia\Models\InventarioCabeceraDetalle;
use Modules\Farmacia\Http\Requests\InventarioCabeceraRequest;


/*El servio es un alias vinculado a la tabla especialidades */
class InventarioCabecera  extends ModelSIGH
{
    protected $table = 'farmInventarioCabecera';

    protected $primaryKey = 'idInventario';

    protected $fillable = [
        'idCabecera',
        'idInventario',
        'idProducto',
        'Cantidad',
        'Precio',
        'Total',
        'CantidadSaldo',
        'CantidadFaltante',
        'CantidadSobrante',
        // 'nombreProducto',
        // 'Codigo',
        // 'Nombre',

    ];
    protected $casts = [
     //   'idTipoInventario' => 'integer',

     'idCabecera' => 'integer',
        'idProducto' => 'integer',
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Total' => 'float',
        'CantidadSaldo' => 'integer',
        'CantidadFaltante' => 'integer',
        'CantidadSobrante' => 'integer',
        // 'Codigo' => 'string',
        // 'Nombre' => 'string',


    ];
    public function catalogoBienInsumo()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
    public function inventarioCabeceraDetalle()
    {
        return $this->belongsTo(InventarioCabeceraDetalle::class, 'idInventario', 'idInventario');
    }

    public function storeDetalles($detalles)
    {
        if (count($detalles) == 0) {
            throw new \Exception("No existe productos");
        }
        $currentDate = Carbon::now()->format('d-m-Y H:i:s');
        $lnItem = 1;
        $newMovDetalles = collect([]);
        foreach ($detalles as $key => $detalle) {
            $detalle['IdAlmanceDestino'] = $this->idAlmacenDestino;
            $detalle['MovNumero'] = $this->MovNumero;
            $detalle['FechaMovimiento'] = $currentDate;
            $detalle['Item'] = $lnItem;
            $farmMovDet = FarmMovimientoDetalle::storeIngreso($detalle);
            $lnItem++;
            $newMovDetalles->push($farmMovDet);
        }
        return $newMovDetalles;
    }


    public function saveData($detallesinv,$ultimoId){

        foreach ($detallesinv as $key => $value) {

            if($value['Cantidad'] != 0){ //seleccionado

                $detalle = new InventarioCabecera();

                $detalle->idInventario = $ultimoId?? null;
                $detalle->idProducto = $value['idProducto'];
                $detalle->Cantidad = $value['Cantidad'];
                $detalle->Precio = $value['Precio'];
                $detalle->Total = $value['Total'];
                $detalle->CantidadSaldo =0;
                $detalle->CantidadFaltante =0;
                $detalle->CantidadSobrante =0;
                $detalle->save();

            }

        }

        return $this;


    }


     public function storeD(InventarioCabeceraRequest $request)
     {
         DB::connection('sigh')->beginTransaction();
         try{
 // dd("hola");
 // die();
             $nro = DB::table('sigh.dbo.farmInventarioCabecera')->max('idInventario');
             $id_inventario = ($nro != null ) ? ($nro+1):1;
             DB::table('sigh.dbo.farmInventarioCabecera')->insert([
                 'idInventario'=>$id_inventario,
                 'idProducto'=>$request->idProducto,
                 'Cantidad'=>$request->Cantidad,
                 'Precio'=>$request->Precio,
                 'Total'=>$request->Total,
                 'CantidadSaldo'=>$request->CantidadSaldo,
                 'CantidadFaltante'=>$request->CantidadFaltante,
                 'CantidadSobrante'=>$request->CantidadSobrante

             ]);

             return response()->json([
                 'success' => true,
                 'status'  => 200,
                 'message'=>'Procesado correctamente',
             ],
             200);
         }catch(\Exception $e){
             DB::connection('sigh')->rollBack();

             return response()->json($e->getMessage(),500);
         }

        }


}
