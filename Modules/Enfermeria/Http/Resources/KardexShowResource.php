<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\SIGH\Models\Common\Paciente;
use Modules\His\Http\Resources\OtraActividadResource;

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
        $seguimientos = $this->Seguimientos->sortByDesc('FechaApertura');
        $soluciones = $this->Soluciones->sortByDesc('FechaRegistro');
        $medicamentos = $this->Medicamentos->sortBy('Insumo.Nombre');
        // $intervenciones = $this->Intervenciones->sortBy('FechaRegistro');
        // $procedimientos = $this->Procedimientos->sortBy('Insumo.Nombre');
        return [
            'IdKardex'                  => $this->IdKardex,
            'IdAtencion'                => $this->IdAtencion,
            'IdEmpleado'                => $this->IdEmpleado,
            'IdServicio'                => $this->IdServicio,
            'Secuencia'                 => $this->Secuencia,
            'Fecha'                     => $this->Fecha,
            'Servicio'                  => $this->Servicio->Nombre,
            'Empleado'                  => $this->Empleado->ApellidosNombres,
            'Piso'                      => $this->Piso,
            'Edad'                      => $this->Edad,
            'IdTipoEdad'                => $this->IdTipoEdad,
            'TipoEdad'                  => $this->TipoEdad->Descripcion,
            'Peso'                      => $this->Peso,
            'IdFuenteFinanciamiento'    => $this->IdFuenteFinanciamiento,
            'FuenteFinanciamiento'      => $this->FuenteFinanciamiento->Descripcion,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            'TipoFinanciamiento'        => $this->TipoFinanciamiento->Descripcion,
            'CodigoAsegurado'           => $this->CodigoAsegurado,
            'Diagnosticos'           => $this->Diagnosticos->map(function($diagnostico){
                return [
                    'IdDiagnostico' => $diagnostico->IdDiagnostico,
                    'Diagnostico' => $diagnostico->Descripcion,
                    'Codigo' => $diagnostico->Codigo,
                    'CodigoSis' => $diagnostico->CodigoSis,
                ];
            }),
            'DiagnosticosEnf'           => $this->DiagnosticosEnf,
            'IdGradoDependencia'        => $this->IdGradoDependencia,
            'GradoDependencia'          => $this->GradoDependencia->Descripcion,
            'FechaRegistro'             => $this->FechaRegistro,
            'FechaApertura'             => $this->FechaApertura,
            'FechaCierre'               => $this->FechaCierre,
            'Seguimientos'              => KardexSeguimientoResource::collection($seguimientos),
            'Soluciones'                => KardexSolucionResource::collection($soluciones),
            'Medicamentos'              => KardexMedicamentoResource::collection($medicamentos),
            // 'Intervenciones'            => KardexIntervencionResource::collection($intervenciones),
            'Estancia'                  => $this->estancia(),
            'Atencion'                  => $this->atencion(),
            'Paciente'                  => $this->paciente(),
        ];
    }

    private function atencion(){
        $atencion = $this->Atencion;
        return [
            'IdAtencion'                => $atencion->IdAtencion,
            'IdCuenta'                  => $atencion->IdCuentaAtencion,
            'IdCuentaAtencion'          => $atencion->IdCuentaAtencion,
            //Atencion
            'CodigoAsegurado'           => $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'FechaHoraIngreso'          => $atencion->FechaHoraIngreso,
            'EstadoCuenta'              => $atencion->Cuenta->Estado->Descripcion,
            'EdadText'                  => $atencion->EdadText,
            'EstadoCuentaColor'         => $atencion->Cuenta->Estado->Color,
            'IdFuenteFinanciamiento'    =>  $atencion->idFuenteFinanciamiento,
            'IdTipoFinanciamiento'      =>  $atencion->IdTipoFinanciamiento,
            'FuenteFinanciamiento'      => $atencion->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento'        => $atencion->TipoFinanciamiento->Descripcion,
            'ServicioIngreso'           => $atencion->ServicioIngreso->Nombre,
            'CodigoAsegurado'           => $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado,
            'MedicoIngreso'             => needle($atencion->medicoIngreso->empleado)->ApellidosNombres,
            'IdTipoCondicionAlEstab'    => $atencion->IdTipoCondicionALEstab? : Paciente::calCondEstab($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion),
            'IdTipoCondicionAlServicio' => $atencion->IdTipoCondicionAlServicio ? : Paciente::calCondServ($atencion->IdPaciente, $atencion->FechaHoraIngreso, $atencion->IdAtencion, $this->IdServicioIngreso),

            //OTRAS ACTIVIDADES HIS
            'HisProgramas'              => $atencion->ServicioIngreso->HisProgramas,
            'OtrasActividades'          => OtraActividadResource::collection($atencion->OtrasActividades),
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

    private function estancia(){
        $atencion = $this->Atencion;
        return [
            'IdServicio'=> $this->Estancia->IdServicio,
            'Secuencia' => $this->Estancia->Secuencia,
            'IdCama'    => $this->Estancia->IdCama,
            'Cama'      => $this->Estancia->Cama->Codigo,
            'Diagnosticos'          => EvolucionDiagnosticoResource::collection($atencion->AtencionDiagnosticos),
        ];
    }
}
