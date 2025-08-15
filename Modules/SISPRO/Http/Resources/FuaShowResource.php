<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SIS\Models\FuaError;
use Modules\SISPRO\Models\FuaObservacion;

class FuaShowResource extends JsonResource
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
            'IdFua' => $this->IdFua,
            'IdEstado' => $this->IdEstado,
            'Estado' => $this->Estado,
            'FuaDisa' => $this->FuaDisa,
            'Lote' => $this->Lote,
            'Correlativo' => $this->Correlativo,

            'IdAtencion' => $this->IdAtencion,
            'IdAtenciones' => $this->Atenciones->pluck('IdAtencion'),
            'IdCuentas' => $this->Atenciones->pluck('IdCuenta'),
            'IpressRenaes' => $this->IpressRenaes,
            'IpressNombre' => $this->Ipress->Nombre,

            // Colegio
            'IE' => $this->Iiee->CodigoNombre,
            'CodigoIE' => $this->CodigoIE,
            'IdNivelIE' => $this->IdNivelIE,
            'IdGradoIE' => $this->IdGradoIE,
            'SeccionIE' => $this->SeccionIE,
            'IdTurnoIE' => $this->IdTurnoIE,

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
            'ApellidosNombres' => $this->ApellidosNombres,
            'IdSexo' => $this->IdSexo,
            'IdEtnia' => $this->IdEtnia,
            'IdEdad' => $this->IdEdad,
            'Edad' => $this->Edad,
            'IdCondicionMaterna' => $this->IdCondicionMaterna,
            'FechaParto' => $this->FechaParto,
            'FechaNacimiento' => $this->FechaNacimiento,
            'FechaFallecimiento' => $this->FechaFallecimiento,

            // afiliacion
            'IdSiasis' => $this->IdSiasis,
            'AfiliacionDisa' => $this->AfiliacionDisa,
            'AfiliacionTipoFormato' => $this->AfiliacionTipoFormato,
            'AfiliacionNroFormato' => $this->AfiliacionNroFormato,
            'AfiliacionCodigo' => $this->AfiliacionCodigo,
            'AfiliacionNroIntegrante' => $this->AfiliacionNroIntegrante,
            'AfiliacionIdPlan' => $this->AfiliacionIdPlan,
            'AfiliacionGrupoPob' => $this->AfiliacionGrupoPob,

            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,

            // Datos de la atencion
            'FechaAtencion' => $this->FechaAtencion,
            'CodigoUps' => $this->CodigoUps,
            'CodigoAutorizacion' => $this->CodigoAutorizacion,
            'FuaVinculado' => $this->FuaVinculado,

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
            'DestinoRef' => $this->DestinoRefEstab->CodigoNombre,

            'Medicamentos' => $this->FuaMedicamentos->map(function($detalle){
                return [
                    'Codigo' => $detalle->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPrescrita,
                    'CantidadEntregada' => $detalle->CantidadEntregada,
                    'PrecioUnitario' => $detalle->PrecioUnitario,
                    'CodigoDx' => $detalle->CodigoDx,
                    // 'Descripcion' => $detalle->Producto->Nombre,
                    'Descripcion' => $detalle->Producto->Descripcion,
                    'NumeroDx' => $detalle->NumeroDx,
                ];
            }),

            'Insumos' => $this->FuaInsumos->map(function($detalle){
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

            'Procedimientos' => $this->FuaProcedimientos->map(function($detalle){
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

                    'IdTipoPersonal' => $detalle->IdTipoPersonal,
                    'IdEspecialidad' => $detalle->IdEspecialidad,
                ];
            }),

            // 'Diagnosticos' => $this->FuaDiagnosticos->map(function($detalle){
            //     return [
            //         'NumeroDx' => $detalle->NumeroDx,
            //         'CodigoDx' => $detalle->CodigoDx,
            //         'NumeroDx' => $detalle->NumeroDx,
            //         'TipoIE' => $detalle->TipoIE,
            //         'TipoDPR' => $detalle->TipoDPR,
            //         'Descripcion' => $detalle->Diagnostico->Descripcion,
            //     ];
            // }),

            'Diagnosticos' => $this->FuaDiagnosticos->map(function($detalle){
                return [
                    'NumeroDx' => $detalle->NumeroDx,
                    'CodigoDx' => $detalle->CodigoDx,
                    'NumeroDx' => $detalle->NumeroDx,
                    'TipoIE' => $detalle->TipoIE,
                    'TipoDPR' => $detalle->TipoDPR,
                    'Descripcion' => $detalle->Diagnostico->Descripcion,
                ];
            })->sortBy('NumeroDx')->toArray(),

            'Responsable' =>  [
                'IdEmpleado' => $this->FuaResponsable->IdEmpleado,
                'IdTipoDocumento' => $this->FuaResponsable->IdTipoDocumento,
                'NumeroDocumento' => $this->FuaResponsable->NumeroDocumento,
                'IdTipoPersonal' => $this->FuaResponsable->IdTipoPersonal,
                'IdEspecialidad' => $this->FuaResponsable->IdEspecialidad,
                'EsEgresado' => $this->FuaResponsable->EsEgresado,
                'Colegiatura' => $this->FuaResponsable->Colegiatura,
                'Rne' => $this->FuaResponsable->Rne,
                'ApellidosNombres' => $this->FuaResponsable->Empleado->ApellidosNombres,
            ],


            'Smis' => $this->FuaSmis->map(function($detalle) {
                return [
                    'Codigo' => $detalle->Codigo,
                    'Resultado' => $detalle->Resultado,
                    'Descripcion' => $detalle->Preventivo->Descripcion,
                ];
            }),

            'Observaciones' =>  FuaObservacionResource::collection($this->FuaObservaciones),
            'Observacion' => $this->Observacion,
            'Manual' => $this->Manual,
            'IdResponsableFinal' => $this->IdResponsableFinal,

            'ServiciosAdicionales' => $this->FuaServiciosAdicionales->map(function($detalle) {
                return $detalle->Codigo;
            }),

            'OrdenProcedimiento' => $this->OrdenProcedimiento,
            'Error' => $this->getFuaError(),
        ];
    }


    private function getFuaError()
    {
        $error = FuaError::where([
            'IdFua' => $this->IdFua,
            'IdPackage' => $this->IdPaqueteActual,
        ])->first();


        if($error) {
            return $error->Observations;
        }

        // $error = $this->FuaError;
        // if($error->IdFuaError) {
        //     return $error->Observations;
        // }

        return null;
    }

    public function buidlSmiVariables($items)
    {
        $variables = [];
        foreach($items as $item){
            if($item->Codigo=='901' || $item->Codigo=='301'){
                $item901 = $items->firstWhere('Codigo', '901');
                $item301 = $items->firstWhere('Codigo', '301');
                $variables['Actividad_901301'] = $item901->Resultado.'/'.$item301->Resultado;

            }else{
                $variables['Actividad_'.$item->Codigo] = $item->Resultado;
            }
        }

        return $variables;
    }
}
