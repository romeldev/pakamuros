<?php

namespace Modules\His\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleHisResource extends JsonResource
{

    public function toArray($request)
    {   
        $PersonalAtiendeRegistra = $this->PersonalAtiendeRegistra;
        return [
            'Id'            => $this->Id,
            'IdAtencion'    => $this->IdAtencion,
            'Cuenta'        => $this->Atencion->Cuenta->IdCuentaAtencion,
            'IdServicio'    => $this->IdServicio,
            'IdMedico'      => $this->IdMedico,
            'IdPaciente'    => $this->IdPaciente,
            'Actividades'   => $this->actividades(),
            'Paciente'      => $this->ApellidosNombres,
            'IdTipoDoc'     => $this->IdTipoDoc,
            'NroDocumento'  => $this->NroDocumento,
            'NroArchivo'    => $this->NroArchivo,

            'FechaNacimiento'   => $this->FechaNacimiento,
            'IdFinanciador' => $this->IdFinanciamiento,
            'IdEtnia'       => $this->Etnia->IdEtniaSis,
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
                                            'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoAt ?? null,
                                            'Empleado'  => $this->PersonalAtiendeRegistra->empleadoAtiende->ApellidosNombres ?? null,
                                            'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoAtiende->sexo ?? null,
                                            'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoAt ?? null,
                                            'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoAt ?? null,
                                            'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisAt ?? null,
                                            'IdTipoEmpleado'    => $this->PersonalAtiendeRegistra->IdTipoEmpleadoAt ?? null,
                                            'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionAt ?? null,
            ],
                                    

            'PersonalRegistra'   =>  [
                                            'IdEmpleado' => $this->PersonalAtiendeRegistra->IdEmpleadoAt ?? null,
                                            'Empleado'  => $this->PersonalAtiendeRegistra->empleadoRegistra->ApellidosNombres ?? null,
                                            'IdSexo'    => $this->PersonalAtiendeRegistra->empleadoRegistra->sexo ?? null,
                                            'NumeroDocumento' => $this->PersonalAtiendeRegistra->NroDocumentoAt ?? null,
                                            'IdTipoDocumento' => $this->PersonalAtiendeRegistra->IdTipoDocumentoAt ?? null,
                                            'IdPais'            => $this->PersonalAtiendeRegistra->IdPaisAt ?? null,
                                            'IdTipoEmpleado'    => $this->PersonalAtiendeRegistra->IdTipoEmpleadoAt ?? null,
                                            'IdCondicion'       => $this->PersonalAtiendeRegistra->IdCondicionAt ?? null,
            ],

                                    
            'NumeroAfiliacion' => $this->NumeroAfiliacion,//$this->Atencion->DatosAdicionales->sisFiliacion->NroAfiliacion,
            'FechaAtencion' => $this->FechaIngreso,
            'EstadoRegistro' => $this->EstadoRegistro,
            'IdUps'         => $this->IdUps, //$this->Servicio->Especialidad->IdUps,
            'IdEstablecimiento' => $this->IdEstablecimiento,
            'IdEstablecimientoPaciente' => $this->IdEstablecimientoPaciente,
            'Establecimiento' => Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO')),
            'Fgdiag' => $this->Fgdiag,
            'Componente' => $this->Componente,
            'FechaUltimaRegla' => $this->FechaUltimaRegla,
            'IdCondicionGestante' => $this->IdCondicionGestante,
            'IdPais' => $this->IdPais,
            'IdFlag' => $this->IdFlag,

            
        ];
    }

    public function actividades(){
        $detalles = collect([]);
        foreach ($this->Diagnosticos as $dx) {
            $item = (object) [
                'Orden' => $dx->Orden,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->TipoDx=='P'? 'X': '',
                'TipoD'     =>  $dx->TipoDx=='D'? 'X': '',
                'TipoR'     =>  $dx->TipoDx=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'Codigo'    =>  $dx->Diagnostico->codigoCIEsinPto ,//$dx->Diagnostico->Codigo,
                'TipoItem'    =>  $dx->TipoItem,
                'CodigoLote'  =>  $dx->CodigoLote,
            ];
            $detalles->push($item);
        }

        foreach ($this->Procedimientos as $procedimiento) {

            $tipoDx = $procedimiento->TipoDx;

            $item = (object) [
                'Orden' => $procedimiento->Orden,
                'Descripcion'   => $procedimiento->Producto->Nombre,
                'TipoP'         => $tipoDx =='P'? 'X' : '',
                'TipoD'         => $tipoDx =='D'? 'X': '',
                'TipoR'         => $tipoDx =='R'? 'X': '',
                'Lab1'          => $procedimiento->HisLab->Valor ?? '',
                'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
                'Codigo'        => $procedimiento->Producto->Codigo,
                'TipoItem'    =>  $procedimiento->TipoItem,
                'CodigoLote'  =>  $procedimiento->CodigoLote,
            ];
            $detalles->push($item);
        }

        return $detalles->sortBy('Orden')->values();
    }
}
