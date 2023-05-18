<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FuaAtencionResource extends JsonResource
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
            'FuaDisa' => $this->FuaDisa,
            'FuaLote' => $this->FuaLote,
            'FuaNumero' => $this->FuaNumero,
            
            'IdAtencion' => $this->IdAtencion,
            'IpressRenaes' => $this->IpressRenaes,
    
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
    
            // Datos de la atencion
            'FechaAtencion' => $this->FechaAtencion,
            'CodigoUps' => $this->CodigoUps,
            'CodigoAutorizacion' => $this->CodigoAutorizacion,
            'NroFuaVincular' => $this->NroFuaVincular,
    
            // Concepto Prestacional
            'IdModalidadAtencion' => $this->IdModalidadAtencion,
            'CpAutorizacion' => $this->CpAutorizacion,
            'CpMonto' => $this->CpMonto,
    
            // Hospitalizacion
            'FechaIngresoHos' => $this->FechaIngresoHos,
            'FechaAltaHos' => $this->FechaAltaHos,
            'FechaCorteAdmin' => $this->FechaCorteAdmin,
    
            // Salida
            'IdDestinoAsegurado' => $this->IdDestinoAsegurado,
            'DestinoRefRenaes' => $this->DestinoRefRenaes,
            'DestinoRefNumero' => $this->DestinoRefNumero,

            'Diagnosticos' => $this->FuaAtencionDiagnosticos,
            'Medicamentos' => $this->FuaAtencionMedicamentos,
            'Procedimientos' => $this->FuaAtencionProcedimientos,
        ];
    }
}
