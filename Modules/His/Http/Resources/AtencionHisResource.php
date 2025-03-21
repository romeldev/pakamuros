<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHisResource extends JsonResource
{

    public function toArray($request)
    {   
        $triaje = $this->AtencionCe;
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'NumeroAfiliacion' => $this->DatosAdicionales->SisFiliacion->NroAfiliacion ?? null,
            'HoraIngreso' => $this->HoraIngreso,
            'FechaIngreso' => $this->FechaIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Paciente' => [
                        'IdPaciente' => $this->Paciente->IdPaciente,
                        'ApellidoPaterno' => $this->Paciente->ApellidoPaterno,
                        'ApellidoMaterno' => $this->Paciente->ApellidoMaterno,
                        'PrimerNombre' => $this->Paciente->PrimerNombre,
                        'SegundoNombre' => $this->Paciente->SegundoNombre,
                        'FechaNacimiento' => $this->Paciente->FechaNacimiento,
                        'IdDocIdentidad' => $this->Paciente->DocIdentidad->CodigoHIS,
                        'NroDocumento' => $this->Paciente->NroDocumento,
                        'NroHistoriaClinica' => $this->Paciente->NroHistoriaClinica,
                        'IdDistritoProcedencia' => $this->Paciente->IdDistritoProcedencia,
                        'IdCentroPobladoProcedencia' => $this->Paciente->IdCentroPobladoProcedencia,
                        'IdEtnia' => $this->Paciente->Etnia->IdEtniaSis,
                        'IdTipoSexo' => $this->Paciente->IdTipoSexo,
                        'IdPaisDomicilio' => $this->Paciente->IdPaisDomicilio,  
            ],
            'IdFinanciamiento' => $this->FuenteFinanciamiento->CodigoHIS,
            'Etnia' => $this->paciente->Etnia->IdEtniaSis,
            'DistritoProcedencia' => $this->paciente->DistritoProcedencia->Nombre
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Nombre.')'
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')',
            'CentroPoblado' => '',
            'Edad' => $this->Edad,
            'IdEdad'  => $this->IdTipoEdad,
            'TipoEdad' => $this->TipoEdad->Codigo,
            'TipoSexo' => $this->Paciente->Sexo->IdTipoSexo,// revisar
            'CondicionS' => $this->IdTipoCondicionAlServicio,
            'CondicionE' => $this->IdTipoCondicionALEstab,
            'Peso' => $triaje->TriajePeso ?? null,
            'Talla' => $triaje->TriajeTalla ?? null,
            'Hb' => null,
            'Pc' => $triaje->TriajePerimCefalico ?? null,
            'Pab' => $triaje->TriajePab ?? null,
            'Actividades' => $this->getActividades(),

        ];
    }

    public function getActividades(){
        $counter = 1;
        $detalles = collect([]);
        foreach ($this->AtencionDiagnosticos as $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' =>    $dx->Diagnostico->Descripcion,
                'TipoDx'    =>  $dx->SubClasificacionDx->Codigo,
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'IdHisLab'  =>  $dx->IdHisLab,
                'IdHisLab2' =>  $dx->IdHisLab2,
                'IdHisLab3' =>  $dx->IdHisLab3,
                'Codigo'    =>  trim($dx->Diagnostico->codigoCIEsinPto),
                'TipoItem'  =>  optional($dx->Diagnostico->TipoActividad)->Tipo,
                'ValorNumericoLabs' => $dx->ValorNumericoLabs,
                'TipoAct'   =>  'DX',
                //'IdSubclasificacionDx'  => $dx->IdSubclasificacionDx
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->Procedimientos as $procedimiento) {

            $subClasificacionDx = $procedimiento->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'Descripcion'   =>  $procedimiento->Producto->Nombre,
                'IdSubclasificacionDx' => $procedimiento->IdSubclasificacionDx,
                'TipoDx'    =>  $subClasificacionDx->Codigo,
                'Lab1'          =>  $procedimiento->HisLab->Valor ?? '',
                'Lab2'          =>  $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          =>  $procedimiento->HisLab3->Valor ?? '',
                'IdHisLab'      =>  $procedimiento->IdHisLab,
                'IdHisLab2'     =>  $procedimiento->IdHisLab2,
                'IdHisLab3'     =>  $procedimiento->IdHisLab3,
                'Codigo'        =>  trim($procedimiento->Producto->Codigo),
                'TipoItem'      =>  optional($procedimiento->Producto->TipoActividad)->Tipo,
                'ValorNumericoLabs' => $procedimiento->ValorNumericoLabs,
                'TipoAct'       =>  'PRO'
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->OtrasActividades as $actividad) {

            $subClasificacionDx = $actividad->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'Descripcion'   =>  $actividad->Producto->Nombre,
                //'IdSubclasificacionDx' => $actividad->IdSubclasificacionDx,
                'TipoDx'        =>  $subClasificacionDx->Codigo,
                'Lab1'          =>  $actividad->HisLab->Valor ?? '',
                'Lab2'          =>  $actividad->HisLab2->Valor ?? '',
                'Lab3'          =>  $actividad->HisLab3->Valor ?? '',
                'IdHisLab'      =>  $actividad->IdHisLab,
                'IdHisLab2'     =>  $actividad->IdHisLab2,
                'IdHisLab3'     =>  $actividad->IdHisLab3,
                'Codigo'        =>  trim($actividad->Producto->Codigo),
                'TipoItem'      =>  optional($actividad->Producto->TipoActividad)->Tipo,
                'ValorNumericoLabs' => $procedimiento->ValorNumericoLabs,
                'TipoAct'       =>  'PRO'
            ];
            $detalles->push($item);
            $counter++;
        }

        return $detalles;
    }
}
