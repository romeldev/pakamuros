<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaAtencionShowResource extends JsonResource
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
            'IdFuaAtencion' => $this->IdFuaAtencion,
            'FuaDisa' => $this->FuaDisa,
            'FuaLote' => $this->FuaLote,
            'FuaNumero' => $this->FuaNumero,

            'IdAtencion' => $this->IdAtencion,
            'IpressRenaes' => $this->IpressRenaes,
            'IpressNombre' => $this->Ipress->Nombre,

            // Colegio
            'CodigoIE' => $this->CodigoIE,
            'IdNivelIE' => $this->IdNivelIE,
            'IdGradoIE' => $this->IdGradoIE,
            'SeccionIE' => $this->SeccionIE,

            // Personal que atiende
            'PersonalAtiende' => $this->PersonalAtiende,
            'CodigoOfertaFlexible' => $this->CodigoOfertaFlexible,
            'IdLugarAtencion' => $this->IdLugarAtencion,
            'IdTipoAtencion' => $this->IdTipoAtencion,
            'OrigenRefRenaes' => $this->OrigenRefRenaes,
            'OrigenRefNumero' => $this->OrigenRefNumero,
            'OrigenRef' => $this->EstablecimientoOrigen->CodigoNombre,

            // Datos del asegurado/Usuario
            'IdTipoDocumento' => $this->IdTipoDocumento,
            'NumeroDocumento' => $this->NumeroDocumento,
            'NumeroHistoria' => $this->NumeroHistoria,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'OtrosNombres' => $this->OtrosNombres,
            'IdSexo' => $this->IdSexo,
            'IdEtnia' => $this->IdEtnia,
            'IdEdad' => $this->IdEdad,
            'Edad' => $this->Edad,
            'IdCondicionMaterna' => $this->IdCondicionMaterna,
            'FechaParto' => $this->FechaParto,
            'FechaNacimiento' => $this->FechaNacimiento,
            'FechaFallecimiento' => $this->FechaFallecimiento,
            'AfiliacionDisa' => $this->AfiliacionDisa,
            'AfiliacionTipoFormato' => $this->AfiliacionTipoFormato,
            'AfiliacionNroFormato' => $this->AfiliacionNroFormato,
            'IdSiasis' => $this->IdSiasis,

            // Datos de la atencion
            'FechaAtencion' => $this->FechaAtencion,
            'CodigoUps' => $this->CodigoUps,
            'CodigoAutorizacion' => $this->CodigoAutorizacion,
            'NroFuaVincular' => $this->NroFuaVincular,

            // Concepto Prestacional
            'IdModalidadAtencion' => $this->IdModalidadAtencion,
            'CpAutorizacion' => $this->CpAutorizacion,
            'CpMonto' => $this->CpMonto,
            'CodigoPrestacion' => $this->CodigoPrestacion,

            // Hospitalizacion
            'FechaIngresoHos' => $this->FechaIngresoHos,
            'FechaAltaHos' => $this->FechaAltaHos,
            'FechaCorteAdmin' => $this->FechaCorteAdmin,

            // Salida
            'IdDestinoAsegurado' => $this->IdDestinoAsegurado,
            'DestinoRefRenaes' => $this->DestinoRefRenaes,
            'DestinoRefNumero' => $this->DestinoRefNumero,

            'Medicamentos' => $this->FuaAtencionMedicamentos->map(function($detalle){
                return [
                    'Codigo' => $detalle->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPrescrita,
                    'CantidadEntregada' => $detalle->CantidadEntregada,
                    'PrecioUnitario' => $detalle->PrecioUnitario,
                    'CodigoDx' => $detalle->CodigoDx,
                    'Descripcion' => $detalle->Producto->Nombre,
                    'NumeroDx' => $detalle->NumeroDx,
                ];
            }),

            'Insumos' => $this->FuaAtencionInsumos->map(function($detalle){
                return [
                    'Codigo' => $detalle->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPrescrita,
                    'CantidadEntregada' => $detalle->CantidadEntregada,
                    'PrecioUnitario' => $detalle->PrecioUnitario,
                    'CodigoDx' => $detalle->CodigoDx,
                    'Descripcion' => $detalle->Producto->Nombre,
                    'NumeroDx' => $detalle->NumeroDx,
                ];
            }),

            'Procedimientos' => $this->FuaAtencionProcedimientos->map(function($detalle){
                return [
                    'Codigo' => $detalle->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPrescrita,
                    'CantidadEjecutada' => $detalle->CantidadEjecutada,
                    'PrecioUnitario' => $detalle->PrecioUnitario,
                    'CodigoDx' => $detalle->CodigoDx,
                    'Descripcion' => $detalle->Producto->Nombre,
                    'NumeroDx' => $detalle->NumeroDx,
                    // (new)
                    'CodigoCPMS' => $detalle->CodigoCPMS,
                    'Resultado' => $detalle->Resultado,
                    'IdTipoDocProf' => $detalle->IdTipoDocProf,
                    'NroDocProf' => $detalle->NroDocProf,
                ];
            }),

            'Diagnosticos' => $this->FuaAtencionDiagnosticos->map(function($detalle){
                return [
                    'NumeroDx' => $detalle->NumeroDx,
                    'CodigoDx' => $detalle->CodigoDx,
                    'NumeroDx' => $detalle->NumeroDx,
                    'TipoIE' => $detalle->TipoIE,
                    'TipoDPR' => $detalle->TipoDPR,
                    'Descripcion' => $detalle->Diagnostico->Descripcion,
                ];
            }),

        ];
    }
}
