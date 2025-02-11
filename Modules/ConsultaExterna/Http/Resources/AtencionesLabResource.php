<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionesLabResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdOrdenLaboratorio'    => $this->IdOrdenLaboratorio,
            'TipoReferencia'        => $this->TipoReferencia,
            'CodigoReferencia'      => $this->CodigoReferencia,
            'IdCuenta'              => $this->id_atencion,
            'IdReceta'              => $this->IdReceta,
            'ApellidosNombres'      => $this->ApellidosNombres,
            'NroDocumento'          => $this->NroDocumento,
            'NroHistoriaClinica'    => $this->NroHistoriaClinica,
            'Sexo'                  => $this->Sexo,
            'Edad'                  => $this->Edad,
            'Estado'                => $this->Estado,
            'EstadoColor'           => $this->Estado == 'Completado' ? 'success' : ($this->Estado == 'Ingresado' ? 'primary' : ($this->Estado == 'Procesando' ? 'warning' : "error")),
            // 'RequierePago'          => optional($this->FuenteFinanciamiento->TipoFinanciamiento)->GeneraPago ?? false,
            'EstadoImpresion'       => $this->EstadoImpresion,
            'NumeroImpresion'       => $this->NumeroImpresion == 0 ? null : $this->NumeroImpresion . ' Impreso',
            'EstadoColorImpresion'  => $this->EstadoImpresion == 'Impreso' ? 'error' : '',
            'FechaCreacion'         => $this->FechaCreacion,
            'DescripcionServicio'   => $this->DescripcionServicio,
            'DescripcionProcedencia' => $this->DescripcionProcedencia,
            'TipoServicio'          => $this->TipoServicio,
            'CustomViews'           => $this->CustomViews,
            'GeneraPago'            => $this->FuenteFinanciamiento->EsUsadoEnCaja,
           // 'DescripcionMedicoTratante'   => $this->DescripcionMedicoTratante,
            'DescripcionMedicoTratante' => explode(' - ', $this->DescripcionMedicoTratante)[0],
            'DescripcionExamenes' => $this->Examenes->pluck('Descripcion')->unique()->sort()->implode(', '),

            'NombreAreas' => $this->Areas->pluck('Nombre')->unique()->sort()->implode(', '),
            'Descripcion' => $this->Pruebas->pluck('Descripcion')->unique()->sort()->implode(', '),
            'Resultado' => $this->Pruebas->pluck('Resultado')->unique()->sort()->implode(', '),

            'Areas' => $this->Areas->map(function ($area) {
                return [
                    'IdAreaLaboratorio' => $area->IdAreaLaboratorio,
                    'Nombre'            => $area->Nombre,
                    'Examenes'          => $this->Examenes->where('IdAreaLaboratorio', $area->IdAreaLaboratorio)
                                        ->map(function ($examen) {
                                            return [
                                                'IdExamen'    => $examen->IdExamen,
                                                'Descripcion' => $examen->Descripcion,
                                                'Pruebas'     => $examen->Pruebas->map(function ($prueba) {
                                                    return [
                                                        'Descripcion'     => $prueba->Descripcion,
                                                        'Medida'          => $prueba->Medida,
                                                        'Resultado'       => $prueba->Resultado,
                                                        'ValorReferencia' => $prueba->valorReferencialFormateado(),
                                                        'ColorResultado'  => method_exists($prueba, 'switchValidarRes')
                                                            ? $prueba->switchValidarRes(
                                                                $prueba->TipoValorReferencial,
                                                                $prueba->Resultado,
                                                                $prueba->MinimoValorReferencial,
                                                                $prueba->MaximoValorReferencial
                                                            )
                                                            : 'grey--text', // ⚠️ Fallback si no hay método
                                                    ];
                                                }),
                                            ];
                                        })->values(),
                ];
            })->unique('IdAreaLaboratorio')->sortBy('Nombre')->values(),
        ];
    }
}