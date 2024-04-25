<?php

namespace Modules\ConsultaExterna\Http\Resources;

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
        foreach ($this->AtencionDiagnosticos as $key => $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->SubClasificacionDx->Codigo=='P'? 'X': '',
                'TipoD'     =>  $dx->SubClasificacionDx->Codigo=='D'? 'X': '',
                'TipoR'     =>  $dx->SubClasificacionDx->Codigo=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'Codigo'    =>  trim($dx->Diagnostico->codigoCIEsinPto) ,//$dx->Diagnostico->Codigo,
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->Procedimientos as $key => $procedimiento) {

            //$diagnostico = buscarDX($atencion->AtencionDiagnosticos, $procedimiento->IdDiagnostico);
            $subClasificacionDx = $procedimiento->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'Descripcion'   => $procedimiento->Producto->Nombre,
                'TipoP'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='P'? 'X': '') : '',
                'TipoD'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='D'? 'X': '') : '',
                'TipoR'         => $subClasificacionDx ? ($subClasificacionDx->Codigo =='R'? 'X': '') : '',
                'Lab1'          => $procedimiento->HisLab->Valor ?? '',
                'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
                'Codigo'        => trim($procedimiento->Producto->Codigo),
            ];
            $detalles->push($item);
            $counter++;
        }

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'Paciente' => $this->Paciente,
            'FechaIngreso' => $this->FechaIngreso,
            'Financiamiento' => $this->IdFormaPago,
            'Etnia' => $this->paciente->Etnia->IdEtniaSis,
            'DistritoProcedencia' => $this->paciente->DistritoProcedencia->Nombre
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Nombre.')'
                                    .' ('.$this->paciente->DistritoProcedencia->Provincia->Departamento->Nombre.')',
            'CentroPoblado' => '',
            'Edad' => $this->Edad,
            'TipoEdad' => $this->TipoEdad->Codigo,
            'TipoSexo' => $this->Paciente->Sexo->IdTipoSexo,
            'CondicionS' => $this->IdTipoCondicionAlServicio,
            'CondicionE' => $this->IdTipoCondicionALEstab,
            'Detalles' => $detalles,


        ];
    }
}
