<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\Inventario;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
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
    // public function inventario()
    // {
    //     return $this->belongsTo(Inventario::class, 'idInventario', 'idInventario');
    // }

    // public function scopeDisplaySelect($builder)
    // {
    //     return $builder->get()->transform(function ($item) {
    //         return [
    //             'value' => $item->idTipoInventario,
    //             'text'  => $item->Cantidad,
    //         ];
    //     });
    // }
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

    // public function saveData($request)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     dd($request->all());
        
    //     $this->idProducto = $request->idProducto;
    //    // $this->Cantidad = 1;
    //    $this->Cantidad = $request->Cantidad;
    //     $this->Precio = $request->Precio;
    //     $this->Total = $request->Total;
    //     $this->CantidadSaldo = $request->CantidadSaldo;
    //     $this->CantidadFaltante = $request->CantidadFaltante;
    //     $this->CantidadSobrante = $request->CantidadSobrante;
    //     // $this->esPaquete = $request->esPaquete;
    //     $this->save();

    //   //  $this->savePrecios($request->Precios);
    //     // dd('CatalogoBienInsumo', $this->load('Precios')->toArray());
    //     return $this;
    // }
    // public function deleteData(){
    //     return $this->delete();
    // }
    //   public function saveData($request)
    //    {
    //       DB::connection('sigh')->beginTransaction();
      
    //    // $nro = DB::table('sigh.dbo.farmInventarioCabecera')->select('idInventario');
    //    try {
    //     $nro = DB::table('sigh.dbo.farmInventarioCabecera')->max('idInventario');
    //     $id_inventario = ($nro != null ) ? ($nro+1):1; 
     
    //     //$this->idInventario = $request->idInventario;   
      
    //     $this->idInventario = $id_inventario->idInventario;
    //     $this->idProducto = $request->idProducto;
    //     $this->Cantidad = 1;
    //   // $this->Cantidad = $request->Cantidad,
    //     $this->Precio = $request->Precio;
    //     $this->Total = $request->Total;
    //     $this->CantidadSaldo = $request->CantidadSaldo;
    //     $this->CantidadFaltante = $request->CantidadFaltante;
    //     $this->CantidadSobrante = $request->CantidadSobrante;
        
    
    //     // $this->esPaquete = $request->esPaquete;
    //     $this->save();

    //     // Realiza otras operaciones de escritura si es necesario

    //     DB::connection('sigh')->commit();
    //   } catch (\Exception $e) {
    //     // Si hay algún error, revierte la transacción
    //     DB::connection('sigh')->rollBack();
    //     throw $e;
    //   }
    //     return $this;
    //  } 
      
    /*
    public function saveData($request)
    {
        DB::connection('sigh')->beginTransaction();
    
        try {
            // Obtener el máximo valor de idInventario y luego incrementarlo
            $nro = DB::table('sigh.dbo.farmInventarioCabecera')->max('idInventario');
            $id_inventario = ($nro != null) ? ($nro + 1) : 1;
    
            // Asignar el nuevo valor de idInventario al modelo
            $this->idInventario = $id_inventario;
    
            // Asignar otros valores del request al modelo
            $this->idProducto = $request->idProducto;
            $this->Cantidad = 1;
            $this->Precio = $request->Precio;
            $this->Total = $request->Total;
            $this->CantidadSaldo = $request->CantidadSaldo;
            $this->CantidadFaltante = $request->CantidadFaltante;
            $this->CantidadSobrante = $request->CantidadSobrante;
    
            // Guardar el modelo en la base de datos
            $this->save();
    
            // Realizar otras operaciones de escritura si es necesario
    
            // Confirmar la transacción
            DB::connection('sigh')->commit();
        } catch (\Exception $e) {
            // Si hay algún error, revertir la transacción
            DB::connection('sigh')->rollBack();
            throw $e;
        }
    
        return $this;
    }
    */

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

    // public function saveData($request)
    // {
    //    // $this->IdServicio = $request->IdServicio;
    //     // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;
    //     $this->idProducto = $request->idProducto;
    //     $this->Cantidad = $request->Cantidad;
    //     $this->Precio = $request->Precio?? null;
    //     $this->Total = $request->Total?? null;
    //     $this->CantidadSaldo = $request->CantidadSaldo?? null;
    //     $this->CantidadFaltante = $request->CantidadFaltante?? null;
    //     $this->CantidadSobrante = $request->CantidadSobrante?? null;
     
        
    //     $this->save();

    //   //  $this->savePuntoCarga($request);
    //     // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
    //     return $this;
    // }
       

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
             // $establecimiento= (new Establecimiento())->saveData($request);
             //return new TurnoResource($turno);
             // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
        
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


    // public function saveProducto($data)
    // {
    //     $data = collect($data);

    //     $data = $data->mapWithKeys(function($row){
    //         return [
    //             $row['idIdProducto'] => [
    //                 'Nombre' => $this->Nombre,
    //             ]
    //         ];
    //     })->toArray();

    //     $this->Almacen()->sync($data);
    // } 

}
