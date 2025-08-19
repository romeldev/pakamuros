<?php

namespace Modules\His\Models;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\ClasificacionDx;
use Modules\ConsultaExterna\Models\HisLab;

class AtencionHis extends Atencion
{

    public function getActividadesAttribute(){
        $counter = 1;
        $detalles = collect([]);

        $diagnosticos = $this->AtencionDiagnosticos
                        ->groupBy('IdDiagnostico')
                        ->flatMap(fn($group) => $group->count()>1 ? [$group->first(fn($item) => $item->IdClasificacionDx !== ClasificacionDx::EGRESO)] : $group)
                        ->values();

        foreach ($diagnosticos as $dx) {
            $item = (object) [
                'Orden' => $counter,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoDx'    =>  $dx->SubClasificacionDx->Codigo,
                'Lab1'          =>  self::Lab($dx->HisLab, $dx->LabsNumericos[0] ?? null),
                'Lab2'          =>  self::Lab($dx->HisLab2, $dx->LabsNumericos[1] ?? null),
                'Lab3'          =>  self::Lab($dx->HisLab3, $dx->LabsNumericos[2] ?? null),
                'IdHisLab'  =>  $dx->IdHisLab,
                'IdHisLab2' =>  $dx->IdHisLab2,
                'IdHisLab3' =>  $dx->IdHisLab3,
                'Codigo'    =>  trim($dx->Diagnostico->CodigoHis),
                'TipoItem'  =>  optional($dx->Diagnostico->ActividadHis)->Tipo,
                'TipoAct'   =>  'DX',
                'CodigoLote'   =>  null,
                'LabsNumericos' => $dx->LabsNumericos,
                'ValorNumericoLabs' => $dx->ValorNumericoLabs,

            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->Procedimientos as $procedimiento) {

            $subClasificacionDx = $procedimiento->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'Descripcion'   =>  $procedimiento->Producto->Nombre,
                'TipoDx'        =>  $subClasificacionDx->Codigo,
                'Lab1'          =>  self::Lab($procedimiento->HisLab, $procedimiento->LabsNumericos[0] ?? null),
                'Lab2'          =>  self::Lab($procedimiento->HisLab2, $procedimiento->LabsNumericos[1] ?? null),
                'Lab3'          =>  self::Lab($procedimiento->HisLab3, $procedimiento->LabsNumericos[2] ?? null),
                'IdHisLab'      =>  $procedimiento->IdHisLab,
                'IdHisLab2'     =>  $procedimiento->IdHisLab2,
                'IdHisLab3'     =>  $procedimiento->IdHisLab3,
                'Codigo'        =>  trim($procedimiento->Producto->CodigoHis),
                'TipoItem'      =>  optional($procedimiento->Producto->ActividadHis)->Tipo,
                'TipoAct'       =>  'PRO',
                'CodigoLote'    =>  null,
                'LabsNumericos' => $procedimiento->LabsNumericos,
                'ValorNumericoLabs' => $procedimiento->ValorNumericoLabs,
            ];
            $detalles->push($item);
            $counter++;
        }

        foreach ($this->OtrasActividades as $actividad) {

            $subClasificacionDx = $actividad->SubClasificacionDx;

            $item = (object) [
                'Orden' => $counter,
                'Descripcion'   =>  $actividad->Producto->Nombre,
                'TipoDx'        =>  $subClasificacionDx->Codigo,
                'Lab1'          =>  self::Lab($actividad->HisLab, $actividad->LabsNumericos[0] ?? null),
                'Lab2'          =>  self::Lab($actividad->HisLab2, $actividad->LabsNumericos[1] ?? null),
                'Lab3'          =>  self::Lab($actividad->HisLab3, $actividad->LabsNumericos[2] ?? null),
                'IdHisLab'      =>  $actividad->IdHisLab,
                'IdHisLab2'     =>  $actividad->IdHisLab2,
                'IdHisLab3'     =>  $actividad->IdHisLab3,
                'Codigo'        =>  trim($actividad->Producto->CodigoHis),
                'TipoItem'      =>  optional($actividad->Producto->ActividadHis)->Tipo,
                'TipoAct'       =>  'PRO',
                'CodigoLote'    =>  null,
                'LabsNumericos' => $actividad->LabsNumericos,
                'ValorNumericoLabs' => $actividad->ValorNumericoLabs,
            ];
            $detalles->push($item);
            $counter++;
        }

        return $detalles;
    }

    static function Lab($lab, $labNumerico){
        if(!$lab) return null;
        return (Object)[
            'Id' => $lab->Id,
            'Codigo' => $lab->Codigo,
            'Descripcion' => $lab->Descripcion,
            'Estado' => $lab->Estado,
            'Valor' => ($lab->Codigo == HisLab::LAB_COD_NUMERIC && $lab->Estado == '1') ? $labNumerico : $lab->Valor,
        ];

    }



}
