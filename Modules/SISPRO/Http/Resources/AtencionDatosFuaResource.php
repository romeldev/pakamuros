<?php

namespace Modules\SISPRO\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDatosFuaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        dd($this->FarmItems);
        dd([
            'IdCuenta' => $this->IdCuenta,
            'IdAtencion' => $this->IdAtencion,
            'EsReferencia' => $this->EsReferencia,
            'TipoAtencion' => $this->TipoAtencion,
            'EvolucionDiagnosticos' => $this->EvolucionDiagnosticos->toArray(),
            'RecetasDetallesFarm' => $this->RecetasDetallesFarm->toArray(),
            'RecetasDetallesServ' => $this->RecetasDetallesServ->toArray(),
        ]);

        $diagnosticos = $this->AtencionDiagnosticos->map(function($dx, $index) {
            return [
                // 'IdDiagnostico' => $dx->IdDiagnostico,
                'NumeroDx' => $index+1,
                'CodigoDx' => trim($dx->Diagnostico->codigoCIEsinPto),
                'TipoIE' => $dx->TipoIE,
                'TipoDPR' => $dx->SubClasificacionDx->Codigo,
                'Descripcion' => $dx->Diagnostico->Descripcion,
            ];
        });


        $ipress = Establecimiento::firstWhere('Codigo', parametro('280'));

        // dd($ipress);

        return [
            'FuaDisa' => $this->FuaDisa,
            'FuaLote' => $this->FuaLote,
            'FuaNumero' => $this->FuaNumero,

            'IpressRenaes' => $ipress->Codigo,
            'IpressNombre' => $ipress->Nombre,

            // Personal que atiende
            'PersonalAtiende' => 1, // DE LA IPRESS
            'CodigoOfertaFlexible' => null,
            'IdLugarAtencion' => 1, // INTRAMURAL
            'IdTipoAtencion' => $this->TipoAtencion,
            'OrigenRefRenaes' => $this->DatosAdicionales->EstablecimientoOrigen->Codigo,
            'OrigenRefNumero' => $this->DatosAdicionales->NroReferenciaOrigen,
            'OrigenRef' => $this->DatosAdicionales->EstablecimientoOrigen->Codigo.' - '.$this->DatosAdicionales->EstablecimientoOrigen->Nombre,

            // Datos del asegurado/Usuario
            'IdTipoDocumento' => $this->Paciente->IdDocIdentidad,
            'NumeroDocumento' => $this->Paciente->NroDocumento,
            'NumeroHistoria' => $this->Paciente->NroHistoriaClinica,
            'ApellidoPaterno' => $this->Paciente->ApellidoPaterno,
            'ApellidoMaterno' => $this->Paciente->ApellidoMaterno,
            'PrimerNombre' => $this->Paciente->PrimerNombre,
            'OtrosNombres' => $this->Paciente->OtrosNombres,
            'IdSexo' => $this->Paciente->IdTipoSexo,
            'IdEtnia' => $this->Paciente->IdEtnia,
            'IdEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'IdCondicionMaterna' => 0,
            'FechaParto' => null,
            'FechaNacimiento' => $this->Paciente->FechaNacimiento->format('Y-m-d'),
            'FechaFallecimiento' => null,

            'AfiliacionDisa' => $this->DatosAdicionales->sisFiliacion->AfiliacionDisa,
            'AfiliacionTipoFormato' => $this->DatosAdicionales->sisFiliacion->AfiliacionTipoFormato,
            'AfiliacionNroFormato' => $this->DatosAdicionales->sisFiliacion->AfiliacionNroFormato,

            // Datos de la atencion
            'IdAtencion' => $this->IdAtencion,
            'FechaAtencion' => $this->FechaHoraIngreso->format('Y-m-d\TH:i'),
            'CodigoUps' => $this->ServicioIngreso->codigoServicioRenaes,
            'CodigoAutorizacion' => null,
            'NroFuaVincular' => null,

            // Concepto Prestacional
            'IdModalidadAtencion' => 1, // Atencion Directa
            'CpAutorizacion' => null,
            'CpMonto' => null,
            'CodigoPrestacion' => $this->calCodigoPrestacional(),

            // Hospitalizacion
            'FechaIngresoHos' => null,
            'FechaAltaHos' => null,
            'FechaCorteAdmin' => null,

            'Diagnosticos' => $diagnosticos,

            'Medicamentos' => $this->RecetasDetallesFarm->map(function($detalle) use($diagnosticos) {
                return [
                    'Codigo' => $detalle->Item->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPedida,
                    'CantidadEntregada' => $detalle->CantidadDespachada,
                    'PrecioUnitario' => $detalle->Precio,
                    'Descripcion' => trim($detalle->Item->Nombre),
                    'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto),
                ];
            }),

            'Procedimientos' => $this->RecetasDetallesServ->map(function($detalle) use($diagnosticos) {
                // $dx = $diagnosticos->firstWhere('IdDiagnostico', $detalle->idDiagnostico);
                return [
                    'Codigo' => $detalle->Item->Codigo,
                    'CantidadPrescrita' => $detalle->CantidadPedida,
                    'CantidadEjecutada' => $detalle->CantidadDespachada?? 0,
                    'PrecioUnitario' => $detalle->Precio,
                    'Descripcion' => trim($detalle->Item->Nombre),
                    'Tipo' => $detalle->Receta->PuntoCarga->Descripcion,
                    'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto)


                ];
            }),
        ];
    }
}
