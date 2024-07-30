<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionHisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $counter = 1;
        $detalles = collect([]);
        foreach ($this->AtencionDiagnosticos as $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' =>    $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->SubClasificacionDx->Codigo=='P'? 'X': '',
                'TipoD'     =>  $dx->SubClasificacionDx->Codigo=='D'? 'X': '',
                'TipoR'     =>  $dx->SubClasificacionDx->Codigo=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'IdLab1'    =>  $dx->IdHisLab,
                'IdLab2'    =>  $dx->IdHisLab2,
                'IdLab3'    =>  $dx->IdHisLab3,
                'Codigo'    =>  trim($dx->Diagnostico->codigoCIEsinPto) ,//$dx->Diagnostico->Codigo,
                'TipoAct'   =>  'DX',
                'IdSubclasificacionDx'  => $dx->IdSubclasificacionDx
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
                'TipoP'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='P'? 'X': '') : '',
                'TipoD'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='D'? 'X': '') : '',
                'TipoR'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='R'? 'X': '') : '',
                'Lab1'          =>  $procedimiento->HisLab->Valor ?? '',
                'Lab2'          =>  $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          =>  $procedimiento->HisLab3->Valor ?? '',
                'IdLab1'        =>  $procedimiento->IdHisLab,
                'IdLab2'        =>  $procedimiento->IdHisLab2,
                'IdLab3'        =>  $procedimiento->IdHisLab3,
                'Codigo'        =>  trim($procedimiento->Producto->Codigo),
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
                'IdSubclasificacionDx' => $actividad->IdSubclasificacionDx,
                'TipoP'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='P'? 'X': '') : '',
                'TipoD'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='D'? 'X': '') : '',
                'TipoR'         =>  $subClasificacionDx ? ($subClasificacionDx->Codigo =='R'? 'X': '') : '',
                'Lab1'          =>  $actividad->HisLab->Valor ?? '',
                'Lab2'          =>  $actividad->HisLab2->Valor ?? '',
                'Lab3'          =>  $actividad->HisLab3->Valor ?? '',
                'IdLab1'        =>  $actividad->IdHisLab,
                'IdLab2'        =>  $actividad->IdHisLab2,
                'IdLab3'        =>  $actividad->IdHisLab3,
                'Codigo'        =>  trim($actividad->Producto->Codigo),
                'TipoAct'       =>  'PRO'
            ];
            $detalles->push($item);
            $counter++;
        }

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'Edad' => $this->Edad,
            'HoraIngreso' => $this->HoraIngreso,
            'FechaIngreso' => $this->FechaIngreso,
            'IdServicioIngreso' => $this->IdServicioIngreso,
            'IdMedicoIngreso' => $this->IdMedicoIngreso,
            'IdTipoCondicionAlServicio' => $this->IdTipoCondicionAlServicio,
            'IdTipoCondicionALEstab' => $this->IdTipoCondicionALEstab,
            'IdTipoServicio' => $this->IdTipoServicio,
            'Paciente' => $this->Paciente,
            'IdFinanciamiento' => $this->IdFormaPago,
            'Etnia' => $this->paciente->Etnia->IdEtniaSis,
            'DistritoProcedencia' => $this->paciente->DistritoProcedencia->Nombre
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Nombre.')'
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')',
            'CentroPoblado' => '',
            'Edad' => $this->Edad,
            'IdEdad'  => $this->IdTipoEdad,
            'TipoEdad' => $this->TipoEdad->Codigo,
            'TipoSexo' => $this->Paciente->Sexo->IdTipoSexo,
            'CondicionS' => $this->IdTipoCondicionAlServicio,
            'CondicionE' => $this->IdTipoCondicionALEstab,
            'Detalles' => $detalles,

        ];
    }
}
