<?php

namespace Modules\His\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleHisResource extends JsonResource
{

    public function toArray($request)
    {   
        $establecimiento = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));
        return [
            'Id'            => $this->Id,
            'IdAtencion'    => $this->IdAtencion,
            'Cuenta'        => $this->Atencion->Cuenta->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicio'    => $this->IdServicio,
            'IdMedico'      => $this->IdMedico,
            'IdPaciente'    => $this->IdPaciente,
            'Actividades'   => $this->Actividades,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre'    => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,  
            'Paciente'      => $this->ApellidosNombres,
            'IdTipoDoc'     => $this->IdTipoDoc,
            'NroDocumento'  => $this->NroDocumento,
            'NroArchivo'    => $this->NroArchivo,

            'FechaNacimiento'   => $this->FechaNacimiento,
            'IdFinanciamiento' => $this->IdFinanciamiento,
            'IdEtnia'       => $this->IdEtnia,
            'Edad'          => $this->Edad,
            'IdEdad'        => $this->IdEdad,
            'IdSexo'        => $this->IdSexo,
            'IdPais'        => $this->Paciente->IdPaisNacimiento,
            'Pc'            => $this->Pc,
            'Pab'           => $this->Pab,
            'Peso'          => $this->Peso,
            'Talla'         => $this->Talla,
            'Hb'            => $this->Hb,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'PersonalAtiende'    => [
                                        'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoAt,// ?? $this->Medico->Empleado->IdEmpleado,
                                        'Empleado'  => $this->PersonalAtiendeRegistra->empleadoAtiende->ApellidosNombres,// ?? $this->Medico->Empleado->ApellidosNombres,
                                        'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoAtiende->IdTipoSexo,// ?? $this->Medico->Empleado->IdTipoSexo,
                                        'FechaNacimiento'    => $this->PersonalAtiendeRegistra->empleadoAtiende->FechaNacimiento,// ?? $this->Medico->Empleado->FechaNacimiento,
                                        'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoAt,// ?? $this->Medico->Empleado->NroDocumento,
                                        'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoAt,// ?? $this->Medico->Empleado->TipoDocumento->CodigoHIS,
                                        'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisAt,// ?? $this->Medico->Empleado->pais,
                                        'IdProfesion'    => $this->PersonalAtiendeRegistra->IdProfesionAt,// ?? intval($this->Medico->Empleado->TipoEmpleado->TipoEmpleadoHIS), //1,
                                        'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionAt,// ?? $this->Medico->Empleado->CondicionEmpleado->IdCondicionHis,
                                    ],
                                    
            /*'PersonalRegistra'   =>  [
                                        'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoReg,// ?? $this->Medico->Empleado->IdEmpleado,
                                        'Empleado'  => $this->PersonalAtiendeRegistra->empleadoRegistra->ApellidosNombres,// ?? $this->Medico->Empleado->ApellidosNombres,
                                        'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoRegistra->IdTipoSexo,// ?? $this->Medico->Empleado->IdTipoSexo,
                                        'FechaNacimiento'    => $this->PersonalAtiendeRegistra->empleadoRegistra->FechaNacimiento,// ?? $this->Medico->Empleado->FechaNacimiento,
                                        'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoReg,// ?? $this->Medico->Empleado->NroDocumento,
                                        'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoReg,// ?? $this->Medico->Empleado->TipoDocumento->CodigoHIS,
                                        'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisReg,// ?? $this->Medico->Empleado->pais,
                                        'IdProfesion'    => $this->PersonalAtiendeRegistra->IdProfesionReg,// ?? intval($this->Medico->Empleado->TipoEmpleado->TipoEmpleadoHIS),
                                        'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionReg,// ?? $this->Medico->Empleado->CondicionEmpleado->IdCondicionHis,
                                    ],*/

                                    
            'NumeroAfiliacion' => $this->NumeroAfiliacion ?? optional($this->Atencion->DatosAdicionales->sisFiliacion)->NroAfiliacion,
            'FechaIngreso' => $this->FechaIngreso,
            'HoraIngreso'  => $this->HoraIngreso,
            'EstadoRegistro' => $this->EstadoRegistro,
            'IdUps'         => $this->IdUps ?? $this->Servicio->Especialidad->IdUpsHis,
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'IdEstablecimientoPaciente' => $this->IdEstablecimientoPaciente,
            'Establecimiento' => $establecimiento->Nombre,
            'Fgdiag' => $this->Fgdiag,
            'Componente' => $this->Componente,
            'FechaUltimaRegla' => $this->FechaUltimaRegla,
            'IdCondicionGestante' => $this->IdCondicionGestante,
            'IdPais' => $this->IdPais ?? $this->Paciente->IdPaisDomicilio,
            'IdFlag' => $this->IdFlag,
            'IdEstado' => $this->IdEstado,
            'IdCitaMinsa' => $this->IdCitaMinsa,
            'Observacion' => $this->Observacion,
            'Accion' => $this->Accion,
            'FechaUltimoResultadoHb' => $this->FechaUltimoResultadoHb,
            'IdPrueba' => $this->IdPrueba,
            'Doc'     => DocResource::make($this->Atencion->Cita->Programacion->DocHojaHis),                        
 
        ];
    }

}
