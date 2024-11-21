<?php

namespace Modules\His\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleHisResource extends JsonResource
{

    public function toArray($request)
    {   
        $PersonalAtiendeRegistra = $this->PersonalAtiendeRegistra;
        $establecimiento = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));
        return [
            'Id'            => $this->Id,
            'IdAtencion'    => $this->IdAtencion,
            'Cuenta'        => $this->Atencion->Cuenta->IdCuentaAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicio'    => $this->IdServicio,
            'IdMedico'      => $this->IdMedico,
            'IdPaciente'    => $this->IdPaciente,
            'Actividades'   => $this->actividades(),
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
                                        'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoAt ?? $this->Medico->Empleado->IdEmpleado,
                                        'Empleado'  => $this->PersonalAtiendeRegistra->empleadoAtiende->ApellidosNombres ?? $this->Medico->Empleado->ApellidosNombres,
                                        'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoAtiende->IdTipoSexo ?? $this->Medico->Empleado->IdTipoSexo,
                                        'FechaNacimiento'    => $this->PersonalAtiendeRegistra->empleadoAtiende->FechaNacimiento ?? $this->Medico->Empleado->FechaNacimiento,
                                        'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoAt ?? $this->Medico->Empleado->NroDocumento,
                                        'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoAt ?? $this->Medico->Empleado->idTipoDocumento,
                                        'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisAt ?? $this->Medico->Empleado->pais,
                                        'IdTipoEmpleado'    => $this->PersonalAtiendeRegistra->IdTipoEmpleadoAt ?? $this->Medico->Empleado->IdTipoEmpleado,
                                        'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionAt ?? $this->Medico->Empleado->IdCondicionTrabajo,
                                    ],
                                    
            'PersonalRegistra'   =>  [
                                        'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoReg ?? $this->Medico->Empleado->IdEmpleado,
                                        'Empleado'  => $this->PersonalAtiendeRegistra->empleadoRegistra->ApellidosNombres ?? $this->Medico->Empleado->ApellidosNombres,
                                        'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoRegistra->sexo ?? $this->Medico->Empleado->IdTipoSexo,
                                        'FechaNacimiento'    => $this->PersonalAtiendeRegistra->empleadoRegistra->FechaNacimiento ?? $this->Medico->Empleado->FechaNacimiento,
                                        'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoReg ?? $this->Medico->Empleado->NroDocumento,
                                        'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoReg ?? $this->Medico->Empleado->idTipoDocumento,
                                        'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisReg ?? $this->Medico->Empleado->pais,
                                        'IdTipoEmpleado'    => $this->PersonalAtiendeRegistra->IdTipoEmpleadoReg ?? $this->Medico->Empleado->IdTipoEmpleado,
                                        'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionReg ?? $this->Medico->Empleado->IdCondicionTrabajo,
                                    ],

                                    
            'NumeroAfiliacion' => $this->NumeroAfiliacion,//$this->Atencion->DatosAdicionales->sisFiliacion->NroAfiliacion,
            'FechaIngreso' => $this->FechaIngreso,
            'HoraIngreso'  => $this->HoraIngreso,
            'EstadoRegistro' => $this->EstadoRegistro,
            'IdUps'         => $this->IdUps, //$this->Servicio->Especialidad->IdUps,
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'IdEstablecimientoPaciente' => $this->IdEstablecimientoPaciente,
            'Establecimiento' => $establecimiento->Nombre,
            'Fgdiag' => $this->Fgdiag,
            'Componente' => $this->Componente,
            'FechaUltimaRegla' => $this->FechaUltimaRegla,
            'IdCondicionGestante' => $this->IdCondicionGestante,
            'IdPais' => $this->IdPais,
            'IdFlag' => $this->IdFlag,
            'IdEstado' => $this->IdEstado,
 
        ];
    }

    public function actividades(){
        $detalles = collect([]);
        foreach ($this->Diagnosticos as $dx) {
            $item = (object) [
                'Orden'         => $dx->Orden,
                'Descripcion'   => $dx->Diagnostico->Descripcion,
                /*'TipoP'       =>  $dx->TipoDx=='P'? 'X': '',
                'TipoD'         =>  $dx->TipoDx=='D'? 'X': '',
                'TipoR'         =>  $dx->TipoDx=='R'? 'X': '',*/
                'TipoDx'        =>  $dx->TipoDx,
                'IdHisLab'      =>  $dx->IdHisLab,
                'IdHisLab2'     =>  $dx->IdHisLab2,
                'IdHisLab3'     =>  $dx->IdHisLab3,
                'Codigo'        =>  $dx->Diagnostico->codigoCIEsinPto ,//$dx->Diagnostico->Codigo,
                'TipoItem'      =>  $dx->TipoItem,
                'CodigoLote'    =>  $dx->CodigoLote,
            ];
            $detalles->push($item);
        }

        foreach ($this->Procedimientos as $procedimiento) {

            //$tipoDx = $procedimiento->TipoDx;

            $item = (object) [
                'Orden' => $procedimiento->Orden,
                'Descripcion'   => $procedimiento->Producto->Nombre,
                'TipoDx'        => $procedimiento->TipoDx,
                'IdHisLab'      => $procedimiento->IdHisLab,
                'IdHisLab2'     => $procedimiento->IdHisLab2,
                'IdHisLab3'     => $procedimiento->IdHisLab3,
                'Codigo'        => $procedimiento->Producto->Codigo,
                'TipoItem'      => $procedimiento->TipoItem,
                'CodigoLote'    => $procedimiento->CodigoLote,
            ];
            $detalles->push($item);
        }

        return $detalles->sortBy('Orden')->values();
    }
}
