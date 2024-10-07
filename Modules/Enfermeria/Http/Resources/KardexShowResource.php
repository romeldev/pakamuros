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
            'Paciente'              => $this->paciente(),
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
            'Registro'              => KardexRegistroResource::make($this->Registro),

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
            'CodigoAsegurado' => $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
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

    private function paciente(){
        $atencion = $this->Atencion;
        $paciente = $atencion->Paciente;
        return [
            'NroHistoriaClinica' => $paciente->NroHistoriaClinica,
            'ApellidosNombres' => $paciente->ApellidosNombres,
            'ApellidoPaterno' => $paciente->ApellidoPaterno,
            'ApellidoMaterno' => $paciente->ApellidoMaterno,
            'Nombres' => $paciente->Nombres,
            'IdSexo' => $paciente->IdTipoSexo,
            'Sexo' => $paciente->Sexo->Descripcion,
            'IdPais' => $paciente->IdPaisDomicilio,
            'Pais' => $paciente->PaisDomicilio->Nombre,
            'IdDistrito' => $paciente->IdDistritoDomicilio,
            'Distrito' => $paciente->DistritoDomicilio->Nombre,
            'IdProvincia' => (int)$paciente->DistritoDomicilio->IdProvincia,
            'Provincia' => $paciente->DistritoDomicilio->Provincia->Nombre,
            'IdDepartamento' => (int)$paciente->DistritoDomicilio->Provincia->IdDepartamento,
            'Departamento' => $paciente->DistritoDomicilio->Provincia->Departamento->Nombre,
            'FechaNacimiento' => $paciente->FechaNacimiento,
            'IdDocIdentidad' => $paciente->IdDocIdentidad,
            'DocIdentidad' => $paciente->DocIdentidad->Descripcion,
            'NroDocumento' => $paciente->NroDocumento,
            'Direccion' => $paciente->DireccionDomicilio,
            'Telefono' => $paciente->Telefono,
            'GradoInstruccion' => $paciente->GradoInstruccion->Descripcion,
            'GrupoSanguineo' => $paciente->GrupoSanguineo ?? $paciente->GrupoSanguineoCalc,
            'FactorRh' => $paciente->FactorRh ?? $paciente->FactorRhCalc,
        ];
    }
}
