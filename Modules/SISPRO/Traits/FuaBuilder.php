<?php

namespace Modules\SISPRO\Traits;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Modules\Common\Models\Consultorio;
use Modules\Common\Models\Medico;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use Modules\Rehabilitacion\Models\SesionTerapia;
use Modules\SISPRO\Models\FuaDiagnostico;
use Modules\SISPRO\Models\FuaInsumo;
use Modules\SISPRO\Models\FuaMedicamento;
use Modules\SISPRO\Models\FuaProcedimiento;
use Modules\SISPRO\Models\FuaResponsable;
use Modules\SISPRO\Models\FuaSmi;
use Modules\SISPRO\Models\Generador;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\ModalidadAtencion;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Models\Rc\Rc24;

trait FuaBuilder
{
    public function calIdTipoAtencion()
    {
        $EsReferencia = $this->Atencion->Origen->Codigo == 'R';


        if($EsReferencia) {
            return TipoAtencion::REFERENCIA;
        }else {
            if( $this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
                return TipoAtencion::AMBULATORIA;
            }else if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
                return TipoAtencion::EMERGENCIA;
            }else if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {

                if($this->Atencion->IdCuentaOrigen){
                    if($this->Atencion->AtencionOrigen->IdTipoServicio === TipoServicio::CONSULTA_EXTERNA) {
                        return TipoAtencion::AMBULATORIA;
                    }else if($this->Atencion->AtencionOrigen->IdTipoServicio === TipoServicio::EMERGENCIA) {
                        return TipoAtencion::EMERGENCIA;
                    }
                }else return TipoAtencion::SIN_TIPO; //add
                // verificar si la cuenta de origen es de emergencia u hospi
                // return dd('calcular el tipo de atencion para la admin de hopitalizacion');
            }

            return null;
        }


        return  $EsReferencia? 2: ($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? 1: ($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA? 3: null));
    }

    public function build($IdAtencion=null)
    {
        if($IdAtencion) {
            $this->IdAtencion = $IdAtencion;
        }

        $generator = Generador::first();

        $ipress = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));

        $this->IdEstado = EstadoFua::ABIERTO;
        $this->FuaDisa = $generator->Disa;
        $this->Lote = $generator->Lote;
        $this->FuaNumero = 'AUTO';

        $this->IpressRenaes = $ipress->Codigo;
        // Colegio
        $this->CodigoIE = null;
        $this->IdNivelIE = null;
        $this->IdGradoIE = null;
        $this->SeccionIE = null;
        // Personal que atiende
        $this->PersonalAtiende = 1; // DE LA IPRESS;
        $this->CodigoOfertaFlexible = null;
        $this->IdLugarAtencion = 1; // INTRAMURAL
        $this->IdTipoAtencion = $this->calIdTipoAtencion();

        $this->OrigenRefRenaes = $this->Atencion->DatosAdicionales->EstablecimientoOrigen->Codigo;
        $this->OrigenRefNumero = $this->Atencion->DatosAdicionales->NroReferenciaOrigen;

        // Datos del asegurado/Usuario
        $this->IdTipoDocumento = $this->Atencion->Paciente->DocIdentidad->CodigoSIS == DocIdentidad::SIN_DOCUMENTO ? TipoDocumento::SIN_DNI : $this->Atencion->Paciente->DocIdentidad->CodigoSIS; // add
        $this->NumeroDocumento = $this->IdTipoDocumento == TipoDocumento::SIN_DNI ? '' : $this->Atencion->Paciente->NroDocumento; // add
        $this->NumeroHistoria = $this->Atencion->Paciente->NroDocumento;
        $this->ApellidoPaterno = $this->Atencion->Paciente->ApellidoPaterno;
        $this->ApellidoMaterno = $this->Atencion->Paciente->ApellidoMaterno;
        $this->PrimerNombre = $this->Atencion->Paciente->PrimerNombre;
        $this->OtrosNombres = $this->Atencion->Paciente->OtrosNombres;

        $this->IdSexo = $this->Atencion->Paciente->Sexo->IdSexoSis;
        $this->IdEtnia = $this->Atencion->Paciente->IdEtnia;
        $this->IdEdad = $this->Atencion->IdTipoEdad;
        $this->Edad = $this->Atencion->Edad;
        $this->IdCondicionMaterna = $this->Atencion->IdCondicionMaternaSis;

        if($this->IdCondicionMaterna == CondicionMaterna::GESTANTE) { //Gestante
            $this->FechaParto = $this->Atencion->FechaProbableParto? $this->Atencion->FechaProbableParto->format('Y-m-d'): null;
        }else if($this->IdCondicionMaterna == CondicionMaterna::PUERPERA) { //Puerpera
            $this->FechaParto = $this->Atencion->FechaParto? $this->Atencion->FechaParto->format('Y-m-d'): null;
        }else { //Ninguna
            $this->FechaParto = null;
        }

        $this->FechaNacimiento = $this->Atencion->Paciente->FechaNacimiento->format('Y-m-d');
        $this->FechaFallecimiento = null;


        // afiliacion sis
        $sisFiliacion = $this->Atencion->DatosAdicionales->sisFiliacion;

        $idGrupoPob = $sisFiliacion->Payload['IdGrupoPoblacional'] ?? null;
        $idGrupoPob = is_array($idGrupoPob)? null: $idGrupoPob; // a veces biene un array vacio

        $this->IdSiasis = $sisFiliacion->idSiasis;
        $this->AfiliacionDisa = $sisFiliacion->AfiliacionDisa;
        $this->AfiliacionTipoFormato = $sisFiliacion->AfiliacionTipoFormato;
        $this->AfiliacionNroFormato = $sisFiliacion->AfiliacionNroFormato;
        $this->AfiliacionCodigo = $sisFiliacion->Codigo;
        $this->AfiliacionNroIntegrante = $sisFiliacion->AfiliacionNroIntegrante;
        $this->AfiliacionIdPlan = $sisFiliacion->IdPlan;
        $this->AfiliacionGrupoPob = $idGrupoPob;

        $this->IdDistritoDomicilio = $this->Atencion->DatosAdicionales->sisFiliacion->IdDistritoDomicilio;

        // Datos de la atencion
        $this->FechaAtencion = $this->Atencion->FechaHoraIngreso->format('Y-m-d\TH:i');
        $this->CodigoUps = $this->calCodigoUps();            
        $this->CodigoAutorizacion = null;
        $this->NroFuaVincular = null;
        // Concepto Prestacional
        $this->IdModalidadAtencion = ModalidadAtencion::ATENCION_DIRECTA;
        $this->CpAutorizacion = null;
        $this->CpMonto = null;
        $this->CodigoPrestacion = $this->calCodigoPres();

        // Hospitalizacion
        $this->FechaIngresoHos = null;
        $this->FechaAltaHos = null;
        $this->FechaCorteAdmin = null;
        // Salida
        $this->IdDestinoAsegurado = $this->Atencion->calIdDestinoAsegurado();

        if(in_array($this->IdDestinoAsegurado, [3, 4, 5, 6])) {
            $this->DestinoRefRenaes = $this->Atencion->DatosAdicionales->EstablecimientoDestino->Codigo;
            $this->DestinoRefNumero = $this->Atencion->DatosAdicionales->NroReferenciaDestino;
        }else {
            $this->DestinoRefRenaes = null;
            $this->DestinoRefNumero = null;
        }

        $obs = '';

        // Verificar si es terapia y tiene IdOrdenTerapia
        if (($this->Atencion->servicioIngreso->EsTerapia ?? 0) && $this->Atencion->IdOrdenTerapia) {

            // Obtener sesiones relacionadas por IdOrdenTerapia (ordenadas por FechaEjecucion asc)
            $sesiones = SesionTerapia::where('IdOrdenTerapia', $this->Atencion->IdOrdenTerapia)
                ->whereIn('Estado', [SesionTerapia::ESTADO_CANCELADO, SesionTerapia::ESTADO_EJECUTADO])
                ->orderBy('FechaEjecucion', 'asc') // ordenar por fecha ejecución
                ->get();

            $detallesSesiones = [];

            foreach ($sesiones as $sesion) {
                // Si no hay FechaEjecucion, saltar
                if (empty($sesion->FechaEjecucion)) {
                    continue;
                }

                // Formatear fecha de forma segura
                try {
                    $fechaFormateada = Carbon::parse($sesion->FechaEjecucion)->format('d/m/Y H:i');
                } catch (\Exception $e) {
                    // Si no se parsea, usar el valor tal cual (o saltar)
                    $fechaFormateada = (string) $sesion->FechaEjecucion;
                }

                // Mapear estado a texto (compatibilidad con versiones < PHP8)
                $estadoTexto = 'REGISTRADA';
                if ($sesion->Estado == SesionTerapia::ESTADO_EJECUTADO) {
                    $estadoTexto = 'EJECUTADA';
                } elseif ($sesion->Estado == SesionTerapia::ESTADO_CANCELADO) {
                    $estadoTexto = 'CANCELADA';
                }

                $detallesSesiones[] = "{$fechaFormateada} ({$estadoTexto})";
            }

            if (!empty($detallesSesiones)) {
                $obs = 'Sesiones de terapia: ' . implode('; ', $detallesSesiones);
            } else {
                // fallback a la observación normal si no hay sesiones
                $obs = trim($this->Atencion->AtencionCe->CitaObservaciones ?? '');
            }

        } else {
            // No es terapia → observación usual
            $obs = trim($this->Atencion->AtencionCe->CitaObservaciones ?? '');
        }

        // Truncar de forma segura para UTF-8 (250 chars)
        $this->Observacion = $obs ? mb_substr($obs, 0, 250) : null;

        // dd($consultorio->toArray());
        $consultorio = Consultorio::find($this->Atencion->IdServicioIngreso);
        $this->Manual = $consultorio->GeneraFuaEnCita?? false;


        // verificar si tiene una cuenta vinculate
        $this->FuaVinculado = $this->calFuaFinculado();

        $this->setRelation('Atenciones', Atencion::where('IdAtencion', $this->IdAtencion)->get());


        // Diagnosticos
        $fuaDiagnosticos = $this->calDiagnosticos()->map(function($detalle, $index){
            //dd($detalle);
            // $diagnostico = Diagnostico::firstWhere('Codigo', $detalle->Diagnostico->CodigoSis);
            $x = new FuaDiagnostico([
                'NumeroDx' => $index+1,
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
                // 'CodigoDx' => $diagnostico? $diagnostico->Codigo : null,
                'TipoIE' => $detalle->TipoIE,
                'TipoDPR' => $detalle->SubClasificacionDx->Codigo,
            ]);
            return $x;
        });

        // eliminar los diagnosticos repetidos(Ingreso-Egreso) y quedarme con el de ingreso
        $fuaDiagnosticos = $fuaDiagnosticos
                            ->groupBy('CodigoDx')
                            ->flatMap(fn($group) => $group->count()>1 ? $group->where('TipoIE', 'I') : $group)
                            ->values()
                            ->map(fn($item, $i) => tap($item, fn($it) => $it->NumeroDx = $i + 1));
        // dd($fuaDiagnosticos->toArray());
        $this->setRelation('FuaDiagnosticos', $fuaDiagnosticos);

        // Medicamentos
        $fuaMedicamentos = $this->calRecetaMedicamentos()->map(function($detalle){
            // $medicamento = Medicamento::firstWhere('Codigo', $detalle->Item->Codigo);
            $x = new FuaMedicamento([
                // 'Codigo' => $medicamento? $medicamento->Codigo : null,
                'Codigo' => $detalle->Item->Codigo,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        // dd($fuaMedicamentos->toArray());
        $this->setRelation('FuaMedicamentos', $fuaMedicamentos);


        // Insumos
        $fuaInsumos = $this->calRecetaInsumos()->map(function($detalle){
            // $insumo = Insumo::firstWhere('Codigo', $detalle->Item->Codigo);
            $x = new FuaInsumo([
                'Codigo' => $detalle->Item->Codigo,
                // 'Codigo' => $insumo? $insumo->Codigo : null,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEntregada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,
            ]);
            return $x;
        });
        // dd('fuaInsumos', $fuaInsumos->toArray());
        $this->setRelation('FuaInsumos', $fuaInsumos);

        // Procedimientos
        $fuaProcedimientos = $this->calRecetaDetallesServ()->map(function($detalle){
            // $cpt = Cpt::firstWhere('Codigo', trim($detalle->Item->Codigo));
            // $cpms = Cpms::firstWhere('Codigo', $detalle->Item->Codigo);
            // dd($detalle->Item->Codigo, $cpms->toArray(), $cpt->toArray(), $detalle->toArray());
            $responsable = $detalle->Receta->Medico->Empleado;

            $IdTipoPersonal = $responsable->TipoEmpleado->TipoEmpleadoSIS;

            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            $x = new FuaProcedimiento([
                'Codigo' => $detalle->Item->CodigoCpt,
                'CantidadPrescrita' => $detalle->CantidadPedida,
                'CantidadEjecutada' => $detalle->CantidadDespachada?? 0,
                'PrecioUnitario' => $detalle->Precio,
                'Descripcion' => trim($detalle->Item->Nombre),
                'Tipo' => $detalle->Receta->PuntoCarga->Descripcion,
                'CodigoDx' => $detalle->Diagnostico->CodigoSis,

                'CodigoCPMS' => $detalle->Item->Codigo, //Cpms
                'Resultado' => null,
                // 'IdTipoDocProf' => $responsable->idTipoDocumento,
                'IdTipoDocProf' => $responsable->TipoDocumento->CodigoSIS,
                'NroDocProf' => trim($responsable->DNI),

                'IdTipoPersonal' => $IdTipoPersonal,
                'IdEspecialidad' => null
            ]);
            return $x;
        });

        // dd($fuaProcedimientos->toArray());
        /** Antes del foreach: precomputos para evitar N+1 */
        $esTerapia = $this->Atencion->ServicioIngreso->EsTerapia ?? 0;
        $idOrdenTerapia = $this->Atencion->IdOrdenTerapia ?? null;

        $atencionesIdsConMismaOrden = collect([]);
        if ($esTerapia && $idOrdenTerapia) {
            // Obtener las IdAtencion que comparten la misma IdOrdenTerapia
            $atencionesIdsConMismaOrden = Atencion::where('IdOrdenTerapia', $idOrdenTerapia)
                ->pluck('IdAtencion'); // Collection de ids
        }

        /** Si quieres el objeto OrdenTerapia (ej. para obtener Cantidad por terapia) */
        $ordenTerapia = null;
        if ($esTerapia && $idOrdenTerapia) {
            $ordenTerapia = OrdenTerapia::where('IdOrdenTerapia', $idOrdenTerapia)->first();
        }

        /** Precalcular sumas ejecutadas por IdProducto (para evitar consultas dentro del foreach) */
        $cantEjecutadaPorProducto = collect();
        if ($esTerapia && $atencionesIdsConMismaOrden->isNotEmpty()) {
            $sums = AtencionProcedimiento::selectRaw('IdProducto, SUM(CantidadEjecutada) as totalEjecutada')
                ->whereIn('IdAtencion', $atencionesIdsConMismaOrden)
                ->groupBy('IdProducto')
                ->get();
            $cantEjecutadaPorProducto = $sums->pluck('totalEjecutada', 'IdProducto'); // [IdProducto => suma]
        }

        /** Si quieres una cantidad prescrita global sacada de la orden (si aplica).
         *  Aquí asumo que si hay una orden se puede obtener la Cantidad desde el campo Cantidad de la orden.
         *  Si tienes varias órdenes o lógica distinta, hay que adaptar.
         */
        $cantidadPrescritaDesdeOrden = null;
        if ($esTerapia && $ordenTerapia) {
            $cantidadPrescritaDesdeOrden = $ordenTerapia->Cantidad; // suposición: un valor aplicable a todos
        }
        // Procedimientos ejecutados en la consulta
        foreach($this->Atencion->Procedimientos as $procedimiento)
        {
            // precio (igual que antes)
            $precio = $procedimiento->Producto->Precios()->where('IdTipoFinanciamiento', TipoFinanciamiento::SIS)->first();

            $responsable = $this->IdResponsableFinal? $this->ResponsableFinal: $this->Atencion->MedicoIngreso->Empleado;

            $IdTipoPersonal = $responsable->TipoEmpleado->TipoEmpleadoSIS;
            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            // Si es terapia, priorizamos cantidad prescrita desde la orden; si no, usamos lo que tiene el procedimiento
            if ($esTerapia) {
                // 1) Cantidad prescrita: preferir valor desde la orden; si no hay, usar la del procedimiento
                $cantidadPrescrita = $cantidadPrescritaDesdeOrden ?? $procedimiento->CantidadSolicitada;

                // 2) Cantidad ejecutada: sumar por producto entre atenciones que comparten la misma orden
                $cantidadEjecutada = $cantEjecutadaPorProducto->get($procedimiento->IdProducto, 0);
            } else {
                // comportamiento por defecto si no es terapia
                $cantidadPrescrita = $procedimiento->CantidadSolicitada;
                $cantidadEjecutada = $procedimiento->CantidadEjecutada;
            }

            $x = new FuaProcedimiento([
                'Codigo' => $procedimiento->Producto->CodigoCpt,
                'CantidadPrescrita' => $cantidadPrescrita,
                'CantidadEjecutada' => $cantidadEjecutada,
                'PrecioUnitario' => $precio? $precio->PrecioUnitario: 0,
                'Descripcion' => trim($procedimiento->Producto->Nombre),

                // 'NumeroDx' => null,
                'CodigoDx' => $procedimiento->Diagnostico->CodigoSis,

                'CodigoCPMS' => $procedimiento->Producto->Codigo, //CPMS
                'Resultado' => $procedimiento->Resultado,
                // 'IdTipoDocProf' => $responsable->idTipoDocumento,
                'IdTipoDocProf' => $responsable->TipoDocumento->CodigoSIS,
                'NroDocProf' => $responsable->NroDocumento,

                'IdTipoPersonal' => $IdTipoPersonal,
                'IdEspecialidad' => null
            ]);

            $fuaProcedimientos->push($x);
        }

        // dd('fuaProcedimientos', $fuaProcedimientos->toArray());
        $this->setRelation('FuaProcedimientos', $fuaProcedimientos);

        // Smis
        $fuaSmis = $this->calSmis()->map(function($detalle){
            $x = new FuaSmi([
                'Codigo' => $detalle['Codigo'],
                'Resultado' => $detalle['Resultado'],
            ]);
            return $x;
        });
        // dd('fuaSmis', $fuaSmis->toArray());
        $this->setRelation('FuaSmis', $fuaSmis);

        // RESPONSABLE
        $fuaResponsable = new FuaResponsable();
        $empleado = $this->calEmpleadoResponsable();

        if($empleado){

            $empleado = $this->IdResponsableFinal? $this->ResponsableFinal: $empleado;

            $IdTipoPersonal = $empleado->TipoEmpleado->TipoEmpleadoSIS;
            $IdTipoPersonal = $IdTipoPersonal? str_pad($IdTipoPersonal, 2, '0', STR_PAD_LEFT): null;

            $IdEspecialidad = $empleado->Medico->Especialidad->IdEspecialidadSis;

            $esEgresado = FuaResponsable::NO_EGRESADO;

            if($IdEspecialidad) {
                $esEgresado = $empleado->Medico->rne? FuaResponsable::NO_EGRESADO: FuaResponsable::EGRESADO;
            }

            $fuaResponsable->IdEmpleado = $empleado->IdEmpleado;
            $fuaResponsable->IdTipoDocumento = $empleado->TipoDocumento->CodigoSIS;
            // $fuaResponsable->NumeroDocumento = trim($empleado->DNI);
            $fuaResponsable->NumeroDocumento = trim($empleado->NroDocumento);
            $fuaResponsable->IdTipoPersonal = $IdTipoPersonal;
            $fuaResponsable->IdEspecialidad = $IdEspecialidad;
            $fuaResponsable->EsEgresado = $esEgresado; // 0=Egresado, 1=No Egresado
            $fuaResponsable->Colegiatura = $empleado->Medico->Colegiatura;
            $fuaResponsable->Rne = $empleado->Medico->rne;
        }
        // dd('fuaResponsable', $fuaResponsable->toArray());
        $this->setRelation('FuaResponsable', $fuaResponsable);

        // dd('fua', $this->toArray());
        return $this;
    }


    public function calFuaFinculado()
    {
        if($this->Atencion->IdAtencionV){
            $fuaV = $this->Atencion->AtencionV->Fua;
            return $fuaV->NroFormato;
        }else {
            return null;
        }
    }

    public function calCodigoUps()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            return $this->Atencion->ServicioIngreso->codigoServicioRenaes;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            return $this->Atencion->ServicioEgreso->codigoServicioRenaes;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return $this->Atencion->ServicioEgreso->codigoServicioRenaes;
        }
    }

    public function calCodigoPres()
    {
        if ($this->Atencion->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            // dd($this->ServicioIngreso->CodigoPrestacional->toArray());
            //return $this->Atencion->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion;
            return $this->Atencion->ServicioIngreso->CodigoPrestacionalFua;
        }

        if ($this->Atencion->IdTipoServicio == TipoServicio::EMERGENCIA) {
            //return $this->Atencion->ServicioEgreso->CodigoPrestacional->FuaCodigoPrestacion;
            return $this->Atencion->ServicioIngreso->CodigoPrestacionalFua;
        }

        if ($this->Atencion->IdTipoServicio == TipoServicio::HOSPITALIZACION) {
            return null;// verificar => $this->Atencion->ServicioIngreso->CodigoPrestacionalFua;
        }
    }

    public function calDiagnosticos()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            // seleccionar diagnosticos usados con recetas
            $this->Atencion->AtencionDiagnosticos->load('Diagnostico');
            return $this->Atencion->AtencionDiagnosticos;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            return collect([]);
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return collect([]);
        }
    }

    public function calRecetaMedicamentos()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->Atencion->RecetasFarm->flatMap(function ($recetasFarm) {
                return $recetasFarm->Detalles->where('Item.TipoProducto', CatalogoBienInsumo::TIPO_MEDICAMENTO);
            });
            return $detalles;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            return collect([]);
            dd('calRecetaMedicamentos emer');
            $detalles = $this->Atencion->EvolucionRecetasFarm->flatMap(function ($evolucionRecetaFarm) {
                return $evolucionRecetaFarm->Detalles;
            });
            return $detalles;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return collect([]);
            dd('calRecetaMedicamentos hosp');
        }
    }

    public function calRecetaInsumos()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->Atencion->RecetasFarm->flatMap(function ($recetasFarm) {
                return $recetasFarm->Detalles->where('Item.TipoProducto', CatalogoBienInsumo::TIPO_INSUMO);
            });
            return $detalles;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            return collect([]);
            dd('calRecetaInsumos emer');
            $detalles = $this->EvolucionRecetasFarm->flatMap(function ($evolucionRecetaFarm) {
                return $evolucionRecetaFarm->Detalles;
            });
            return $detalles;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return collect([]);
            dd('calRecetaInsumos hosp');
        }
    }

    public function calRecetaDetallesServ()
    {
        $detalles = collect([]);
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $detalles = $this->Atencion->RecetasServ->flatMap(function ($recetasServ) {
                return $recetasServ->Detalles;
            });

            // Verificar si alguno de los codigos de prestacion de la atencion estan en el array ['056', '906', '908']
            $atencionCodigosPrestacion = $this->Atencion->ServicioIngreso->CodigosPrestacionales->pluck('FuaCodigoPrestacion')->toArray();
            $aplicaRC24 = count(array_intersect($atencionCodigosPrestacion, ['056', '906', '908'])) > 0;

            if($aplicaRC24) { // Filtrar solo los detalles cuyo  procedimientos que se encuentren en la RC24;
                $codigosPermitidos = Rc24::get()->pluck('CodigoCpms')->toArray();
                $detalles = $detalles->whereIn('Item.Codigo', $codigosPermitidos)->values();
            }
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            return collect([]);
            dd('calRecetaDetallesServ emer');
            $detalles = $this->EvolucionRecetasServ->flatMap(function ($evolucionRecetaServ) {
                return $evolucionRecetaServ->Detalles;
            });
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return collect([]);
            dd('calRecetaDetallesServ hosp');
        }

        return $detalles;
    }

    public function calSmis()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {

            // Peso, Talla, Presion
            $data = [];

            if($this->Atencion->TriajeCe->TriajePeso){
                $data[] = [
                    'Codigo' => '003',
                    'Resultado' => $this->Atencion->TriajeCe->TriajePeso,
                ];
            }

            if($this->Atencion->TriajeCe->TriajeTalla){
                $data[] = [
                    'Codigo' => '004',
                    'Resultado' => $this->Atencion->TriajeCe->TriajeTalla,
                ];
            }

            if($this->Atencion->TriajeCe->TriajePresion){
                $data[] = [
                    'Codigo' => '301',
                    'Resultado' => $this->Atencion->TriajeCe->TriajePresion
                ];
            }

            if(trim($this->Atencion->TriajeCe->TriajePab)!==''){
                $data[] = [
                    'Codigo' => '015',
                    'Resultado' => $this->Atencion->TriajeCe->TriajePab
                ];
            }

            if($this->Atencion->IdCondicionMaternaSis === CondicionMaterna::GESTANTE) {
                // 005	Edad Gestacional (en Semanas)
                $data[] = [
                    'Codigo' => '005',
                    'Resultado' => $this->Atencion->EdadGestacionalSemanas
                ];
                // 010	Altura Uterina
                if($this->Atencion->AlturaUterina){
                    $data[] = [
                        'Codigo' => '010',
                        'Resultado' => $this->Atencion->AlturaUterina
                    ];
                }
            }

            if($this->Atencion->TriajeCe->Imc) {
                $data[] = [
                    'Codigo' => '014',
                    'Resultado' => $this->Atencion->TriajeCe->Imc
                ];
            }

            return collect($data);
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            $sv = $this->Atencion->ultimosSignosVitalesEnf;
            $data = []; //add
            if($sv->Peso){
                $data[] = [
                    'Codigo' => '003',
                    'Resultado' => $sv->Peso,
                ];
            }

            if($sv->Talla){
                $data[] = [
                    'Codigo' => '004',
                    'Resultado' => $sv->Talla,
                ];
            }

            if($sv->Presion){
                $data[] = [
                    'Codigo' => '301',
                    'Resultado' => $sv->Presion
                ];
            }
            return collect($data);
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            return collect([]);
            //dd('calSmis - hosp');
        }
    }

    public function calEmpleadoResponsable()
    {
        if($this->Atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA) {
            $medico = Medico::find($this->Atencion->IdMedicoIngreso);
            return $medico->Empleado;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::EMERGENCIA) {
            //add
            if($this->Manual){
                $medico = Medico::find($this->Atencion->IdMedicoIngreso);
            }else $medico = Medico::find($this->Atencion->UltimaEstancia->IdMedicoRecibe);

            // find add

            //$medico = Medico::find($this->Atencion->UltimaEstancia->IdMedicoRecibe);
            return $medico->Empleado;
        }

        if($this->Atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION) {
            //dd('calIdResponsable - hosp');
            //add
            if($this->Manual){
                $medico = Medico::find($this->Atencion->IdMedicoIngreso);
            }else dd('IMPLEMENTAR'); //$medico = Medico::find($this->Atencion->UltimaEstancia->IdMedicoRecibe);

            // find add
            return $medico->Empleado;
        }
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
}
