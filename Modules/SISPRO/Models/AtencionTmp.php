<?php

namespace Modules\SISPRO\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\SIS\Models\Fua;
use Modules\SISPRO\Models\FuaAtencion;
use Modules\SISPRO\Models\FuaAtencionDiagnostico;
use Modules\SISPRO\Models\FuaAtencionMedicamento;
use Modules\SISPRO\Models\FuaAtencionProcedimiento;
use Modules\SISPRO\Models\Maestra\Sexo;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Mpdf\Tag\Sub;

// usado para realizar los calculos par el fua
class AtencionTmp extends Atencion {

    public function getEsReferenciaAttribute()
    {
        return  $this->Origen->Codigo=='R';
    }

    public function getTipoAtencionAttribute()
    {
        return  $this->EsReferencia? 2: ($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? 1: ($this->IdTipoServicio==TipoServicio::EMERGENCIA? 3: null));
    }

    public function calIdSexo()
    {
        if($this->Paciente->IdTipoSexo==1) {
            return Sexo::MASCULINO;
        }

        if($this->Paciente->IdTipoSexo==2) {
            return Sexo::FEMENINO;
        }
    }

    public function calRecetaMedicamentos()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->RecetasFarm->flatMap(function ($recetasFarm) {
                return $recetasFarm->Detalles->where('Item.TipoProducto', CatalogoBienInsumo::TIPO_MEDICAMENTO);
            });
            return $detalles;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            $detalles = $this->EvolucionRecetasFarm->flatMap(function ($evolucionRecetaFarm) {
                return $evolucionRecetaFarm->Detalles;
            });
            return $detalles;
        }
    }

    public function calRecetaInsumos()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->RecetasFarm->flatMap(function ($recetasFarm) {
                return $recetasFarm->Detalles->where('Item.TipoProducto', CatalogoBienInsumo::TIPO_INSUMO);
            });
            return $detalles;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            dd('anlizar emergencia calRecetaInsumos');
            $detalles = $this->EvolucionRecetasFarm->flatMap(function ($evolucionRecetaFarm) {
                return $evolucionRecetaFarm->Detalles;
            });
            return $detalles;
        }
    }

    public function calRecetaDetallesServ()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->RecetasServ->flatMap(function ($recetasServ) {
                return $recetasServ->Detalles;
            });
            return $detalles;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            $detalles = $this->EvolucionRecetasServ->flatMap(function ($evolucionRecetaServ) {
                return $evolucionRecetaServ->Detalles;
            });
            return $detalles;
        }
    }

    public function calDiagnosticos()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            // seleccionar diagnosticos usados con recetas
            $this->atencionDiagnosticos->load('Diagnostico');
            return $this->atencionDiagnosticos;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            $evolucionDiagnosticos = $this->EvolucionDiagnosticos;
            // Agrupar por el atributo CodigoDX
            $grupos = $evolucionDiagnosticos->unique('IdDiagnostico')->values();
            return $grupos;
        }
    }

    public function calSmis()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            // dd('obtener los signos vitales', $this->TriajeCe->toArray());

            // Peso, Talla, Presion
            $data = [];

            if($this->TriajeCe->TriajePeso){
                $data[] = [
                    'Codigo' => '003',
                    'Resultado' => $this->TriajeCe->TriajePeso,
                ];
            }

            if($this->TriajeCe->TriajeTalla){
                $data[] = [
                    'Codigo' => '004',
                    'Resultado' => $this->TriajeCe->TriajeTalla,
                ];
            }

            if($this->TriajeCe->TriajePresion){
                $parts = explode('/', $this->TriajeCe->TriajePresion);
                $data[] = [
                    'Codigo' => '901',
                    'Resultado' => $parts[0]?? null
                ];
                $data[] = [
                    'Codigo' => '301',
                    'Resultado' => $parts[1]?? null
                ];
            }

            return collect($data);
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            dd('calSmis - emergencia');
        }
    }

    public function medicoResponsable()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            return $this->medicoIngreso;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            dd('calIdResponsable - emergencia');
        }
    }

    public function calIdDestinoAsegurado()
    {
        if($this->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            return $this->DestinoAtencion->id_destinoAseguradoSIS;
        }

        if($this->IdTipoServicio==TipoServicio::EMERGENCIA) {
            dd('calIdDestinoAsegurado - emergencia');
        }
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
        $fuaAtencion->IdSexo = $this->calIdSexo();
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
        $fuaAtencion->IdSiasis = $this->DatosAdicionales->sisFiliacion->idSiasis;
        // Datos de la atencion
        $fuaAtencion->IdCuentas = request()->IdCuentas;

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
        $fuaAtencion->IdDestinoAsegurado = $this->calIdDestinoAsegurado();
        $fuaAtencion->DestinoRefRenaes = null;
        $fuaAtencion->DestinoRefNumero = null;

        // Diagnosticos
        $fuaAtencionDiagnosticos = $this->calDiagnosticos()->map(function($detalle, $index){
            $x = new FuaAtencionDiagnostico([
                'NumeroDx' => $index+1,
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
                // 'CodigoDx' => substr(trim($detalle->Diagnostico->codigoCIEsinPto), 4),
                'TipoIE' => $detalle->TipoIE,
                'TipoDPR' => $detalle->SubClasificacionDx->Codigo,
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionDiagnosticos', $fuaAtencionDiagnosticos);

        // Medicamentos
        $fuaAtencionMedicamentos = $this->calRecetaMedicamentos()->map(function($detalle){
            $x = new FuaAtencionMedicamento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionMedicamentos', $fuaAtencionMedicamentos);

        // Insumos
        $fuaAtencionInsumos = $this->calRecetaInsumos()->map(function($detalle){
            $x = new FuaAtencionMedicamento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionInsumos', $fuaAtencionInsumos);


        // Procedimientos
        $fuaAtencionProcedimientos = $this->calRecetaDetallesServ()->map(function($detalle){
            $responsable = $detalle->Receta->Medico->Empleado;

            $IdTipoPersonal = $responsable->TipoEmpleado->TipoEmpleadoSIS;

            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            $x = new FuaAtencionProcedimiento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEjecutada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'Tipo' => $detalle->Receta->PuntoCarga->Descripcion,
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,

                'CodigoCPMS' => $detalle->Item->Codigo,
                'Resultado' => null,
                'IdTipoDocProf' => $responsable->idTipoDocumento,
                'NroDocProf' => trim($responsable->DNI),

                'IdTipoPersonal' => $IdTipoPersonal,
                'IdEspecialidad' => null
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionProcedimientos', $fuaAtencionProcedimientos);


        $medicoResponsable = $this->medicoResponsable();
        $fuaResponsable = new FuaResponsable();
        if($medicoResponsable){
            $empleado = $medicoResponsable->Empleado;

            $IdTipoPersonal = $empleado->TipoEmpleado->TipoEmpleadoSIS;
            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            $fuaResponsable->IdEmpleado = $empleado->IdEmpleado;
            $fuaResponsable->IdTipoDocumento = $empleado->TipoDocumento->CodigoSIS;
            $fuaResponsable->NumeroDocumento = trim($empleado->DNI);
            $fuaResponsable->IdTipoPersonal = $IdTipoPersonal;
            $fuaResponsable->IdEspecialidad = null;
            $fuaResponsable->EsEgresado = 0; // 0=Egresado, 1=No Egresado
            $fuaResponsable->Colegiatura = $medicoResponsable->Colegiatura;
            $fuaResponsable->Rne = $medicoResponsable->rne;
        }
        $fuaAtencion->setRelation('FuaResponsable', $fuaResponsable);


       // Procedimientos
        $fuaAtencionSmis = $this->calSmis()->map(function($detalle){
            $x = new FuaAtencionSmi([
                'Codigo' => $detalle['Codigo'],
                'Resultado' => $detalle['Resultado'],
            ]);
            return $x;
        });
        $fuaAtencion->setRelation('FuaAtencionSmis', $fuaAtencionSmis);

        return $fuaAtencion;
    }



}
