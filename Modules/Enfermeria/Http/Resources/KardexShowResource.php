<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\SIGH\Models\Common\Paciente;

class KardexShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdKardex'              => $this->IdKardex,
            'IdAtencion'            => $this->IdAtencion,
            'Atencion'              => $this->atencion(),
            'IdEmpleado'            => $this->IdEmpleado,
            'IdServicio'            => $this->IdServicio,
            'SecuenciaEstancia'     => $this->SecuenciaEstancia,
            'Fecha'                 => $this->Fecha,
            'IdServicio'            => $this->Estancia->IdServicio,
            'Servicio'              => $this->Estancia->Servicio->Nombre,
            'Empleado'              => $this->Empleado->ApellidosNombres,
            'FechaRegistro'         => $this->FechaRegistro,
            'FechaApertura'         => $this->FechaApertura,
            'FechaCierre'           => $this->FechaCierre,

            // 'Detalles' => $this->KardexDetalles->map(function($kardexRegistro) {
            //     return [
            //         'IdKardexDetalle' => $kardexRegistro->IdKardexDetalle,
            //         'IdProducto' => $kardexRegistro->IdProducto,
            //         'NombreProducto' => $kardexRegistro->Producto->Nombre,
            //         'Via' => $kardexRegistro->Via->Descripcion,
            //         'Dosis' => (int) $kardexRegistro->Dosis->NumeroDosis,
            //         'Frecuencia' => $kardexRegistro->Frecuencia,
            //     ];
            // }),
        ];
    }

    private function atencion(){
        $atencion = $this->Atencion;
        return [
            'IdCuenta' => $atencion->IdCuentaAtencion,
            'IdCuentaAtencion' => $atencion->IdCuentaAtencion,
            //Atencion
            'FechaHoraIngreso' => $atencion->FechaHoraIngreso,
            'EstadoCuenta' => $atencion->Cuenta->Estado->Descripcion,
            'EdadText' => $atencion->EdadText,
            'EstadoCuentaColor' => $atencion->Cuenta->Estado->Color,
            'IdFuenteFinanciamiento' =>  $atencion->idFuenteFinanciamiento,
            'FuenteFinanciamiento' => $atencion->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $atencion->TipoFinanciamiento->Descripcion,
            'ServicioIngreso' => $atencion->ServicioIngreso->Nombre,
            'CodigoAsegurado' => $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'MedicoIngreso' => needle($atencion->medicoIngreso->empleado)->ApellidosNombres,
            'IdTipoCondicionAlEstab' => $atencion->IdTipoCondicionALEstab? : Paciente::calCondEstab($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion),
            'IdTipoCondicionAlServicio' => $atencion->IdTipoCondicionAlServicio ? : Paciente::calCondServ($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion, $this->IdServicioIngreso),
        ];
    }
}
