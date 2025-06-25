<?php

namespace Modules\ConsultaExterna\Http\Resources;

use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioPago;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\OrdenServicio;
use Modules\Facturacion\Models\PuntoCarga;

class TriajeAtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $generaPago = $this->TipoFinanciamiento->GeneraPago==1;

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'EdadText' => $this->EdadText,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre ?? null,
            'IdFuenteFinanciamiento' => $this->FuenteFinanciamiento->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->TipoFinanciamiento->Descripcion,
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'FechaIngreso' => $this->FechaIngreso,
            'FechaEgreso' => $this->FechaEgreso,

            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'EstadoCuenta' => $this->Cuenta->estado->Descripcion,
            'EdadText' => $this->EdadText,
            'IdCondicionAlta'  => $this->IdCondicionAlta,
            'TipoAlta'  => $this->condicionAlta->Descripcion ?? null,
            'Filiacion' => $this->getFiliacion(),

            'GeneraPago' => $generaPago,
            'OrdenPago' => $this->getOrdenPago($generaPago),

            'CostoCeroCe' => $this->ServicioIngreso->CostoCeroCE==='S',
           // 'CondicionMaterna'  => $this->CondicionMaterna,
        ];
    }

    public function getOrdenPago($generaPago)
    {
        if($generaPago) {
            $ordenServicio = OrdenServicio::where('IdCuentaAtencion', $this->IdCuentaAtencion)
                ->where('IdPuntoCarga', PuntoCarga::ADMISION_CE)
                ->first();

            $ordenServicioPago = $ordenServicio? $ordenServicio->ordenesServicioPago()->with('EstadoFacturacion')->first(): null;

            $serviciosPagoTotal = $ordenServicioPago->serviciosPago->sum('Total');

            return [
                'IdOrden' => $ordenServicio->IdOrden,
                'IdOrdenPago' => $ordenServicioPago? $ordenServicioPago->idOrdenPago: null,
                'EstadoFacturacion' => $ordenServicioPago? $ordenServicioPago->EstadoFacturacion: null,
                'OrdenPagoTotal' => $serviciosPagoTotal,
            ];
        }else {
            return [
                'IdOrdenServicio' => null,
                'IdOrdenPago' => null,
                'EstadoFacturacion' => null,
                'OrdenPagoTotal' => 0,
            ];
        }
    }

    public function getFiliacion()
    {
        $sisFiliacion = $this->DatosAdicionales->SisFiliacion;

        if($sisFiliacion->idSiasis){
            $data = [
                'IdSiaSis' => $sisFiliacion->idSiasis,
                'CodigoAsegurado' => $sisFiliacion->CodigoAsegurado,
                'CodigoEstab' => $sisFiliacion->CodigoEstab,
                'Estado' => $sisFiliacion->Estado,
                'FechaCaducidad' => $sisFiliacion->FechaCaducidad,
                'DescripcionEstab' => $sisFiliacion->EstablecimientoAdscrito->Nombre ?? null,
                'UbicacionEstab' => implode(' - ', [
                    $sisFiliacion->DistritoDomicilio->Nombre ?? null,
                    $sisFiliacion->DistritoDomicilio->Provincia->Nombre ?? null,
                    $sisFiliacion->DistritoDomicilio->Provincia->Departamento->Nombre ?? null
                ]),
            ];
        }else {
            $data = [
                'IdSiaSis' => null,
                'CodigoAsegurado' => null,
                'CodigoEstab' => null,
                'Estado' => null,
                'FechaCaducidad' => null,
                'DescripcionEstab' => null,
                'UbicacionEstab' => null,
            ];
        }
        return $data;
    }
}
