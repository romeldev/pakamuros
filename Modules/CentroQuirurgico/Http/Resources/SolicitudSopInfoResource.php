<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudSopInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $paciente = Paciente::find($this->paciente_id);

        $diagnosticos = $this->Diagnosticos->map(function($item) {
            return [
                'IdDiagnostico' => $item->IdDiagnostico,
                'Codigo' => TRIM($item->CodigoCIE10),
                'Descripcion' => $item->Descripcion,
            ];
        });

        return [
            'IdSolicitudSop' => $this->id,
            'Diagnosticos' => $diagnosticos,

            'Cirugias' => $this->IntervencionesPivot->map(function($item) use($diagnosticos) {
                $dx = $diagnosticos->firstWhere('Codigo', trim($item->CodigoCIE10));
                return [
                    'IdProducto' => $item->producto_id,
                    'Codigo' => $item->producto->Codigo,
                    'Nombre' => $item->producto->Nombre,
                    'Tipo' => $item->tipo,
                    'IdDiagnostico' => $dx? $dx['IdDiagnostico'] : null,
                ];
            }),

            'Paciente' => [
                'FechaNacimiento' => $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('Y-m-d') : null,
                'NumeroHistoria' => $paciente->NumeroHistoria,
                'NumeroArchivo' => $paciente->NumeroArchivo,
                'ApellidosNombres' => $paciente->ApellidosNombres,
                'IdTipoSexo' => $paciente->IdTipoSexo,
                'TipoSexo' => $paciente->Sexo->Descripcion,
                'Edad' => $paciente->EdadText,
            ],
        ];
    }
}
