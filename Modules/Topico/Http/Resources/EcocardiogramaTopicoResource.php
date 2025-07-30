<?php

namespace Modules\Topico\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class EcocardiogramaTopicoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $paciente = $this->atencionEco->paciente;
        return [
            'IdEcocardiograma' => $this->IdEcocardiograma ?? null,
            'IdAtencion' => $this->IdAtencion ?? null,
            'FechaRegistro' => $this->FechaRegistro ? $this->FechaRegistro->format('Y-m-d H:i') : null,
            'IdUsuarioCrea' => $this->IdUsuarioCrea ?? null,
            'UsuarioRegistro' => $this->usuario->ApellidosNombres ?? null,
            
            'Situs' => $this->Situs ?? null,
            'ConcordanciaAV' => $this->ConcordanciaAV ?? null,
            'ConcordanciaVA' => $this->ConcordanciaVA ?? null,
            'ComunicacionAO' => $this->ComunicacionAO ?? null,
            'ArteriasCoronarias' => $this->ArteriasCoronarias ?? null,
            'Conclusiones' => $this->Conclusiones ?? null,
            'PartesCorazon' => EcocardiogramaTopicoPartesResource::collection(
                $this->partesCorazon ? $this->partesCorazon->sortBy('Numero') : []
            ),
            'Paciente' => $paciente->ApellidosNombres ?? null,
            'Edad' => $paciente->EdadText ?? null,
            'Servicio' => $this->atencionEco->servicioIngreso->Nombre ?? null,
            'Sexo' => optional($paciente->sexo)->Descripcion,
            'IdTipoSexo' => $paciente->IdTipoSexo,
            'NroDocumento' => $paciente->NroDocumento,
            'DocIdentidad' => optional($paciente->docIdentidad)->Descripcion,
            'ProductosDeRecetas' => $this->whenLoaded('atencionEco', function () {
                return $this->atencionEco->recetas
                    // ->where('IdPuntoCarga', 20)
                    ->flatMap(function ($receta) {
                        return $receta->detalles->map(function ($detalle) {
                            return [
                                'IdProducto' => $detalle->producto->IdProducto ?? null,
                                'NombreProducto' => $detalle->producto->Nombre ?? null,
                            ];
                        });
                })->values();
            }),
        ];
    }
}
