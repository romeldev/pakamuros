<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use App\Services\ProcedureSIS;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Dieta;
use App\SIGH\Models\Common\MedicoEspecialidad;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Emergencia\CausaExternaMorbilidad;
use App\SIGH\Models\Emergencia\ClaseAccidente;
use App\SIGH\Models\Emergencia\GrupoOcupacionalALAB;
use App\SIGH\Models\Emergencia\LugarEvento;
use App\SIGH\Models\Emergencia\MotivoAtencion;
use App\SIGH\Models\Emergencia\PosicionLesionadoALAB;
use App\SIGH\Models\Emergencia\RelacionAgresorVictima;
use App\SIGH\Models\Emergencia\Seguridad;
use App\SIGH\Models\Emergencia\TipoAgenteAGAN;
use App\SIGH\Models\Emergencia\TipoEvento;
use App\SIGH\Models\Emergencia\TipoTransporte;
use App\SIGH\Models\Emergencia\TipoVehiculo;
use App\SIGH\Models\Emergencia\UbicacionLesionado;
use App\SIGH\Models\Enfermeria\CatalogoDominio;
use App\SIGH\Models\Facturacion\CatalogoPaquete;
use App\SIGH\Models\Farmacia\Almacen;
use App\SIGH\Models\Maestra\CondicionAlta;
use App\SIGH\Models\Maestra\DestinoAtencion;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\EstadoCivil;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use App\SIGH\Models\Maestra\GradoInstruccion;
use App\SIGH\Models\Maestra\Gravedad;
use App\SIGH\Models\Maestra\Idioma;
use App\SIGH\Models\Maestra\NumeracionHistoria;
use App\SIGH\Models\Maestra\Ocupacion;
use App\SIGH\Models\Maestra\OrdenDx;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Procedencia;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Maestra\Sexo;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoAlta;
use App\SIGH\Models\Maestra\TipoReferencia;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Models\Triaje;
use Modules\Emergencia\Models\TriajeValorNormal;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\DietaConsistencia;
use App\SIGH\Models\Maestra\DietaTipo1;
use App\SIGH\Models\Maestra\DietaTipo2;
use App\SIGH\Models\Maestra\DietaTipoRacion;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\InterconsultaMotivo;
use Modules\Emergencia\Http\Resources\SelectEspecialidadMedicosResource;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMetaAdmisionRegistro($request)
    {
        $data['servicio_tipos'] = Procedure::TiposServicioSeleccionarDeEmergencia();
        $data['origen_tipos'] = Procedure::TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia();
        $data['fuentes_financiamiento'] = Procedure::FuentesFinanciamientoSegunFiltro('UtilizadoEn=2 or UtilizadoEn=3');
        $data['gravedad_opciones'] = Procedure::TiposGravedadAtencionSeleccionarTodos();
        $data['referencia_tipos'] = Procedure::TiposReferenciaSeleccionarTodos();
        $data['causas_externas_morbilidad'] = Procedure::EmergenciaCausaExternaMorbilidadSeleccionarTodos();
        $data['referencia_servicios'] = Procedure::SuSalud_upsSeleccionarTodos();


        // para la informacion del paciente
        $data['documento_tipos'] = Procedure::TiposDocIdentidadSeleccionarTodos();
        $data['historia_tipos'] = Procedure::TiposNumeracionHistoriaSeleccionarTodos();
        $data['sexo_tipos'] = Procedure::TiposSexoSeleccionarTodos();
        $data['etnias'] = Procedure::EtniaHISseleccionarTodos();
        $data['idiomas'] = Procedure::TiposIdiomasSeleccionarTodos();
        $data['estados_civiles'] = Procedure::TiposEstadoCivilTodos();
        $data['instruccion_grados'] = Procedure::TiposGradoInstruccionTodos();
        $data['procedencia_tipos'] = Procedure::TiposProcedenciaTodos();
        $data['ocupaciones'] = Procedure::TiposOcupacionTodos();
        $data['edad_tipos'] = Procedure::TiposEdadSeleccionarTodos();
        $data['paises'] = Procedure::PaisesSeleccionarTodos();
        $data['departamentos'] = Procedure::DepartamentosSeleccionarTodos();

        return response()->json($data);
    }

    public function getMetaAtencionForm($request)
    {
        $data['servicioTipos'] = TipoServicio::whereIn('IdTipoServicio', [2, 4])->get();
        $data['origenes'] = OrigenAtencion::where('IdTipoServicio', 2)->displaySelect();
        $data['gravedades'] = Gravedad::displaySelect();
        $data['referenciaTipos'] = TipoReferencia::get();
        $data['causasEM'] = CausaExternaMorbilidad::displaySelect();
        $data['edades'] = Edad::displaySelect();
        $data['servicios'] = Servicio::where('IdTipoServicio', 2)->get(['IdServicio', 'IdEspecialidad', 'Codigo', 'Nombre', 'EsObservacionEmergencia']);

        $data['fuentesFinanciamiento'] = FuenteFinanciamiento::where('esActivo', 1)->whereIn('UtilizadoEn', [2, 3,])->orderBy('Descripcion')
        ->with('tarifas.tipoFinanciamiento')
        ->displaySelect();

        $data['sisServicios'] = ProcedureSIS::SisServiciosSeleccionarPorFiltro();

        return response()->json($data);
    }

    public function getMetaPacienteForm($request)
    {
        $data['documentos'] = DocIdentidad::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['etnias'] = Etnia::displaySelect();
        $data['idiomas'] = Idioma::displaySelect();
        $data['edades'] = Edad::displaySelect();
        $data['civiles'] = EstadoCivil::displaySelect();
        $data['instrucciones'] = GradoInstruccion::displaySelect();
        $data['procedencias'] = Procedencia::displaySelect();
        $data['ocupaciones'] = Ocupacion::displaySelect();
        $data['numeraciones'] = NumeracionHistoria::where('IdTipoNumeracion', 1)->displaySelect(); // solo manual
        $data['paises'] = Pais::displaySelect();
        return response()->json($data);
    }

    public function getTiposFinanciamientosTarifaSeleccionarPorPlan($request)
    {
        // $data['financiamiento_tipos'] = Procedure::TiposFinanciamientosTarifaSeleccionarPorPlan($request->IdFuenteFinanciamiento);

        // $data['financiamiento_tipos'] = Tarifa::with('tipoFinanciamiento')
        //     ->where('idFuenteFinanciamiento', $request->IdFuenteFinanciamiento)
        //     ->get()
        //     ->map(function($item) {
        //         return $item->tipoFinanciamiento;
        //     });

        $data['financiamiento_tipos'] = TipoFinanciamiento::whereHas('tarifas', function($query) use ($request){
                return $query->where('idFuenteFinanciamiento', $request->IdFuenteFinanciamiento);
            })->get();

        return response()->json($data);
    }

    public function getMetaAdmisionIndex($request)
    {
        $data['servicios'] = Procedure::DevuelveServiciosDelHospitalFiltro('(2,4) ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre');
        return response()->json($data);
    }


    public function getMetaDinamicCuasasEM($request)
    {
        $datasets = $request->datasets;
        $data = [];

        // EmergenciaLugarEventoSeleccionarTodos

        if( in_array('lugar_evento_list', $datasets)) {
            $data['lugar_evento_list'] = LugarEvento::displaySelect();
        }
        if( in_array('tipo_evento_list', $datasets)) {
            $data['tipo_evento_list'] = TipoEvento::displaySelect();
        }
        if( in_array('seguridad_list', $datasets)) {
            $data['seguridad_list'] = Seguridad::displaySelect();
        }
        if( in_array('relacion_agresor_victima_list', $datasets)) {
            $data['relacion_agresor_victima_list'] = RelacionAgresorVictima::displaySelect();
        }
        if( in_array('clase_accidente_list', $datasets)) {
            $data['clase_accidente_list'] = ClaseAccidente::displaySelect();
        }
        if( in_array('tipo_vehiculo_list', $datasets)) {
            $data['tipo_vehiculo_list'] = TipoVehiculo::displaySelect();
        }
        if( in_array('tipo_transporte_list', $datasets)) {
            $data['tipo_transporte_list'] = TipoTransporte::displaySelect();
        }
        if( in_array('ubicacion_lesionado_list', $datasets)) {
            $data['ubicacion_lesionado_list'] = UbicacionLesionado::displaySelect();
        }
        if( in_array('posicion_lesionado_alab_list', $datasets)) {
            $data['posicion_lesionado_alab_list'] = PosicionLesionadoALAB::displaySelect();
        }
        if( in_array('grupo_ocupacional_alab_list', $datasets)) {
            $data['grupo_ocupacional_alab_list'] = GrupoOcupacionalALAB::displaySelect();
        }
        if( in_array('tipo_agente_agan_list', $datasets)) {
            $data['tipo_agente_agan_list'] = TipoAgenteAGAN::displaySelect();
        }
        return response()->json($data);
    }

    public function getMedicosPorEspecialidad2($request)
    {
        $data = MedicoEspecialidad::where('IdEspecialidad', $request->IdEspecialidad)
            ->with(['medico.empleado', 'especialidad'])
            ->get();

        $items = $data->map(function($me) {
            return [
                'IdEmpleados' => $me->medico->empleado->IdEmpleado,
                'Paciente' => $me->medico->empleado->ApellidosNombres,
                'EsActivo' => $me->medico->empleado->esActivo,
                'CodigoPlanilla' => $me->medico->empleado->CodigoPlanilla,
                'IdMedico' => $me->IdMedico,
                'Colegiatura' => $me->medico->Colegiatura,
                'Especialidad' => $me->especialidad->Nombre,
            ];
        });

        $items = $items->sortBy('Paciente');

        return response()->json(['items' => $items]);
    }

    public function getMedicosPorEspecialidad($request)
    {
        $query = DB::connection('sqlsrv_sigh')->table('Medicos')
        ->leftJoin('Empleados', 'Medicos.IdEmpleado', 'Empleados.IdEmpleado')
        ->leftJoin('MedicosEspecialidad', 'Medicos.IdMedico', 'MedicosEspecialidad.IdMedico')
        ->leftJoin('Especialidades', 'MedicosEspecialidad.IdEspecialidad', 'Especialidades.IdEspecialidad');

        if($request->IdEspecialidad) $query->where('MedicosEspecialidad.IdEspecialidad', $request->IdEspecialidad);
        $data = $query->select(
            'Empleados.IdEmpleado',
            'Medicos.IdMedico',
            'Empleados.CodigoPlanilla',
            'Empleados.ApellidoPaterno',
            'Empleados.ApellidoMaterno',
            'Empleados.Nombres',
            'Especialidades.Nombre as Especialidad',
		    'Medicos.Colegiatura',
            'Empleados.esActivo'
        )
        ->orderBy('Empleados.ApellidoPaterno')
        ->orderBy('Empleados.ApellidoMaterno')
        ->orderBy('Empleados.Nombres')
        ->get();

        $data = $data->map(function($item) {
            $item->IdMedico = (int) $item->IdMedico;
            return $item;
        });

        // $query = MedicoEspecialidad::with(['medico.empleado', 'especialidad']);
        // if($request->IdEspecialidad) $query->where('IdEspecialidad', $request->IdEspecialidad);
        // $data = $query->get();
        // $data = $data->map(function($item) {
        //     return [
        //         'IdMedico' => $item->medico->IdMedico,
        //         'Colegiatura' => $item->medico->Colegiatura,
        //         'CodigoPlanilla' => $item->medico->empleado->CodigoPlanilla,
        //         'ApellidoPaterno' => $item->medico->empleado->ApellidoPaterno,
        //         'ApellidoMaterno' => $item->medico->empleado->ApellidoMaterno,
        //         'Nombres' => $item->medico->empleado->Nombres,
        //         'esActivo' => $item->medico->empleado->esActivo,
        //         'Especialidad' => $item->especialidad->Nombre,
        //     ];
        // })->sortBy(['ApellidoPaterno', 'ApellidoMaterno', 'Nombres']);

        return response()->json($data);
    }

    public function getTipoServicios()
    {
        $data['tipo_servicios'] = TipoServicio::displaySelect();
        return response()->json($data);
    }

    public function getServiciosPorTipoServicio($request)
    {
        $query = DB::connection('sqlsrv_sigh')->table('Servicios')
        ->leftJoin('Especialidades', 'Servicios.IdEspecialidad', 'Especialidades.IdEspecialidad')
        ->leftJoin('DepartamentosHospital', 'Especialidades.IdDepartamento', 'DepartamentosHospital.IdDepartamento')
        ->where('Servicios.idEstado', 1);

        if($request->IdTipoServicio) $query->where('Servicios.IdTipoServicio', $request->IdTipoServicio);

        $data = $query->select(
            'Servicios.IdServicio',
            'Servicios.Codigo',
            'Servicios.Nombre',
            'Especialidades.IdEspecialidad',
            'Especialidades.Nombre as Especialidad',
            'Servicios.CodigoServicioHIS',
        )
        ->orderBy('Servicios.Nombre')
        ->orderBy('Especialidades.Nombre')
        ->get();
        return response()->json($data);
    }

    public function getCamasPorServicio($request)
    {
        // $data['camas'] = Procedure::CamasSeleccionarPorServicioUbicacionActual($request->IdServicio);
        // $data['camas'] = Procedure::CamasSeleccionarDisponibilidadPorServicioUbicacionActual($request->IdServicio);


        // select
        //     IdCama,
        //     Codigo,
        //     EstadosCama.Descripcion as Estado,
        //     tc.Descripcion,
        //     Pacientes.ApellidoPaterno,
        //     Pacientes.ApellidoMaterno,
        //     Pacientes.PrimerNombre,
        //     Pacientes.SegundoNombre as SegundoNombre
        //     Pacientes.NroHistoriaClinica

        // from Camas
        //     left join EstadosCama on Camas.IdEstadoCama = EstadosCama.IdEstadoCama
        //     left join Pacientes on Camas.IdPaciente = Pacientes.IdPaciente
        //     left join TiposCama tc  on tc.IdTipoCama=camas.IdTiposCama
        // where IdServicioPropietario = @IdServicio

        // $query = DB::connection('sigh')->table('Camas')
        // ->leftJoin('EstadosCama', 'Camas.IdEstadoCama', 'EstadosCama.IdEstadoCama')
        // ->leftJoin('Pacientes', 'Camas.IdPaciente', 'Pacientes.IdPaciente')
        // ->leftJoin('TiposCama as tc', 'tc.IdTipoCama', 'Camas.IdTiposCama');

        // if($request->IdServicio) $query->where('IdServicioPropietario', $request->IdServicio);

        // $data = $query->select(
        //     'IdCama',
        //     'Codigo',
        //     'Camas.IdEstadoCama',
        //     'EstadosCama.Descripcion as Estado',
        //     'tc.Descripcion',
        //     'Pacientes.IdPaciente',
        //     'Pacientes.ApellidoPaterno',
        //     'Pacientes.ApellidoMaterno',
        //     'Pacientes.PrimerNombre',
        //     'Pacientes.SegundoNombre as SegundoNombre',
        //     'Pacientes.NroHistoriaClinica'
        // )
        // ->get();


        $query = Cama::with(['estadoCama', 'tipoCama', 'paciente']);

        if($request->IdServicio) $query->where('IdServicioPropietario', $request->IdServicio);

        $data = $query->get();


        $data = $data->map(function($cama) {
            return [
                'IdCama' => $cama->IdCama,
                'Codigo' => $cama->Codigo,
                'IdEstadoCama' => $cama->IdEstadoCama,
                'Estado' => $cama->estadoCama->Descripcion,
                'Descripcion' => $cama->tipoCama->Descripcion,
                'IdPaciente' => $cama->IdPaciente,
                'ApellidoPaterno' => needle($cama->paciente)->ApellidoPaterno,
                'ApellidoMaterno' => needle($cama->paciente)->ApellidoMaterno,
                'PrimerNombre' => needle($cama->paciente)->PrimerNombre,
                'SegundoNombre' => needle($cama->paciente)->SegundoNombre,
                'NroHistoriaClinica' => needle($cama->paciente)->NroHistoriaClinica,
            ];
        });


        return response()->json($data);
    }

    public function validarInfeccionIntrahos($request)
    {
        // 1. Verificamos que el diagnostico de ingreso no tenga infeccion
        // 2. Verificamos que el dianostico de egreso tenga infeccion
        // 3. si cumple 1 y 2 entonces se produce una infeccion intrahospitalaria
        $diagnosticosIngreso = isset($request->diagnosticosIngreso[0])? $request->diagnosticosIngreso: [];

        $diagnosticosEgreso = isset($request->diagnosticosEgreso[0])? $request->diagnosticosEgreso: [];





        // 'Valida la infeccion intrahospitalaria
    }

    public function getDiagnosticos()
    {
        $query = DB::connection('sigh')->table('Diagnosticos')->where('EsActivo', 1);

        $data = $query->select(
            'IdDiagnostico',
            'CodigoCIEsinPto',
            'Descripcion',
            'CodigoCIE10',
            // 'CodigoCIE9',
            // 'EsActivo',
            'FechaInicioVigencia',
        )
        ->orderBy('Descripcion')
        ->orderBy('CodigoCIE2004')
        ->get();
        return response()->json($data);
    }


    public function getMetaAtencionDiagnosticoForm($request)
    {
        // $data['diagnosticos'] = Diagnostico::where('EsActivo', true)->displaySelect();
        $scQuery = SubClasificacionDx::query();
        $request->IdClasificacionDx && $scQuery->where('IdClasificacionDx', $request->IdClasificacionDx);
        $data['subClasificacionesDX'] = $scQuery->displaySelect();
        $data['ordenesDx'] = OrdenDx::displaySelect();

        return response()->json($data);
    }

    public function getMetaTriajeDiagnosticoForm($request)
    {
        $data['subClasificacionesDX'] = SubClasificacionDx::where('IdClasificacionDx', 2)->displaySelect();
        $data['ordenesDx'] = OrdenDx::displaySelect();
        return response()->json($data);
    }

    public function getMetaRecetaForm($request)
    {
        $data['vias'] = RecetaVia::displaySelect();
        $data['dosis'] = RecetaDosis::displaySelect();
        $data['puntosConPaquetes'] = CatalogoPaquete::groupBy('IdPuntoCarga')->select('IdPuntoCarga')->get()->pluck('IdPuntoCarga');

        $data['farmacias'] = Almacen::where('idTipoLocales', 'F')
            ->where('idEstado', 1)
            ->where('descripcion', 'like', 'FARMACIA%')
            ->displaySelect();


        return response()->json($data);
    }


    //OLD
    public function getMetaTriajeFormOLD($request) {

        $IdTipoServicio = $request->IdTipoServicio;
        $IdServicioIngreso = $request->IdServicioIngreso;

        $data['tiposAtencion'] = Triaje::tiposAtencion();

        $data['edades'] = Edad::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['gravedades'] = Gravedad::displaySelect();
        $data['motivosAtencion'] = MotivoAtencion::displaySelect();
        $data['documentosIdentidad'] = DocIdentidad::whereIn('IdDocIdentidad', [0,1,2,3,4,11])->displaySelect();

        $data['subclasificacionesDx'] = SubClasificacionDx::where('IdClasificacionDx', $request->IdClasificacionDx)->displaySelect();

        if($IdTipoServicio){
            $data['origenes'] = OrigenAtencion::where('IdTipoServicio', $IdTipoServicio)->displaySelect();
            // $data['servicios'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->whereNotIn('IdServicio', [299, 1359])->displaySelect();
            $data['servicios'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->where('EsTriaje', false)->displaySelect();
            // $data['serviciosTriaje'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->whereIn('IdServicio', [299, 1359])->displaySelect();
            $data['serviciosTriaje'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->where('EsTriaje', true)->displaySelect();
        }else{
            $data['origenes'] = [];
            $data['servicios'] = [];
        }

        // if($IdServicioIngreso && $servicio = Servicio::find($IdServicioIngreso)){

        //     $medicosEspecialidad = MedicoEspecialidad::where('IdEspecialidad', $servicio->IdEspecialidad)
        //             ->with(['medico.empleado', 'especialidad'])
        //             ->get();

        //     $items = $medicosEspecialidad->map(function($me) {
        //         return [
        //             'IdEmpleado' => $me->medico->empleado->IdEmpleado,
        //             'Empleado' => $me->medico->empleado->ApellidosNombres,
        //             'EsActivo' => $me->medico->empleado->esActivo,
        //             'CodigoPlanilla' => $me->medico->empleado->CodigoPlanilla,
        //             'IdMedico' => $me->IdMedico,
        //             'Colegiatura' => $me->medico->Colegiatura,
        //             'Especialidad' => $me->especialidad->Nombre,
        //         ];
        //     });
        //     $data['medicos'] = $items;
        // }else{
        //     $data['medicos'] = [];
        // }

        $data['valoresNormales'] = TriajeValorNormal::all();
        $data['causasEM'] = CausaExternaMorbilidad::displaySelect();

        $data['asistentesTriaje'] = Empleado::whereHas('empleadoCargos', function($query){
            return $query->where('idCargo', 27); // empleados que tiene rol de "Asistente.Triaje.Emer"
        })->displaySelect();

        return response()->json($data);
    }

    // OK
    public function getMetaIngresoForm($request) {
        $IdTipoServicio = $request->IdTipoServicio;
        $data['edades'] = Edad::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['documentosIdentidad'] = DocIdentidad::whereIn('IdDocIdentidad', [0,1,2,3,4,11])->displaySelect();

        if($IdTipoServicio){
            $data['origenes'] = OrigenAtencion::where('IdTipoServicio', $IdTipoServicio)->displaySelect();
            $data['serviciosTriaje'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->where('EsTriaje', true)->displaySelect();
        }else{
            $data['origenes'] = [];
            $data['servicios'] = [];
        }
        return response()->json($data);
    }

    // OK
    public function getMetaSignosVitalesForm($request) {
        $data['valoresNormales'] = TriajeValorNormal::all();
        return response()->json($data);
    }
    // OK
    public function getMetaTriajeForm($request)
    {
        $IdTipoServicio = $request->IdTipoServicio;

        $data['tiposAtencion'] = Triaje::tiposAtencion();
        $data['gravedades'] = Gravedad::displaySelect();
        $data['causasEM'] = CausaExternaMorbilidad::displaySelect();
        $data['subclasificacionesDx'] = SubClasificacionDx::where('IdClasificacionDx', $request->IdClasificacionDx)->displaySelect();

        if($IdTipoServicio){
            $data['origenes'] = OrigenAtencion::where('IdTipoServicio', $IdTipoServicio)->displaySelect();
            $data['servicios'] = Servicio::where('IdTipoServicio', $IdTipoServicio)->where('EsTriaje', false)->displaySelect();
        }else{
            $data['origenes'] = [];
            $data['servicios'] = [];
        }

        return response()->json($data);
    }

    public function getMetaVisitaForm($request)
    {
        $data['dominios'] = CatalogoDominio::with(['catalogoVariables.valoresCombo'])->get();
        return response()->json($data);
    }

    public function getMetaAltaForm($request)
    {
        $data['tiposDxEgreso'] = SubClasificacionDx::where([
            'IdTipoServicio' => 3,
            'IdClasificacionDx' => 3
        ])->whereNotIn('IdSubclasificacionDx', [301, 302])->displaySelect();

        $data['tiposDxMortalidad'] = SubClasificacionDx::where([
            'IdTipoServicio' => 3,
            'IdClasificacionDx' => 4
        ])->displaySelect();

        $data['tiposDxMuerteFetal'] = SubClasificacionDx::where([
            'IdTipoServicio' => 3,
            'IdClasificacionDx' => 5
        ])->displaySelect();

        $data['tiposDxComplicaciones'] = SubClasificacionDx::where([
            'IdTipoServicio' => 3,
            'IdClasificacionDx' => 6
        ])->displaySelect();

        $data['ordenesDx'] = OrdenDx::displaySelect();

        $data['tiposReferencia'] = TipoReferencia::displaySelect();
        $data['destinosAtencion'] = DestinoAtencion::where('IdTipoServicio', 2)->displaySelect();
        $data['tiposAlta'] = TipoAlta::displaySelect();
        $data['condicionesAlta'] = CondicionAlta::displaySelect();
        return response()->json($data);
    }

    public function getMetaVisitaMedicaForm($request)
    {
        $data['dietas'] = Dieta::displaySelect();
        return response()->json($data);
    }

    public function getMetaInterconsultaSolicitudForm($request)
    {
        $especialidades = Especialidad::whereHas('medicos')->with('medicos.empleado')->get();

        $data['especialidades'] = SelectEspecialidadMedicosResource::collection($especialidades);
        $data['interconsultaMotivos'] = InterconsultaMotivo::displaySelect();
        $data['subclasificacionesDx'] = SubClasificacionDx::where([
            'IdClasificacionDx' => ClasificacionDx::INTERCONSULTA,
            // 'IdTipoServicio' => TipoServicio::CONSULTORIOS_EMERGENCIA,
        ])->displaySelect();

        return response()->json($data);
    }

    public function getMetaRecetaProcList($request)
    {
        $data['puntosCarga'] = PuntoCarga::recetasProcedimientos()->displaySelect();
        return response()->json($data);
    }

    public function getMetaEvolucionDietaForm($request)
    {
        $data['dietaTipoRaciones'] = DietaTipoRacion::displaySelect();
        $data['dietaConsistencias'] = DietaConsistencia::displaySelect();
        $data['dietaTipos1'] = DietaTipo1::displaySelect();
        $data['dietaTipos2'] = DietaTipo2::displaySelect();
        return response()->json($data);
    }


}
