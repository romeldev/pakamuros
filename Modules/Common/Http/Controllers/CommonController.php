<?php

namespace Modules\Common\Http\Controllers;

use App\Classes\RENIEC;
use App\Models\Atencion;
use App\Models\Paciente;
// use App\Models\Servicio;
use App\Models\TipoSexo;
use App\Models\Auditoria;
use App\Models\Diagnostico;
use App\Services\Procedure;
use Illuminate\Http\Request;
use App\Services\ProcedureSIS;
use Modules\Common\Models\Rol;
use Modules\Common\Models\Ups;
use App\Models\Admision\Distrito;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Sexo;
use App\Models\Admision\Provincia;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\BarItem;
use Modules\Common\Models\Permiso;
use Modules\Common\Models\Servicio;
use App\Http\Controllers\Controller;
use Modules\Common\Models\Distritos;
use Modules\Common\Models\Subsector;
use App\SIGH\Models\Common\Parametro;
use Modules\Common\Models\BarReporte;
use Modules\Common\Models\Provincias;
use App\Models\Admision\CentroPoblado;
use App\Models\Admision\TipoOcupacion;
use App\SIGH\Models\Common\RecetaFarm;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Models\Maestra\TipoCargo;
use App\SIGH\Models\SIS\TipoDocumento;
use App\SIGH\Models\Common\FarmAlmacen;
use App\SIGH\Models\Maestra\HisColegio;
use Modules\Common\Models\HisProfesion;
use Modules\Farmacia\Models\Inventario;
use App\Http\Resources\PacienteResource;
use App\Models\Admision\TipoEstadoCivil;
use App\SIGH\Models\Maestra\RecetaDosis;
use Modules\Caja\Models\TipoComprobante;
use Modules\Common\Models\Departamentos;
use Modules\Common\Models\Interconsulta;
use App\Http\Resources\CAtencionResource;
use App\Models\Farmacia\FarmTipoConcepto;
use App\SIGH\Models\Maestra\Departamento;
use App\SIGH\Models\Maestra\DocIdentidad;

use App\SIGH\Models\Maestra\TipoEmpleado;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Support\Facades\Validator;
use App\SIGH\Models\Maestra\TipoDestacado;
use App\SIGH\Models\Common\TipoFinanciador;
use App\SIGH\Models\Facturacion\PuntoCarga;
use Modules\Common\Models\ServicioCatalogo;
use Modules\Facturacion\Models\CentroCosto;
use App\Http\Resources\CDiagnosticoResource;
use App\Http\Resources\CTratamientoResource;
use App\Http\Resources\Farm\InsumosResource;
use Modules\BancoSangre\Models\TiposDonante;
use Modules\Programacion\Models\Consultorio;
use App\Http\Resources\CFullAtencionResource;
use App\Http\Resources\CFullPacienteResource;
use Modules\Common\Models\CondicionTrabajo;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\AreaTramitaSeguro;
use App\SIGH\Models\Maestra\TipoInterconsulta;
use Modules\Common\Models\TipoEstablecimiento;
use App\SIGH\Models\Maestra\TipoProductoSismed;
use Modules\Common\Models\CatalogoEspecialidad;
use Modules\Common\Models\EmpleadoLugarTrabajo;
use App\SIGH\Models\Maestra\MotivoInterconsulta;
use Modules\Facturacion\Models\CatalogoServicio;
use App\SIGH\Models\Maestra\DepartamentoHospital;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;
use App\Models\Farmacia\FactCatalogoBienesInsumos;
use Modules\Common\Models\UpsDepartamentoHospital;
use Modules\Facturacion\Models\TipoFinanciamiento;
use App\Models\Configuracion\FactCatalogoServicios;
use App\Models\Servicio as AppModelsServicio;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Modules\Facturacion\Models\PartidaPresupuestal;
use Modules\Common\Models\Servicio as ModelsServicio;
use Modules\Facturacion\Models\CatalogoServicioGrupo;
use App\SIGH\Models\Common\Atencion as AtencionCommon;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\FinanciamientoCatalogoServicio;
use App\SIGH\Models\Common\Paciente as CommonPaciente;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\Servicio as CommonServicio;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Farmacia\Almacen;
use Modules\Common\Http\Resources\AtencionShowResource;
use Modules\Common\Models\Parametro as ModelsParametro;
use Modules\Facturacion\Models\CatalogoServicioSeccion;
use Modules\Maestro\Models\TipoSexo as TipoSexoMaestro;
use App\SIGH\Models\Maestra\Distrito as MaestraDistrito;
use Modules\Facturacion\Models\CatalogoServicioSubGrupo;
use Modules\Facturacion\Models\InsumoGrupoFarmacologico;
use Modules\Common\Http\Resources\RecetaFarmGlobResource;
use App\SIGH\Models\Maestra\Provincia as MaestraProvincia;
use Modules\Facturacion\Models\CatalogoServicioSubSeccion;
use Modules\SISPRO\Models\Maestra\Servicio as ServicioSis;
use Modules\Facturacion\Models\InsumoSubGrupoFarmacologico;
use Modules\Refcon\Models\Especialidad as EspecialidadRefcon;
use Modules\SISPRO\Models\Maestra\Especialidad as EspecialidadSis;
use Modules\SISPRO\Models\Maestra\TipoPersonal as TipoPersonalSis;
use App\SIGH\Models\Maestra\CentroPoblado as SIGHMasterCentroPoblado;
use App\SIGH\Models\Maestra\EstadoCama;
use App\SIGH\Models\Maestra\TipoCama;
use Modules\Almacen\Models\Producto;
use Modules\Common\Models\CajaCaja;
use Modules\Common\Models\CamasConOxigeno;
use Modules\Common\Models\CamasConVentilador;
use Modules\Common\Models\Consultorio as VConsultorio;
use Modules\Common\Models\TipoComprobante as ModelsTipoComprobante;

use Modules\Common\Models\DepartamentoHospital as ModelsDepartamentoHospital;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\FactCatalogoPaquete;
use Modules\Common\Models\RegimenLaboral;
use Modules\Common\Models\RptIndicador;
use Modules\Common\Models\ServicioC;
use Modules\Common\Models\TipoRecetaAtencion;
use Modules\Common\Models\TiposDocHIS;
use Modules\Common\Models\TiposDocSIS;
use Modules\Common\Models\UnidadMedidaDosis;
use Modules\Facturacion\Models\FuenteFinanciamiento as ModelsFuenteFinanciamiento;
use Modules\His\Models\HisDiagnostico;
use Modules\Refcon\Models\CondicionPacienteCon;
use Modules\Refcon\Models\Maestro\Profesion as ProfesionRefcon;
use Modules\Refcon\Models\TipoDocumento as ModelsTipoDocumento;

use Modules\Common\Models\UpsHis;
use Modules\Enfermeria\Models\EstadoCama as ModelsEstadoCama;
use Modules\Enfermeria\Models\TipoCama as ModelsTipoCama;
use Modules\Enfermeria\Models\TipoCondicionOcupacion;
use Modules\His\Models\HisCondicion;
use Modules\His\Models\HisFinanciador;
use Modules\His\Models\HisTipoActividad;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Common\Models\Agrupacion as ServicioGrupo;

// use Modules\ConsultaExterna\Http\Resources\AtencionShowResource;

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

    private function getMetaGrupoServiciosTuaForm(Request $request)
    {
        // Obtener y formatear los grupos de servicios, ordenados por Nombre
        $data['GrupoServiciosTua'] = ServicioGrupo::orderBy('Nombre')->displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }

    private function getMetaCatalogoEspecialidadForm(Request $request)
    {
        $data['especialidadesSis'] = EspecialidadSis::orderBy('Descripcion')->displaySelect();
        $data['profesionesRefcon'] = ProfesionRefcon::orderBy('Descripcion')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaTipoEmpleadoForm(Request $request)
    {
        $data['tiposPersonalSis'] = TipoPersonalSis::orderBy('Descripcion')->displaySelect();
        $data['profesionesHis'] = HisProfesion::displaySelect();
        $data['profesionesRefcon'] = ProfesionRefcon::displaySelect();
        return response()->json(['data' => $data]);
    }

    // -------------------------------------------------------
    private function getMetaTipoDocumentoForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción            Falta tabla
        $data['CodHIS'] = TiposDocHIS::displaySelect();
        $data['CodSIS'] = TiposDocSIS::displaySelect();
        $data['CodRef'] = Documento::displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }


    private function getMetaCajaCajaForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción
        $data['TipoComprobante'] = ModelsTipoComprobante::displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }

    private function getMetaTipoRegimenForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción
        $data['TipoRegimen'] = RegimenLaboral::displaySelect();
        $data['CondicionesHis'] = HisCondicion::where('Estado','1')->DisplaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }

    private function getMetaNroDocumentoForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción
        $data['CajaCaja'] = CajaCaja::displaySelect();
        $data['TipoComprobante'] = ModelsTipoComprobante::displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }


    // Para factura catalogo paquete -----------------------------------------------------------------

    public function getPuntoCargaForm(Request $request)
    {
        $data['PuntoCarga'] = PuntoCarga::whereIn('IdPuntoCarga', [2, 3, 5, 11, 20, 21, 22, 23, 2040])->displaySelect();

        return response()->json(['data' => $data]);
    }
    //-------------------------------------------------------------------------------------------------

    private function getMetaFactServiciosHospitalForm(Request $request)
    {
        // Obtener y formatear los tipos de comprobante, ordenados por descripción
        $data['FinanciamientoCatalogo'] = CajaCaja::displaySelect();
        $data['Producto'] = TipoComprobante::displaySelect();
        $data['TipoFinanciamiento'] = Servicio::displaySelect();

        // Devolver los datos en formato JSON
        return response()->json(['data' => $data]);
    }

    private function getMetaConsultorioForm(Request $request)
    {

        $data['servicios'] = Servicio::orderBy('Nombre')->displaySelect();
        $data['edades'] = Edad::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['serviciosSis'] = ServicioSis::orderBy('Descripcion')->get()->map(function ($item) {
            return [
                'IdServicio' => $item->IdServicio,
                'Descripcion' => $item->Descripcion,
            ];
        });
        $data['farmacias'] = Almacen::where('esFarmacia', '1')->displaySelect();

        return response()->json(['data' => $data]);
    }

    private function getMetaCatalogoBienList(Request $request)
    {
        $data['tiposFinanciamiento'] = TipoFinanciamiento::orderBy('Descripcion')->displaySelect();
        $data['servicioList'] = Servicio::orderBy('Nombre')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaSearchEstablecimiento(Request $request)
    {
        $data['departamentos'] = Departamento::orderBy('Nombre')->displaySelect();
        $data['provincias'] = MaestraProvincia::orderBy('Nombre')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaSearchEstablecimientoDistritos(Request $request)
    {
        $data['Distritos'] = MaestraDistrito::where('IdProvincia', $request->IdProvincia)->orderBy('Nombre')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaCatalogoServicioList(Request $request)
    {
        $data['tiposFinanciamiento'] = TipoFinanciamiento::orderBy('Descripcion')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaParametroForm(Request $request)
    {
        $data['grupos'] = ModelsParametro::select('Grupo')->distinct()->get()->map(function ($item) {
            return [
                'value' => $item->Grupo,
                'text' => $item->Grupo,
            ];
        });
        return response()->json(['data' => $data]);
    }

    private function getMetaBienInsumoForm(Request $request)
    {
        $data['paises'] = Pais::orderBy('Nombre')->displaySelect();
        $data['tiposProductoSismed'] = TipoProductoSismed::orderBy('Descripcion')->displaySelect();
        $data['tiposProducto'] = CatalogoBienInsumo::tiposProducto();
        $data['grupos'] = InsumoGrupoFarmacologico::orderBy('Descripcion')->displaySelect();
        $data['subGrupos'] = InsumoSubGrupoFarmacologico::orderBy('Descripcion')->displaySelect();
        $data['tiposSalida'] = TipoSalidaBienInsumo::displaySelect();


        $data['centrosCosto'] = CentroCosto::orderBy('Descripcion')->displaySelect();
        $data['partidas'] = PartidaPresupuestal::orderBy('Descripcion')->displaySelect();
        $data['tiposFinanciamiento'] = TipoFinanciamiento::where('activo', 1)->where('esFuenteFinanciamiento', 1)->orderBy('Descripcion')->displaySelect();
        return response()->json(['data' => $data]);
    }

    private function getMetaCatalogoServicioForm(Request $request)
    {
        $data['grupos'] = CatalogoServicioGrupo::orderBy('Descripcion')->displaySelect();
        $data['subGrupos'] = CatalogoServicioSubGrupo::orderBy('Descripcion')->displaySelect();
        $data['secciones'] = CatalogoServicioSeccion::orderBy('Descripcion')->displaySelect();
        $data['subSecciones'] = CatalogoServicioSubSeccion::orderBy('Descripcion')->displaySelect();
        $data['puntosCarga'] = PuntoCarga::orderBy('Descripcion')->displaySelect();

        $data['centrosCosto'] = CentroCosto::orderBy('Descripcion')->displaySelect();
        $data['partidas'] = PartidaPresupuestal::orderBy('Descripcion')->displaySelect();
        $data['tiposFinanciamiento'] = TipoFinanciamiento::where('activo', 1)->where('esFuenteFinanciamiento', 1)->orderBy('Descripcion')->displaySelect();
        $data['tiposActividad'] = HisTipoActividad::displaySelect();
        return response()->json(['data' => $data]);
    }


    public function getMedicamentosPorPuntoCarga(Request $request)
    {
        $idPuntoCarga = $request->input('idPuntoCarga');

        $servicios = DB::table('FactCatalogoServiciosPtos AS f')
            ->join('FactCatalogoServicios AS s', 'f.IdProducto', '=', 's.IdProducto')
            ->select('f.*', 's.Nombre')
            ->where('f.IdPuntoCarga', $idPuntoCarga)
            ->orderBy('f.IdPuntoCarga', 'asc')
            ->get();

        return response()->json(['servicios' => $servicios]);
    }

    private function getMetaUpsForm($request)
    {
        $meta['departamentosHospitalOptions'] = ModelsDepartamentoHospital::displaySelect();
        $meta['upsOptions'] = Ups::displaySelect();



        return response()->json($meta);
    }

    private function getMetaServicioForm($request)
    {
        $meta['departamentosHospitalOptions'] = ModelsDepartamentoHospital::displaySelect();
        $meta['upsDepartamentoOptions'] = UpsDepartamentoHospital::displaySelect();
        $meta['servicioCatalogoOptions'] = ServicioCatalogo::displaySelect();
        $meta['tipoServicioOptions'] = TipoServicio::displaySelect();
        $meta['servicioMedicoOptions'] = [['value' => 0, 'text' => 'No Medico'], ['value' => 1, 'text' => 'Medico']];
        $meta['catalogoServicioOptions'] = CatalogoServicio::displaySelect();
        $meta['UpsHis'] = UpsHis::displaySelect(); // para cargar IdUpsHis de la nueva tabla

        return response()->json($meta);
    }

    private function getMetaFiltroServicioForm($request)
    {
        $meta['tipoServicioOptions'] = TipoServicio::displaySelect();
        $meta['departamentosHospitalOptions'] = ModelsDepartamentoHospital::displaySelect();
        $meta['servicioCatalogoOptions'] = ServicioCatalogo::displaySelect();
        return response()->json($meta);
    }
    private function getMetaPuntoCargaForm($request)
    {
        $meta['departamentosHospitalOptions'] = ModelsDepartamentoHospital::displaySelect();
        $meta['upsDepartamentoOptions'] = UpsDepartamentoHospital::displaySelect();
        $meta['servicioOptions'] = Consultorio::displaySelectPc();

        return response()->json($meta);
    }
    private function getMetaPuntoCargaList($request)
    {
        $meta['upsOptions'] = Ups::displaySelect();
        $meta['servicioOptions'] = Consultorio::displaySelect();

        return response()->json($meta);
    }
    private function getMetaTipoFinanciamientoForm($request)
    {
        $meta['tipoVenta']      = TipoFinanciamiento::TIPOVENTA;
        $meta['generaPago']     = TipoFinanciamiento::GENERAPAGO;
        $meta['tipoConcepto']   = FarmTipoConcepto::displaySelect();
        $meta['tipoComprobante'] = TipoComprobante::whereIn('IdTipoComprobante', ['2', '4'])->displaySelect();

        return response()->json($meta);
    }
    private function getMetaTipoFinanciamientoList($request)
    {
        $meta['tipoVenta']      = TipoFinanciamiento::TIPOVENTA;
        $meta['generaPago']     = TipoFinanciamiento::GENERAPAGO;

        return response()->json($meta);
    }
    private function getMetaFuenteFinanciamientoForm($request)
    {
        $meta['utilizadoEn']        = ModelsFuenteFinanciamiento::UTILIZADOEN;
        $meta['areaTramitaSeguro']  = AreaTramitaSeguro::displaySelect();
        $meta['tipoFinanciamiento'] = TipoFinanciamiento::where('esFuenteFinanciamiento', 1)->displaySelect();
        $meta['financiadoresHis'] = HisFinanciador::displaySelect();

        return response()->json($meta);
    }
    private function getMetaFuenteFinanciamientoList($request)
    {
        $meta['tipoFinanciador']    = TipoFinanciador::displaySelect();
        $meta['tipoConcepto']       = FarmTipoConcepto::displaySelect();

        return response()->json($meta);
    }


    private function buscarSubAreasTrabajo(Request $request)
    {
        $data['subAreas'] = EmpleadoLugarTrabajo::buscarLugaresTrabajo($request->IdArea);
        return response()->json($data);
    }

    private function getMetaConsultorioForm2(Request $request)
    {
        $meta['tiposServicio'] = TipoServicioMaestro::orderBy('Descripcion')->displaySelect();
        $meta['departamentos'] = DepartamentoHostalMaestro::orderBy('Nombre')->displaySelect();
        $meta['servicios'] = Servicio::orderBy('Nombre')->displaySelect();
        $meta['tiposSexo'] = TipoSexoMaestro::orderBy('Descripcion')->displaySelect();
        $meta['tiposEdad'] = TipoEdad::orderBy('Descripcion')->displaySelect();
        $meta['ups'] = UpsRenaes::orderBy('Descripcion')->displaySelect();

        return response()->json($meta);
    }

    private function getMetaCamasForm(Request $request)
    {
        $data['tiposcama'] = ModelsTipoCama::orderBy('Descripcion')->displaySelect();
        $data['estadoscama'] = ModelsEstadoCama::orderBy('Descripcion')->displaySelect();
        $data['condicionOcupacion'] = TipoCondicionOcupacion::orderBy('Descripcion')->displaySelect();
        $data['serviciosGeneral'] = TipoServicio::whereIn('IdTipoServicio', [2, 3])->orderBy('Descripcion')->displaySelect();
        $servGeneral = $this->form->IdServicioGeneral ?? null; 
        $data['serviciosList'] = ServicioC::whereIn('IdTipoServicio', [2, 3])->whereHas('camasProp')->orderBy('Nombre')->displaySelect2($servGeneral);

        $data['serviciosGeneral2'] = TipoServicio::whereIn('IdTipoServicio', [2, 3])->orderBy('Descripcion')->displaySelect();
        $servActual = $this->form->IdServicioGeneral2 ?? null; 
        $data['serviciosList2'] = ServicioC::whereIn('IdTipoServicio', [2, 3])->whereHas('camasAct')->orderBy('Nombre')->displaySelect3($servActual);

        return response()->json(['data' => $data]);
    }
    private function getMetaServiciosList(Request $request){
        $data['servicios'] = AppModelsServicio::whereIn('IdTipoServicio', [2, 3])->whereHas('camas')->orderBy('Nombre')->displaySelect();
        $data['estados'] = ModelsEstadoCama::orderBy('Descripcion')->displaySelect();
        $data['tiposcamas'] = ModelsTipoCama::orderBy('Descripcion')->displaySelect();

        return response()->json(['data' => $data]);
    }

    private function getMetaEmpleadoForm(Request $request)
    {
        $meta['tiposDocumentos'] = DocIdentidad::whereIn('IdDocIdentidad', [1, 2])->displaySelect();
        // $meta['condicionesTrabajo'] = CondicionTrabajo::orderBy('Descripcion')->displaySelect();
        $meta['RegimenLaboral'] = RegimenLaboral::where('Estado', true)->orderBy('Descripcion')->displaySelect();
        // Filtrar las áreas de acuerdo con el tipo seleccionado, si se pasa el tipo de área
        $tipoRegimenSeleccionado = $this->form->IdRegimenLaboral ?? null;  // Asumimos que el tipo de área viene de la solicitud
        $meta['CondicionLaboral'] = CondicionTrabajo::orderBy('Descripcion')->displaySelect($tipoRegimenSeleccionado);

        $meta['tiposEmpleados'] = TipoEmpleado::displaySelect();
        $meta['hisColegios'] = HisColegio::displaySelect();
        $meta['tiposDestacados'] = TipoDestacado::displaySelect();
        $meta['tiposSexo'] = TipoSexoMaestro::displaySelect();

        $meta['areas'] = EmpleadoLugarTrabajo::areas()->sortBy('Descripcion')->values();
        $meta['paises'] = Pais::orderBy('Nombre')->displaySelect();
        $meta['roles'] = Rol::where('Estado', true)->orderBy('Nombre')->displaySelect();
        $meta['cargos'] = TipoCargo::orderBy('Cargo')->displaySelect();
        $meta['departamentos'] = DepartamentoHospital::query()
            ->with(['Especialidades' => function ($query) {
                $query->where('Estado', 1)
                    ->orderBy('Nombre');
            }])
            ->orderBy('Nombre')
            ->get();

        $meta['catalogoEspecialidades'] = CatalogoEspecialidad::orderBy('Descripcion')->displaySelect();

        return response()->json($meta);
    }

    private function getMetaRolForm(Request $request)
    {
        $meta['modulos'] = BarItem::with('Grupo')->get()->map(function ($item) {
            return [
                'IdListItem' => $item->IdListItem,
                'Descripcion' => $item->Texto,
                'Modulo' => $item->Grupo->Texto,
            ];
        });
        $meta['permisos'] = Permiso::all()->map(function ($item) {
            return [
                'IdPermiso' => $item->IdPermiso,
                'Descripcion' => $item->Descripcion,
                'Modulo' => $item->Modulo,
            ];
        });
        $meta['reportes'] = BarReporte::all()->map(function ($item) {
            return [
                'IdReporte' => $item->idReporte,
                'Descripcion' => $item->Reporte,
                'Modulo' => $item->MODULO,
            ];
        });
        return response()->json($meta);
    }

    private function getMetaInterconsultaForm(Request $request)
    {
        $meta['estadosInterconsulta'] = Interconsulta::estados();
        $meta['tiposInterconsulta'] = TipoInterconsulta::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDDonacion(Request $request)
    {
        $meta['estados_civil'] = TipoEstadoCivil::DisplaySelect();
        $meta['sexos'] = TipoSexo::DisplaySelect();
        $meta['ocupaciones'] = TipoOcupacion::DisplaySelect();
        $meta['tipos_donante'] = TiposDonante::DisplaySelect();
        return response()->json($meta);
    }

    private function getFarmInsumos(Request $request)
    {
        $insumos = FactCatalogoBienesInsumos::query()
            ->when($request->Parametro, function ($q, $value) {
                $value = trim($value);
                return $q->where(function ($q) use ($value) {
                    $q->where('Nombre', 'like', "$value%")
                        ->orWhere('Codigo', 'like', "%$value%");
                });
            })
            ->when($request->Codigo, function ($q, $value) {
                return $q->where('Codigo', trim($value));
            })
            ->when($request->withMov, function ($q, $value) {
                return $q->whereHas('movimientosDetalles');
            });
        return InsumosResource::collection($insumos->paginate($request->per_page));
    }

    private function getPaciente(Request $request)
    {
        $paramBusqueda = $request->parametro;
        $query = Paciente::query();
        isset($request->fullName) && $query->LikeFullName($request->fullName);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->documento) && $query->where('NroDocumento', $request->documento);

        $record = $query->first();
        if (!$record) {
            throw new \Exception("No se encontró el paciente", 1);
        }
        return response()->json(new PacienteResource($record));
    }

    private function getPacientesV2(Request $request)
    {
        $query = Paciente::query();
        isset($request->fullName) && $query->LikeFullName($request->fullName);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->documento) && $query->where('NroDocumento', $request->documento);
        isset($request->id) && $query->where('IdPaciente', $request->id);

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return PacienteResource::collection($meta);
    }

    private function getAtencionesV2(Request $request)
    {
        $hideFutures = $request->hideFutures;
        $query = AtencionCommon::with([
            'cuenta',
            'Estancias',
            'Estancias.Servicio',
            'Estancias.Diagnostico',
            'Estancias.MedicoRecibe.Empleado',
            'Estancias.MedicoEnvia.Empleado',
            'Estancias.Cama',
            'Estancias.Cama.ServicioPropietario',
            'Estancias.Cama.ServicioUbicacionActual',
            'Estancias.Cama.TipoCama',
            'Estancias.Cama.EstadoCama',

            'AtencionDiagnosticos',
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',
            'AtencionDiagnosticos.OrdenDx',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'RecetasServ',
            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',

            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

            'medicoIngreso.empleado',
            'tipoServicio',
            'servicioIngreso',
            'datosAdicionales',
        ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        isset($hideFutures) && $hideFutures && $query->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->IdCuentaAtencion) && $query->where('IdCuentaAtencion', $request->IdCuentaAtencion);
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });
        isset($request->doc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroDocumento', $request->doc);
        });
        isset($request->apellidos) && $query->whereHas('paciente', function ($q) use ($request) {
            $condition = "UPPER(CONCAT(ApellidoPaterno,' ',ApellidoMaterno, ' ', PrimerNombre, ' ', SegundoNombre, ' ', TercerNombre))";
            $q->whereRaw("$condition like '%$request->apellidos%'");
        });

        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return AtencionShowResource::collection($meta);
    }

    private function getPacientes(Request $request)
    {
        $paramBusqueda = $request->parametro;

        $pacienteQuery = Paciente::query();
        switch ($request->tipo) {
            case 'ApeNom':
                $pacienteQuery->LikeFullName($paramBusqueda);
                break;
            case 'NroHistoriaClinica':
                $pacienteQuery->where('NroHistoriaClinica', $paramBusqueda);
                break;
            case 'IdPaciente':
                $pacienteQuery->where('IdPaciente', $paramBusqueda);
                break;
            default:
                $pacienteQuery->whereRaw("upper(" . $request->tipo . ") like upper('%'+'" . $paramBusqueda . "' + '%')");
                break;
        }

        $meta = isset($request->per_page) ? $pacienteQuery->paginate($request->per_page) : $pacienteQuery->get();
        return PacienteResource::collection($meta);
    }
    private function getMetaSeries()
    {
        $meta['series'] = TipoEstadoCivil::DisplaySelect();
        return response()->json($meta);
    }
    private function printLog(Request $request)
    {
        $table = $request->table;
        $action = $request->action;
        $idref = $request->idref;
        $detail = $request->detail;
        Auditoria::Registrar(auth()->user()->IdEmpleado, $table, $action, $idref,  $detail);
        return response()->json("Registrado exitosamente");
    }

    private function searchDNI(Request $request)
    {
        $dni = $request->dni;
        $persona = RENIEC::searchDNI($dni);
        return response()->json($persona);
    }

    private function getProvincias($request)
    {
        $meta = Provincia::where('IdDepartamento', $request->IdDepartamento)->DisplaySelect();
        return response()->json($meta);
    }

    private function getDistritos($request)
    {
        $meta = Distrito::where('IdProvincia', $request->IdProvincia)->DisplaySelect();
        return response()->json($meta);
    }

    private function getCentrosPoblados($request)
    {
        $meta = CentroPoblado::where('IdDistrito', $request->IdDistrito)->DisplaySelect();
        return response()->json($meta);
    }

    private function getAtencionesByPacienteId(Request $request)
    {
        $hideFutures = $request->hideFutures;
        $atenciones = Atencion::where('IdPaciente', $request->IdPaciente)
            ->with(['medico', 'tipoServicio', 'servicio', 'datosAdicionales'])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');
        isset($hideFutures) && $hideFutures && $atenciones->whereDate('FechaIngreso', '<=', date('Y-m-d'));
        return response()->json(CAtencionResource::collection($atenciones->get()));
    }

    private function getAtencionesByNroCuenta(Request $request)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $request->nroCuenta)->first();
        if ($atencion) {
            $paciente = $atencion->paciente;
            $meta['atencion'] = new CAtencionResource($atencion);
            $meta['paciente'] = new PacienteResource($paciente);
            return response()->json($meta);
        }
        return response()->json("No se encontró la atención", 422);
    }

    private function getEmpleado(Request $request)
    {
        if (!(isset($request->nroCuenta) || isset($request->atencion_id))) {
            throw new \Exception("nroCuenta or atencion_id param not found", 1);
        }
        $query = Atencion::with([
            'paciente',
            'medico.empleado',
            'fuenteFinanciamiento_sgh',
            'datosAdicionales.SeguroSis',
            'tipoServicio',
            'facturacionCuentasAtencion'
        ]);
        isset($request->nroCuenta) && $query->where('IdCuentaAtencion', $request->nroCuenta);
        isset($request->atencion_id) && $query->where('IdAtencion', $request->atencion_id);
        $atencion = $query->first();
        if ($atencion) {
            $paciente = $atencion->paciente;
            $meta['atencion'] = new CFullAtencionResource($atencion);
            $meta['paciente'] = new PacienteResource($paciente);
            return response()->json($meta);
        }
        return response()->json("No se encontró la atención", 422);
    }

    private function getAtencionesFullData(Request $request)
    {
        if (!(isset($request->nroCuenta) || isset($request->atencion_id))) {
            throw new \Exception("nroCuenta or atencion_id param not found", 1);
        }
        $query = Atencion::with([
            'paciente',
            'medico.empleado',
            'fuenteFinanciamiento_sgh',
            'datosAdicionales.SeguroSis',
            'tipoServicio',
            'facturacionCuentasAtencion'
        ]);
        isset($request->nroCuenta) && $query->where('IdCuentaAtencion', $request->nroCuenta);
        isset($request->atencion_id) && $query->where('IdAtencion', $request->atencion_id);
        $atencion = $query->first();
        if ($atencion) {
            $paciente = $atencion->paciente;
            $meta['atencion'] = new CFullAtencionResource($atencion);
            $meta['paciente'] = new PacienteResource($paciente);
            return response()->json($meta);
        }
        return response()->json("No se encontró la atención", 422);
    }

    private function getDiagnosticos($request)
    {
        $tipoBusqueda = isset($request->tipBusqueda) ? $request->tipBusqueda : 'CodigoCIE10';
        $valorBusqueda = $request->valorBusqueda ?? "%%";
        $diagnosticos = Diagnostico::OrderBy('Descripcion');
        if ($tipoBusqueda == 'CodigoCIE10') {
            if (!isset($request->valorBusqueda)) throw new \Exception("INGRESE CODIGO CIE", 422);
            $diagnosticos = $diagnosticos->where(DB::raw("LTRIM(RTRIM(CodigoCIE10))"), 'like', $valorBusqueda);
        } else {
            $diagnosticos = $diagnosticos->where($tipoBusqueda, 'like', $valorBusqueda);
        }
        return  CDiagnosticoResource::collection($diagnosticos->paginate($request->per_page));
    }

    private function getTratamientos($request)
    {
        $tipoBusqueda = isset($request->tipBusqueda) ? $request->tipBusqueda : 'Codigo';
        $valorBusqueda = $request->valorBusqueda ?? "%%";
        $diagnosticos = FactCatalogoServicios::OrderBy('Nombre');
        if ($tipoBusqueda == 'Codigo') {
            if (!isset($request->valorBusqueda)) throw new \Exception("INGRESE CODIGO", 422);
            $diagnosticos = $diagnosticos->where(DB::raw("LTRIM(RTRIM(Codigo))"), 'like', $valorBusqueda);
        } else {
            $diagnosticos = $diagnosticos->where($tipoBusqueda, 'like', $valorBusqueda);
        }
        return  CTratamientoResource::collection($diagnosticos->paginate($request->per_page));
    }

    private function getServicioTipos()
    {
        $data['servicio_tipos'] = Procedure::TiposServicioSeleccionarTodos();
        return response()->json($data);
    }

    private function getDepartamentos()
    {
        $data['departamentos'] = Procedure::DepartamentosSeleccionarTodos();
        return response()->json($data);
    }

    private function getProvinciasPorDepartamento($request)
    {
        $data['provincias'] = Procedure::ProvinciasSeleccionarPorDepartamento($request->departamento_id);
        return response()->json($data);
    }

    private function getDistritosPorProvincia($request)
    {
        $data['distritos'] = Procedure::DistritosSeleccionarPorProvincia($request->provincia_id);
        return response()->json($data);
    }
    private function getCentrosPobladosPorDistrito($request)
    {
        // Procedure::CentrosPobladosSeleccionarPorDistrito($request->IdDistrito);
        $data['centros_poblados'] = SIGHMasterCentroPoblado::where('IdDistrito', $request->IdDistrito)
            ->get(['IdCentroPoblado', 'Nombre']);
        return response()->json($data);
    }
    private function getServiciosPorTipoServicio($request)
    {
        $conditions = [];
        if ($request->tipo_estado == sghTipoEstados_sghFiltraAnuladosYactivos) $conditions[] = " idEstado=$request->tipo_estado";
        if ($request->servicio_tipo_id == sghTipoServicio_sghEmergenciaConsultorios) $conditions[] = " EsObservacionEmergencia=1";
        $filter = "";
        if (count($conditions)) $filter .= implode(" and ", $conditions);
        $data['servicios'] = Procedure::ServiciosSeleccionarPorTipoV2debb(2, $filter);
        return response()->json($data);
    }
    private function getTiposFormatoSIS($request)
    {
        $data['tipo_formatos'] = ProcedureSIS::TipoFormatoSIS();
        return response()->json($data);
    }

    private function getServicioPorId($request)
    {
        $data['servicio'] = Procedure::ServiciosSeleccionarPorId($request->IdServicio);
        return response()->json($data);
    }

    public function consultaReniecApiExt(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dni' => 'required|digits:8',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $persona = (array) RENIEC::searchDNI(request()->dni);
        if (count($persona)) {
            $data = ['status' => true, 'source' => 'RENIEC', 'data' => $persona];
        } else {
            $data = ['status' => false, 'source' => 'RENIEC', 'data' => null];
        }
        return response()->json($data);
    }


    public function getMetaConsultaFiliacionSis(Request $request)
    {
        $data['documentos'] = DocIdentidad::whereIn('IdDocIdentidad', [1, 2])->get()->map(function ($item) {
            return [
                'value' => $item->CodigoSIS,
                'text' => $item->Descripcion
            ];
        });

        // $data['formatos'] = ProcedureSIS::TipoFormatoSIS()->map(function($item, $index) {
        //     return [
        //         'value' => $index.'-'.$item->lot_IdTablaSiasis,
        //         'text' => $item->lot_IdTablaSiasis.' = '.$item->tfrm_Descripcion.' ('.$item->tfrm_Descripcion.')'
        //     ];
        // });
        $data['formatos'] = [];
        return response()->json(['data' => $data]);
    }

    public function getMetaDocIdentidad(Request $request)
    {
        $data['documentos'] = DocIdentidad::whereIn('IdDocIdentidad', [1, 2])->get()->map(function ($item) {
            return [
                'value' => $item->IdDocIdentidad,
                'text' => $item->Descripcion
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function getMetaSignosVitalesForm($request)
    {
        $data['valoresNormales'] = TriajeValorNormal::all();
        return response()->json($data);
    }

    public function getMetaFormRecetas($request)
    {
        $data['vias'] = RecetaVia::displaySelect();
        $data['dosis'] = RecetaDosis::displaySelect();
        $data['frecuencias'] = RecetaFrecuencia::all();
        $data['farmacias'] = FarmAlmacen::where('idTipoLocales', 'F')
            ->where('idEstado', 1)
            ->where('descripcion', 'like', 'FARMACIA%')
            ->displaySelect();
        $data['unidadMedidas'] = UnidadMedidaDosis::where('Activo', true)->displaySelect();

        return response()->json($data);
    }

    public function getMetaInterconsultaSolicitudForm($request)
    {
        $data['motivosInterconsulta'] = MotivoInterconsulta::displaySelect();
        $data['tiposInterconsulta'] = TipoInterconsulta::displaySelect();
        return response()->json($data);
    }

    public function getMetaInterconsultaRespuestaForm($request)
    {
        $data['tiposInterconsulta'] = TipoInterconsulta::displaySelect();
        return response()->json($data);
    }

    public function getFua()
    {
        $pdf = snappy([
            "title" => "FICHA EVALUCIÓN ODONTOLÓGICA",
            "page-size" => "A4",
            "margin-top" => "0mm",
            "margin-bottom" => "0mm",
            "margin-right" => "0mm",
            "margin-left" => "0mm",
        ]);
        $pdf->loadView('common::fua');
        // return view('common::fua');
        return $pdf->stream();
    }

    private function getPacienteByDir(Request $request)
    {
        $param = $request->param;
        $query = Paciente::query();
        if (is_numeric($param)) {
            $query->whereHas('atenciones', function ($q) use ($param) {
                $q->where('IdCuentaAtencion', $param);
            });
        } else {
            $parts = explode(' ', $request->param);
            $hc = $parts[1];
            $query->where('NroHistoriaClinica', $hc);
        }
        $paciente = $query->first();
        if (!$paciente) {
            throw new \Exception("No se encontró el paciente", 1);
        }
        return response()->json(new PacienteResource($paciente));
    }

    private function getRecetaFarm(Request $request)
    {
        $query = RecetaFarm::with([
            'Estado',
            'PuntoCarga',
            'Servicio',
            'Detalles.Item.SaldosFarm',
            'Evolucion',
            'Atencion' => function ($query) {
                $query->with([
                    'paciente',
                    'tipoFinanciamiento',
                    'fuenteFinanciamiento',
                ]);
            },
        ])->orderBy('FechaReceta', 'desc');
        isset($request->IdReceta) && $query->where('idReceta', $request->IdReceta);
        isset($request->IdEstado) && $query->where('idEstado', $request->IdEstado);
        isset($request->IdCuenta) && $query->where('idCuentaAtencion', $request->IdCuenta);
        isset($request->IdPuntoCarga) && $query->where('IdPuntoCarga', 5);
        isset($request->IdMedico) && $query->where('idMedicoReceta', $request->IdMedico);
        isset($request->FechaInicio) && $query->whereDate('FechaReceta', '>=', $request->FechaInicio);
        isset($request->FechaFin) && $query->whereDate('FechaReceta', '<=', $request->FechaFin);
        $request->Vigente === 'true' && $query->whereDate('fechaVigencia', '>=', now()->format('Y-m-d'));
        isset($request->IdFTipoF) && $query->whereHas('Atencion', function ($q) use ($request) {
            $q->where('IdFormaPago', $request->IdFTipoF);
        });
        isset($request->hc) && $query->whereHas('Atencion', function ($q) use ($request) {
            $q->whereHas('paciente', function ($q) use ($request) {
                $q->where('NroHistoriaClinica', $request->hc);
            });
        });
        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return RecetaFarmGlobResource::collection($meta);
    }

    private function getRecetaSrv(Request $request)
    {
        $query = \App\SIGH\Models\Common\RecetaServ::with([
            'Estado',
            'PuntoCarga',
            'Servicio',
            'Detalles.Item',
            'Atencion' => function ($query) {
                $query->with([
                    'paciente',
                    'tipoFinanciamiento',
                    'fuenteFinanciamiento',
                ]);
            },
        ])->orderBy('FechaReceta', 'desc');
        isset($request->IdReceta) && $query->where('idReceta', $request->IdReceta);
        isset($request->IdEstado) && $query->where('idEstado', $request->IdEstado);
        isset($request->IdCuenta) && $query->where('idCuentaAtencion', $request->IdCuenta);
        isset($request->IdPuntoCarga) && $query->where('IdPuntoCarga', '!=', 5);
        isset($request->PuntosCarga) && $query->whereIn('IdPuntoCarga', $request->PuntosCarga);
        isset($request->IdMedico) && $query->where('idMedicoReceta', $request->IdMedico);
        isset($request->FechaInicio) && $query->whereDate('FechaReceta', '>=', $request->FechaInicio);
        isset($request->FechaFin) && $query->whereDate('FechaReceta', '<=', $request->FechaFin);
        $request->Vigente === 'true' && $query->whereDate('fechaVigencia', '>=', now()->format('Y-m-d'));
        isset($request->IdFTipoF) && $query->whereHas('Atencion', function ($q) use ($request) {
            $q->where('IdFormaPago', $request->IdFTipoF);
        });
        isset($request->hc) && $query->whereHas('Atencion', function ($q) use ($request) {
            $q->whereHas('paciente', function ($q) use ($request) {
                $q->where('NroHistoriaClinica', $request->hc);
            });
        });
        $meta = isset($request->per_page) ? $query->paginate($request->per_page) : $query->get();
        return \Modules\Common\Http\Resources\RecetaSrvGlobResource::collection($meta);
    }

    private function getAtencionFilesMetaCRUD()
    {
        $meta['Grupos'] = \Modules\Common\Models\GrupoFile::DisplaySelect();
        $meta['PuntosCarga'] = \App\SIGH\Models\Facturacion\PuntoCarga::DisplaySelect();

        return response()->json($meta);
    }
    public function getMetaSelectForm($request)
    {
        $data['tipoSubsectorOptions'] = Subsector::displaySelect();
        $data['tipoEstablecimiento'] = TipoEstablecimiento::displaySelect();
        $data['distritos'] = Distritos::displaySelect();
        $data['provincias'] = Provincias::displaySelect();
        $data['departamentos'] = Departamentos::displaySelect();
        return response()->json($data);
    }

    public function getMetaSelectFormDepartamentos($request)
    {
        // $data['tipoSubsectorOptions'] = Subsector::displaySelect();
        $data['nombreHospital'] = DepartamentoHospital::displaySelect();
        // $data['distritos'] = Distritos::displaySelect();
        // $data['provincias'] = Provincias::displaySelect();
        // $data['departamentos'] = Departamentos::displaySelect();
        return response()->json($data);
    }



    public function getIdProvincia(Request $request)
    {

        $departamentoId = $request->input('departamentoId');

        $provincias = Provincias::where('IdDepartamento', $departamentoId)->get();

        return response()->json($provincias);
    }

    public function getIdDistrito(Request $request)
    {

        $provinciaid = $request->input('provinciaId');

        //select * from Distritos where IdProvincia = 103;
        $distritos = Distritos::where('IdProvincia', $provinciaid)->get();

        return response()->json($distritos);
    }

    public function getCierreInventario($request)
    {
        try {
            $fecha_cierre = $request->input('fecha_cierre');
            $fecha_modificacion = $request->input('fecha_modificacion');
            $id_inventario = $request->input('id_inventario');
            $estado = 2; //cerrado idEstadoInventario

            $inventario = Inventario::findOrFail($id_inventario);
            $inventario->idEstadoInventario = $estado;
            $inventario->FechaCierre = $fecha_cierre;
            $inventario->FechaModificacion = $fecha_modificacion;
            $inventario->save();

            return response()->json(
                [
                    'success' => true,
                    'status'  => 200,
                    'message' => 'Inventario Cerrado',
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status'  => 500,
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage(),
            ], 500);
        }
    }
    public function getRegistrarInventario($request)
    {
        try {
            //  $fecha_cierre = $request->input('fecha_cierre');
            $id_inventario = $request->input('id_inventario');
            $estado = 1; //Registrado idEstadoInventario

            $inventario = Inventario::findOrFail($id_inventario);
            $inventario->idEstadoInventario = $estado;
            //   $inventario->FechaCierre = $fecha_cierre;
            $inventario->save();

            return response()->json(
                [
                    'success' => true,
                    'status'  => 200,
                    'message' => 'Inventario Cerrado',
                ],
                200
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status'  => 500,
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage(),
            ], 500);
        }
    }


    private function getMetaAuditoriaList($request)
    {
        $data['empleados'] = Empleado::displaySelect();

        return response()->json(['data' => $data]);
    }

    public function metaIndicadores($request)
    {
        $data['indicadores'] = RptIndicador::with(['Tipo'])->where('Activo', 1)->get();

        return response()->json($data);
    }

    private function getMetaEnfermeroForm(Request $request)
    {
        $idTipoEmpleado = 19;

        // Consulta para obtener los empleados con IdTipoEmpleado = 19 y la descripción de tipoEmpleado
        $enfermeros = Empleado::where('Empleados.IdTipoEmpleado', $idTipoEmpleado)
            ->join('TiposEmpleado', 'Empleados.IdTipoEmpleado', '=', 'TiposEmpleado.IdTipoEmpleado')
            ->orderBy('Empleados.ApellidoPaterno', 'desc')
            ->select(
                'Empleados.IdEmpleado as value',
                DB::raw("CONCAT(Empleados.ApellidoPaterno, ' ', Empleados.ApellidoMaterno, ' ', Empleados.Nombres) as text")
            )
            ->get();

        return response()->json(['enfermeros' => $enfermeros]);
    }

    public function getMetaCamaForm($request)
    {
        $servicios = CommonServicio::with('TipoServicio')
            ->has('camas')
            ->orderBy('Nombre')
            ->get(['IdServicio','Nombre','IdTipoServicio']);

        $serviceIds = $servicios->pluck('IdServicio')->toArray();

        $tiposServicios = $servicios->pluck('TipoServicio')->unique()->values();

        $data['conOxigeno'] = CamasConOxigeno::displaySelect();
        $data['conVentilador'] = CamasConVentilador::displaySelect();
        $data['estados'] = EstadoCama::orderBy('Descripcion')->get()->map(function ($item) {
            return [
                'IdEstado' => $item->IdEstadoCama,
                'Descripcion' => $item->Descripcion,
                'Color' => $item->Color,
            ];
        });

        $data['tipos'] = TipoCama::orderBy('Descripcion')->get()->map(function ($item) {
            return [
                'IdTipo' => $item->IdTipoCama,
                'Descripcion' => $item->Descripcion,
            ];
        });
        $serviceIds = $servicios->pluck('IdServicio')->toArray();

        // Consulta agrupada: por servicio y por estado
        $counts = DB::connection('sigh')->table('Camas')
            ->select('IdServicioPropietario as IdServicio', 'IdEstadoCama', DB::raw('COUNT(*) as total'))
            ->whereIn('IdServicioPropietario', $serviceIds)
            ->whereIn('IdEstadoCama', [1, 3]) // <-- filtros aquí
            ->groupBy('IdServicioPropietario', 'IdEstadoCama')
            ->get();
        // Convertir a mapa: serviceId => [estadoId => count, total => x]
        $map = [];
        foreach ($counts as $r) {
            $sid = $r->IdServicio;
            $estado = $r->IdEstadoCama;
            $map[$sid]['by_estado'][$estado] = $r->total;
            // $map[$sid]['total'] = ($map[$sid]['total'] ?? 0) + $r->total;
        }
        $data['servicios'] = $servicios->map(function($item) use ($map) {
                $sid = $item->IdServicio;
                $byEstado = $map[$sid]['by_estado'] ?? [];

                $disponibles = (int) ($byEstado[1] ?? 0);
                $ocupadas    = (int) ($byEstado[3] ?? 0);
                $total       = $disponibles + $ocupadas; // total = suma de 1 + 3
            return [
                'IdServicio' => $item->IdServicio,
                'Nombre' => $item->Nombre,
                'IdTipoServicio' => $item->IdTipoServicio,
                'TotalCamas' => $total,
                'Disponibles' => $disponibles,
                'Ocupadas'   => $ocupadas,
            ];
        });

        $data['tiposServicios'] = $tiposServicios->map(function ($item) {
            return [
                'IdTipoServicio' => $item->IdTipoServicio,
                'Descripcion' => $item->Descripcion,
            ];
        });

        return response()->json($data);
    }

    public function getPublicIp()
    {
        $data['ip'] = file_get_contents('https://api64.ipify.org');
        return response()->json(['data' => $data]);
    }

    public function vSelectDiagnostico($request)
    {
        $data = Diagnostico::query()
            ->when($request->search, function ($q, $value) {
                $q->where('Descripcion', 'like', "%{$value}%")
                    ->orWhere('CodigoCIE10', 'like', "%{$value}%");
            })
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Common\Http\Resources\Search\DiagnosticoResource::collection($data);
    }

    public function vSelectServicios($request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'IdTipoFinanciamiento' => 'required|integer',
                'ptsCarga' => 'nullable|string',
            ],
            [],
            [
                'IdTipoFinanciamiento' => 'Tipo de Financiamiento',
                'ptsCarga' => 'Puntos de Carga',
            ]
        );
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $records = \App\SIGH\Models\Facturacion\CatalogoServicio::select("IdProducto", "Codigo", "NoCubreSIS")
            ->withoutAccentsColumn("Nombre")
            ->whereHas('CatalogoServiciosHosp', function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            })
            ->whereHas('Precios', function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                    ->where('Activo', true);
            })
            ->when($request->search, function ($q, $value) {
                $q->where(function ($query) use ($value) {
                    $query->whereWithoutAccents('Nombre', 'like', '%' . strtoupper($value) . '%')
                          ->orWhere('Codigo', 'like', "%{$value}%");
                });
            })
            ->when($request->ptsCarga, function ($q, $value) {
                $pto_carga = explode(',', $value);
                $q->whereHas('puntosCargaPivot', function ($q) use ($pto_carga) {
                    $q->whereIn('idPuntoCarga', $pto_carga);
                });
            })
            ->with(['Precios' => function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                    ->where('Activo', true);
            }])
            ->where('idEstado', '<>', 0)
            ->orderBy('Nombre', 'ASC')
            ->paginate($request->itemsPerPage ?? 10);

        return \Modules\Common\Http\Resources\Search\VSelectDiagnosticoResource::collection($records);
    }

    public function getMetaTipoRecetaAtencion($request)
    {
        $generaRecetaDu = isset($request->IdServicio) ? VConsultorio::find($request->IdServicio)->GeneraRecetaDU : false;
        $data = TipoRecetaAtencion::where('Activo', true)
            ->when(!$generaRecetaDu, function ($query) {
                $query->whereNotIn('Id', [Receta::RECETA_DOSIS_UNITARIA]);
            })
            ->DisplaySelect();
        return response()->json($data);
    }
}
