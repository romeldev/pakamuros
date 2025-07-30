<?php

namespace Modules\AnatoPatologia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $cantidadSoli = $this->atencionAnato->servicioIngreso->EsAnatomiaPatologica ?? null;
        return [

            'IdSolicitud' => $this->IdSolicitud,
            'Firma' => FirmaResource::make($this->firma), // crear firma resoruce
            'IdTipoSolicitud' => $this->IdTipoSolicitud,
            'IdProcedimiento' => $this->IdProcedimiento,
            'IdBiopsiaPieza' => $this->IdBiopsiaPieza,
            'IdUsuario' => $this->IdUsuario,
            'IdDiagnostico' => $this->IdDiagnostico ?? null,
            'Cantidad' => $this->Cantidad,
            'CantidadSoli' => $cantidadSoli,
            'CodigoMuestra' => $this->CodigoMuestra,
            'Correlativo' => $this->Correlativo ?? null,
            'Estado' => $this->Estado,
            'nombrePaciente' => $this->atencionAnato->paciente->ApellidosNombres,
            'nombreSolicitud' => $this->solicitudAnato->Descripcion ?? null,
            'IdAtencion' => $this->IdAtencion ?? null,
            'IdEvolucion' => $this->IdEvolucion ?? null,

            'IdInforme' => $this->informe->IdInforme ?? null,

            'IdUsuario' => $this->IdUsuario,
            // 'servicioIngreso' => $this->atencion->estanciaActual->servicio->Nombre,
            'FechaRegistro' => $this->FechaRegistro ? $this->FechaRegistro->format('Y-m-d H:i') : null,
            'nombreUsuario' => $this->usuario->Nombres . ' ' . $this->usuario->ApellidoPaterno. ' ' . $this->usuario->ApellidoMaterno,  // Nombres' en el modelo Empleado

            /// Si la solicitud es de tipo 3, incluir detalles de DetalleCervical
            'detalles' => $this->IdTipoSolicitud == 3 ? [
                'UltimaRegla' => $this->detalleCervical->UltimaRegla ?? null,
                'Embarazada' => $this->detalleCervical->Embarazada ?? null,
                'UsaAnti' => $this->detalleCervical->UsaAnti ?? null,
                'NombreAnti' => $this->detalleCervical->NombreAnti ?? null,
                'Sintomas' => $this->detalleCervical->Sintomas ?? null,
                'Colposcopia' => $this->detalleCervical->Colposcopia ?? null,
                'FechaColposcopia' => $this->detalleCervical->FechaColposcopia ?? null,
                'ResulColposcopia' => $this->detalleCervical->ResulColposcopia ?? null,
                'Hallazgos' => $this->detalleCervical->Hallazgos ?? null,
            ] : (in_array($this->IdTipoSolicitud, [4, 5]) ? [
                'DatosMuestraCito' => $this->detalleCitologia->DatosMuestraCito ?? null,
                'TiempoEnf' => $this->detalleCitologia->TiempoEnf ?? null,
                'SintPrincipal' => $this->detalleCitologia->SintPrincipal ?? null,
                'RelatoEnf' => $this->detalleCitologia->RelatoEnf ?? null,
                'Examenes' => $this->detalleCitologia->examenes->map(function ($examen) {
                    return [
                        'IdTipoExamen' => $examen->IdTipoExamen,
                        'Descripcion' => $examen->Descripcion,
                        'Comentario' => $examen->Comentario,
                    ];
                }),
            ] : (in_array($this->IdTipoSolicitud, [1, 2, 6]) ? [
                'MotivoEstudio' => $this->detallesBiospia->MotivoEstudio ?? null,
                'DatosClinicos' => $this->detallesBiospia->DatosClinicos ?? null,
                'DatosMuestra' => $this->detallesBiospia->DatosMuestra ?? null,
                // 'Diagnosticos' => $this->detallesBiospia->diagnosticos->map(function ($diagnostico) {
                //     return [
                //         'IdDiagnostico' => $diagnostico->IdDiagnostico,
                //         'Codigo' => $diagnostico->Codigo,
                //         'Descripcion' => $diagnostico->Descripcion,
                //         'Tipo' => $diagnostico->Tipo,
                //     ];
                // }),
            ] : null)),
        ];

    }

}
