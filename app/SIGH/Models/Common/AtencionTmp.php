<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\SIS\Models\Fua;
use Modules\SIS\Models\FuaAtencion;
use Modules\SIS\Models\FuaAtencionDiagnostico;
use Modules\SIS\Models\FuaAtencionMedicamento;
use Modules\SIS\Models\FuaAtencionProcedimiento;

// usado para realizar los calculos par el fua
class AtencionTmp extends Atencion {

    public function getEsReferenciaAttribute()
    {
        return  $this->Origen->Codigo=='R';
    }

    public function getTipoAtencionAttribute()
    {
        return  $this->EsRefencia? 2: ($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? 1: ($this->IdTipoServicio==TipoServicio::EMERGENCIA? 3: null));
    }


    public function calRecetaDetallesFarm()
    {
        $detalles = $this->EvolucionRecetasFarm->flatMap(function ($evolucionRecetaFarm) {
            return $evolucionRecetaFarm->Detalles;
        });
        return $detalles;
    }

    public function calRecetaDetallesServ()
    {
        $detalles = $this->EvolucionRecetasServ->flatMap(function ($evolucionRecetaServ) {
            return $evolucionRecetaServ->Detalles;
        });
        return $detalles;
    }

    public function calDiagnosticos()
    {
        // return $this->EvolucionDiagnosticos;

        $evolucionDiagnosticos = $this->EvolucionDiagnosticos;

        // Agrupar por el atributo CodigoDX
        $grupos = $evolucionDiagnosticos->unique('IdDiagnostico')->values();

        // dd($grupos->toArray());

        return $grupos;

    }

    public function build()
    {
        $fua = Fua::where('FuaLote', 23)->first();

        $ipress = Establecimiento::firstWhere('Codigo', parametro('280'));

        $fuaAtencion = new FuaAtencion();

        $fuaAtencion->FuaDisa = $fua->FuaDisa;
        $fuaAtencion->FuaLote = $fua->FuaLote;
        $fuaAtencion->FuaNumero = 'AUTO';

        $fuaAtencion->IpressRenaes = $ipress->Codigo;
        // Colegio
        $fuaAtencion->CodigoIE = null;
        $fuaAtencion->IdNivelIE = null;
        $fuaAtencion->IdGradoIE = null;
        $fuaAtencion->SeccionIE = null;
        // Personal que atiende
        $fuaAtencion->PersonalAtiende = 1; // DE LA IPRESS;
        $fuaAtencion->CodigoOfertaFlexible = null;
        $fuaAtencion->IdLugarAtencion = 1; // INTRAMURAL
        $fuaAtencion->IdTipoAtencion = $this->TipoAtencion;
        $fuaAtencion->OrigenRefRenaes = $this->DatosAdicionales->EstablecimientoOrigen->Codigo;
        $fuaAtencion->OrigenRefNumero = $this->DatosAdicionales->NroReferenciaOrigen;
        // Datos del asegurado/Usuario
        $fuaAtencion->IdTipoDocumento = $this->Paciente->IdDocIdentidad;
        $fuaAtencion->NumeroDocumento = $this->Paciente->NroDocumento;
        $fuaAtencion->NumeroHistoria = $this->Paciente->NroHistoriaClinica;
        $fuaAtencion->ApellidoPaterno = $this->Paciente->ApellidoPaterno;
        $fuaAtencion->ApellidoMaterno = $this->Paciente->ApellidoMaterno;
        $fuaAtencion->PrimerNombre = $this->Paciente->PrimerNombre;
        $fuaAtencion->OtrosNombres = $this->Paciente->OtrosNombres;
        $fuaAtencion->IdSexo = $this->Paciente->IdTipoSexo;
        $fuaAtencion->IdEtnia = $this->Paciente->IdEtnia;
        $fuaAtencion->IdEdad = $this->IdTipoEdad;
        $fuaAtencion->Edad = $this->Edad;
        $fuaAtencion->IdCondicionMaterna = 0;
        $fuaAtencion->FechaParto = null;
        $fuaAtencion->FechaNacimiento = $this->Paciente->FechaNacimiento->format('Y-m-d');
        $fuaAtencion->FechaFallecimiento = null;
        $fuaAtencion->AfiliacionDisa = $this->DatosAdicionales->sisFiliacion->AfiliacionDisa;
        $fuaAtencion->AfiliacionTipoFormato = $this->DatosAdicionales->sisFiliacion->AfiliacionTipoFormato;
        $fuaAtencion->AfiliacionNroFormato = $this->DatosAdicionales->sisFiliacion->AfiliacionNroFormato;
        // Datos de la atencion
        $fuaAtencion->IdAtencion = $this->IdAtencion;

        $fuaAtencion->FechaAtencion = $this->FechaHoraIngreso->format('Y-m-d\TH:i');
        $fuaAtencion->CodigoUps = $this->ServicioIngreso->codigoServicioRenaes;
        $fuaAtencion->CodigoAutorizacion = null;
        $fuaAtencion->NroFuaVincular = null;
        // Concepto Prestacional
        $fuaAtencion->IdModalidadAtencion = 1; // Atencion Directa
        $fuaAtencion->CpAutorizacion = null;
        $fuaAtencion->CpMonto = null;
        $fuaAtencion->CodigoPrestacion = $this->calCodigoPrestacional();
        // Hospitalizacion
        $fuaAtencion->FechaIngresoHos = null;
        $fuaAtencion->FechaAltaHos = null;
        $fuaAtencion->FechaCorteAdmin = null;
        // Salida
        $fuaAtencion->IdDestinoAsegurado = null;
        $fuaAtencion->DestinoRefRenaes = null;
        $fuaAtencion->DestinoRefNumero = null;

        $fuaAtencionDiagnosticos = $this->calDiagnosticos()->map(function($detalle, $index){
            $x = new FuaAtencionDiagnostico([
                'NumeroDx' => $index+1,
                'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto),
                'TipoIE' => $detalle->TipoIE,
                'TipoDPR' => $detalle->SubClasificacionDx->Codigo,
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionDiagnosticos', $fuaAtencionDiagnosticos);

        $fuaAtencionMedicamentos = $this->calRecetaDetallesFarm()->map(function($detalle){
            $x = new FuaAtencionMedicamento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto),
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionMedicamentos', $fuaAtencionMedicamentos);

        $fuaAtencionProcedimientos = $this->calRecetaDetallesServ()->map(function($detalle){
            $x = new FuaAtencionProcedimiento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEjecutada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'Tipo' => $detalle->Receta->PuntoCarga->Descripcion,
                'CodigoDx' => trim($detalle->Diagnostico->codigoCIEsinPto)
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionProcedimientos', $fuaAtencionProcedimientos);

        return $fuaAtencion;
    }

}
