<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Modules\Farmacia\Models\InventarioCabecera;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Farmacia\Models\InventarioCabeceraDetalle;
use Modules\Farmacia\Http\Resources\InventarioCabeceraResource;
use Modules\Farmacia\Http\Resources\InventarioCabeceraDetalleResource;


class InventarioResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
       $fechaCreacion = Carbon::parse($this->FechaCreacion);
       $fechaModidicacion = Carbon::parse($this->FechaModificacion);
       $fechaCierre = Carbon::parse($this->FechaCierre);
       $fechaVencimiento = Carbon::parse($this->FechaVencimiento);
  
  
       //Datos de InventarioCabecera

       $inventarioCabeceras = InventarioCabecera::where('idInventario', $this->idInventario)->get();

       $inventarioCabecerasArray = [];
       foreach ($inventarioCabeceras as $inventarioCabecera) {
           $codigo = null;
           $nombre = null;
           $catalogoBienInsumo = $inventarioCabecera->catalogoBienInsumo;
           if ($catalogoBienInsumo) {
               $nombre = $catalogoBienInsumo->Nombre;
               $codigo = $catalogoBienInsumo->Codigo;
           }
           $inventarioCabecerasArray[] = [
            'idInventario' => $this->idInventario,
            'idCabecera'=> $this->idCabecera,
            'idProducto' => $this->idProducto,
         //   'codigo'=>$this->catalogoBienInsumo->Codigo,
        //    'nombreProducto'=>$this->catalogoBienInsumo->Nombre,
            'Cantidad' => $this->Cantidad,
         //   'nombreProducto' => $this->catalogoBienInsumo->Nombre,
            
           // 'codigo' => $this->catalogoBienInsumo->Codigo,
         //   'tipoSalida' => $this->catalogoBienInsumo->idTipoSalidaBienInsumo,
         
            'Precio' => $this->Precio,
            'Total' => $this->Total,
            'CantidadSaldo' => $this->CantidadSaldo,
            'CantidadFaltante' => $this->CantidadFaltante,
            'CantidadSobrante' => $this->CantidadSobrante,
           // 'nombreProducto' => $this->catalogoBienInsumo->Nombre,
           ];
       }

       $inventarioCabeceraDetalle = InventarioCabeceraDetalle::where('idInventario', $this->idInventario)->get();
       $inventarioCabeceraDetalleArray = [];
       foreach ($inventarioCabeceraDetalle as $inventarioDetalle) {
           $tipo = null;
           $catalogoBienInsumo = $inventarioDetalle->catalogoBienInsumo;
           if ($catalogoBienInsumo) {
            $nombre = $catalogoBienInsumo->Nombre;
          
           }
       
           $inventarioCabeceraDetalleArray[] = [
               'idInventario' => $this->idInventario,
               'idProducto' => $this->idProducto,
               'Lote' => $this->Lote,
               // 'FechaVencimiento' => $inventarioCabecerasDetalle->FechaVencimiento->format('d-m-Y H:i'),
               'FechaVencimiento' => $fechaVencimiento->format('Y-m-d'),
               'IdTipoSalidaBienInsumo' =>  $this->IdTipoSalidaBienInsumo,
             //  'ts' => $this->tipoSalida->tipo,
               //'ts'=>  $this->tipo,
               'Cantidad' => $this->Cantidad,
               'Precio' => $this->Precio,
               'RegistroSanitario' => $this->RegistroSanitario,
               'CantidadSaldo' => $this->CantidadSaldo,
               'CantidadFaltante' => $this->CantidadFaltante,
               'CantidadSobrante' => $this->CantidadSobrante,
               'EsHistoricoSaldo' => $this->EsHistoricoSaldo,
           ];
       }


     

    //    $catalogoBienInsumo = $this->InventarioCabecera->catalogoBienInsumo;
    //    if ($catalogoBienInsumo) {
    //     $nombre = $catalogoBienInsumo->Nombre;
    //     $codigo = $catalogoBienInsumo->Codigo;
    // } else {
    //     // Manejar el caso en el que no hay relación o no se encuentra un objeto relacionado
    //     $nombre = null;
    //     $codigo = null;
    // }
        return [
            'idInventario' => $this->idInventario,
            //'IdTipoServicio' => $this->IdTipoServicio,
            'idAlmacen' => $this->idAlmacen,
           // 'idAlmacen' => $this->almacen->idAlmacen,
            'nombreAlmacen' => $this->almacen->descripcion,
            'numeroInventario' => $this->numeroInventario,
            'FechaCierre' => $fechaCierre->format('Y-m-d'),
            'FechaCreacion' => $fechaCreacion->format('Y-m-d'),
           // 'FechaCreacion' => $fechaCreacion->format('Y-m-d H:i'),
            'FechaModificacion' =>  $fechaModidicacion->format('Y-m-d'),
           // 'idEstadoInventario' => $this->idEstadoInventario,
            'idEstadoInventario' => $this->idEstadoInventario,
             'estadoI' => $this->estadoInventario->Estado,
          //  'idEstadoInventario' => $this->idEstadoInventario,
            'idUsuario' => $this->idUsuario,
            'idTipoInventario' => $this->idTipoInventario,
            'inventarioCabeceras' => $inventarioCabeceras,
            'inventarioCabeceraDetalle' => $inventarioCabeceraDetalle,
            // 'nombreCatalogo' => $nombre,
            // 'codigoCatalogo' => $codigo,
   
        ];
    }


}
