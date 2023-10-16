<?php

namespace Modules\SISPRO\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\SIS\Models\Fua as FuaGenerator;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\FuaDiagnostico;
use Modules\SISPRO\Models\FuaMedicamento;
use Modules\SISPRO\Models\FuaProcedimiento;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\Sexo;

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
        $fua = FuaGenerator::first();

        $ipress = Establecimiento::firstWhere('Codigo', parametro('280'));

        $fua = new Fua();

        $fua->IdEstado = EstadoFua::ABIERTO;
        $fua->FuaDisa = $fua->FuaDisa;
        $fua->FuaLote = $fua->FuaLote;
        $fua->FuaNumero = 'AUTO';

        $fua->IpressRenaes = $ipress->Codigo;
        // Colegio
        $fua->CodigoIE = null;
        $fua->IdNivelIE = null;
        $fua->IdGradoIE = null;
        $fua->SeccionIE = null;
        // Personal que atiende
        $fua->PersonalAtiende = 1; // DE LA IPRESS;
        $fua->CodigoOfertaFlexible = null;
        $fua->IdLugarAtencion = 1; // INTRAMURAL
        $fua->IdTipoAtencion = $this->TipoAtencion;
        $fua->OrigenRefRenaes = $this->DatosAdicionales->EstablecimientoOrigen->Codigo;
        $fua->OrigenRefNumero = $this->DatosAdicionales->NroReferenciaOrigen;

        // Datos del asegurado/Usuario
        $fua->IdTipoDocumento = $this->Paciente->IdDocIdentidad;
        $fua->NumeroDocumento = $this->Paciente->NroDocumento;
        $fua->NumeroHistoria = $this->Paciente->NroHistoriaClinica;
        $fua->ApellidoPaterno = $this->Paciente->ApellidoPaterno;
        $fua->ApellidoMaterno = $this->Paciente->ApellidoMaterno;
        $fua->PrimerNombre = $this->Paciente->PrimerNombre;
        $fua->OtrosNombres = $this->Paciente->OtrosNombres;
        $fua->IdSexo = $this->calIdSexo();
        $fua->IdEtnia = $this->Paciente->IdEtnia;
        $fua->IdEdad = $this->IdTipoEdad;
        $fua->Edad = $this->Edad;
        $fua->IdCondicionMaterna = 0;
        $fua->FechaParto = null;
        $fua->FechaNacimiento = $this->Paciente->FechaNacimiento->format('Y-m-d');
        $fua->FechaFallecimiento = null;
        $fua->AfiliacionDisa = $this->DatosAdicionales->sisFiliacion->AfiliacionDisa;
        $fua->AfiliacionTipoFormato = $this->DatosAdicionales->sisFiliacion->AfiliacionTipoFormato;
        $fua->AfiliacionNroFormato = $this->DatosAdicionales->sisFiliacion->AfiliacionNroFormato;
        $fua->IdSiasis = $this->DatosAdicionales->sisFiliacion->idSiasis;
        // Datos de la atencion

        $fua->FechaAtencion = $this->FechaHoraIngreso->format('Y-m-d\TH:i');
        $fua->CodigoUps = $this->ServicioIngreso->codigoServicioRenaes;
        $fua->CodigoAutorizacion = null;
        $fua->NroFuaVincular = null;
        // Concepto Prestacional
        $fua->IdModalidadAtencion = 1; // Atencion Directa
        $fua->CpAutorizacion = null;
        $fua->CpMonto = null;
        $fua->CodigoPrestacion = $this->calCodigoPrestacional();
        // Hospitalizacion
        $fua->FechaIngresoHos = null;
        $fua->FechaAltaHos = null;
        $fua->FechaCorteAdmin = null;
        // Salida
        $fua->IdDestinoAsegurado = $this->calIdDestinoAsegurado();
        $fua->DestinoRefRenaes = null;
        $fua->DestinoRefNumero = null;

        // Diagnosticos
        $fuaDiagnosticos = $this->calDiagnosticos()->map(function($detalle, $index){
            $x = new FuaDiagnostico([
                'NumeroDx' => $index+1,
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
                // 'CodigoDx' => substr(trim($detalle->Diagnostico->codigoCIEsinPto), 4),
                'TipoIE' => $detalle->TipoIE,
                'TipoDPR' => $detalle->SubClasificacionDx->Codigo,
            ]);
            return $x;
        });
        $fua->setRelation('FuaDiagnosticos', $fuaDiagnosticos);

        // Medicamentos
        $fuaMedicamentos = $this->calRecetaMedicamentos()->map(function($detalle){
            $x = new FuaMedicamento([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        $fua->setRelation('FuaMedicamentos', $fuaMedicamentos);

        // Insumos
        $fuaInsumos = $this->calRecetaInsumos()->map(function($detalle){
            $x = new FuaInsumo([
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        $fua->setRelation('FuaInsumos', $fuaInsumos);

        // Procedimientos
        $fuaProcedimientos = $this->calRecetaDetallesServ()->map(function($detalle){
            $responsable = $detalle->Receta->Medico->Empleado;

            $IdTipoPersonal = $responsable->TipoEmpleado->TipoEmpleadoSIS;

            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            $x = new FuaProcedimiento([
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

        // agregar procedimientos ejecutados en la consulta
        dd($this->Procedimientos->toArray());

        $fua->setRelation('FuaProcedimientos', $fuaProcedimientos);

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
        $fua->setRelation('FuaResponsable', $fuaResponsable);

       // Smis
        $fuaSmis = $this->calSmis()->map(function($detalle){
            $x = new FuaSmi([
                'Codigo' => $detalle['Codigo'],
                'Resultado' => $detalle['Resultado'],
            ]);
            return $x;
        });
        $fua->setRelation('FuaAtencionSmis', $fuaSmis);

        return $fua;
    }



}
