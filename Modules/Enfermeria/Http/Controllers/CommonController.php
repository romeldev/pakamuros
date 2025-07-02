<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TipoCondicionRecienNacido;
use App\Models\TipoSexo;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\TipoCama;
use App\SIGH\Models\Maestra\EstadoCama;
use Modules\Enfermeria\Models\NicCampo;
use Modules\Enfermeria\Models\NicClase;
use Modules\Enfermeria\Models\NocClase;
use Modules\Enfermeria\Models\NandaClase;
use Modules\Enfermeria\Models\NocDominio;
use Modules\Enfermeria\Models\NandaDominio;
use Modules\Enfermeria\Models\NocResultado;
use Modules\Enfermeria\Models\NicIntervencion;
use App\SIGH\Models\Maestra\CondicionOcupacion;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use App\User;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Http\Resources\CatalogoMedicamentoResource;
use Modules\Enfermeria\Http\Resources\EstanciaResource;
use Modules\Enfermeria\Models\NandaDiagnostico;
use Modules\Enfermeria\Models\BalanceHidricoParametro;
use Modules\Enfermeria\Models\GradoDependencia;
use Modules\Enfermeria\Models\TipoSolucion;
use App\SIGH\Models\Maestra\DocIdentidad;
use Modules\Enfermeria\Models\KardexTipoIntervencion;
use Modules\Enfermeria\Models\CampoSubEscala;
use Modules\Enfermeria\Models\EscalaCrud;
use Modules\Enfermeria\Models\EscalaTipoEdad;
use Modules\Enfermeria\Models\SubEscala;
use Modules\Enfermeria\Models\Turno;
use Modules\Enfermeria\Models\ValorCampo;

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

    public function getMetaPanelCamas($request)
    {
        $data['CondicionesOcupacion'] = CondicionOcupacion::all();
        $data['TiposCama'] = TipoCama::all();
        $data['EstadosCama'] = EstadoCama::all();
        $data['ServiciosConCamas'] = Servicio::whereHas('camas')->get();

        return response()->json($data);
    }


    public function getMetaEvolucionForm($request)
    {
        $data['NandaDominios'] = NandaDominio::all();
        $data['NandaClases'] = NandaClase::all();
        $data['NandaDiagnosticos'] = NandaDiagnostico::all();

        $data['NocDominios'] = NocDominio::all();
        $data['NocClases'] = NocClase::all();
        $data['NocResultados'] = NocResultado::all();

        $data['NicCampos'] = NicCampo::all();
        $data['NicClases'] = NicClase::all();
        $data['NicIntervenciones'] = NicIntervencion::all();

        return response()->json($data);


        $data['NandaDominios'] = NandaDominio::all()->map(function ($item) {
            return [
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NandaClases'] = NandaClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NandaDiagnosticos'] = NandaDiagnostico::all()->map(function ($item) {
            return [
                $item->IdDiagnostico,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        $data['NocDominios'] = NocDominio::all()->map(function ($item) {
            return [
                $item->IdDominio,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NocClases'] = NocClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdDominio,
                $item->Codigo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NocResultados'] = NocResultado::all()->map(function ($item) {
            return [
                $item->IdResultado,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        $data['NicCampos'] = NicCampo::all()->map(function ($item) {
            return [
                $item->IdCampo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NicClases'] = NicClase::all()->map(function ($item) {
            return [
                $item->IdClase,
                $item->IdCampo,
                $item->Codigo,
                $item->Nombre,
                $item->Descripcion
            ];
        });

        $data['NicIntervenciones'] = NicIntervencion::all()->map(function ($item) {
            return [
                $item->IdIntervencion,
                $item->IdClase,
                $item->Codigo,
                $item->Nombre,
            ];
        });

        return response()->json($data);
    }

    public function getMetaBalanceHidrico()
    {/*
        $data['ParametrosIngreso'] = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::INGRESO)
            ->orderBy('Orden')
            ->get();
        $data['ParametrosEgreso'] = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)
                                                                    ->orderBy('Orden')
                                                                    ->get();*/
        $data['Turnos'] = Turno::all();
        return response()->json($data);
    }


    public function getMetaEgreso24Form()
    {
        $parametros = [];
        $bhParametros = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)->get();
        $addParam = function ($codigo, $editable = null) use ($bhParametros, &$parametros) {
            $item = $bhParametros->where('Codigo', $codigo)->first();
            $parametros[] = [
                'Codigo' => $item->Codigo,
                'Descripcion' => $item->Nombre,
                'Editable' => $editable === null ? $item->Editable : $editable,
            ];
        };

        $addParam('DIUR');
        $addParam('DEP');
        $addParam('VOM');
        $addParam('ASP');
        $addParam('DRE01', false);
        $addParam('OE01');
        $addParam('OE02');

        $data['Parametros'] = $parametros;
        return response()->json($data);
    }
    private function getMetaEnfermeroForm($request)
    {
        // $data['tipoSubsectorOptions'] = Subsector::displaySelect();
        $data['enfermeros'] = Empleado::displaySelect();
        // $data['distritos'] = Distritos::displaySelect();
        // $data['provincias'] = Provincias::displaySelect();
        // $data['departamentos'] = Departamentos::displaySelect();
        return response()->json(['data' => $data]);
    }

    private function resposableKardex($request)
    {
        $itemsPerPage = $request->itemsPerPage ?? -1;
        $query = User::query()
            ->when($request->search, function ($query) use ($request) {
                $search = trim($request->search);
                return $query->where(function ($q) use ($search) {
                    return $q->WhereFullName($search)
                        ->orWhere('DNI', 'like', "{$search}%");
                });
            })->OrderBy('ApellidoPaterno')
            ->OrderBy('ApellidoMaterno')
            ->OrderBy('Nombres');

        $data = $query->paginate($itemsPerPage);
        return \Modules\Enfermeria\Http\Resources\ResponsableKardexResource::collection($data);
    }

    private function getDiagnosticosMedBySecuencia($request)
    {
        $validator = Validator::make($request->all(), [
            'Secuencia' => 'required|integer',
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $rows = \App\SIGH\Models\Common\Estancia::where('IdAtencion', $request->IdAtencion)
            ->where('Secuencia', '<=', $request->Secuencia)
            ->with([
                'MedicoRecibe',
                'MedicoEnvia',
                'Servicio',
                'Diagnostico',
                'Cama',
            ])
            ->get();
        return response()->json(EstanciaResource::collection($rows));
    }

    private function crudKardexControl()
    {
        $meta['dependencias'] = GradoDependencia::DisplaySelect();
        return response()->json($meta);
    }

    private function metaKardexSoluciones()
    {
        $meta['vias'] = RecetaVia::DisplaySelect();
        $meta['dosis'] = RecetaDosis::DisplaySelect();
        $meta['frecuencias'] = RecetaFrecuencia::DisplaySelect();
        $meta['tipos'] = TipoSolucion::DisplaySelect();
        return response()->json($meta);
    }

    private function metaKardexMedicamentos()
    {
        $meta['vias'] = RecetaVia::DisplaySelect();
        $meta['dosis'] = RecetaDosis::DisplaySelect();
        $meta['frecuencias'] = RecetaFrecuencia::DisplaySelect();
        $meta['tipos'] = TipoSolucion::DisplaySelect();
        return response()->json($meta);
    }

    private function metaKardexIntervenciones()
    {
        $meta['tipos'] = KardexTipoIntervencion::DisplaySelect();
        $meta['frecuencias'] = RecetaFrecuencia::DisplaySelect();
        $meta['turnos'] = \Modules\Enfermeria\Models\Turno::DisplaySelect();
        $meta['estados'] = \Modules\Enfermeria\Models\EstadoEjecucion::DisplaySelect();
        return response()->json($meta);
    }

    private function getMedicamento($request)
    {
        $validator = Validator::make($request->all(), [
            'IdTipoFinanciamiento' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = CatalogoBienInsumo::query()
            ->when($request->search, function ($query, $search) {
                if (is_numeric($search)) {
                    return $query->where('Codigo', $search);
                } else {
                    return $query->where('Nombre', 'like', "{$search}%");
                }
            })
            ->with(['Precios' => function ($query) use ($request) {
                return $query->where('Activo', true)
                    ->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return CatalogoMedicamentoResource::collection($data);
    }

    private function getMetaKardexPrescripciones($request)
    {
        $validator = Validator::make($request->all(), ['IdAtencion' => 'required|integer']);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $records = \App\SIGH\Models\Common\Evolucion::query()
            ->with(['Atencion', 'Servicio'])
            ->where('IdAtencion', $request->IdAtencion)
            ->whereNotNull('Prescripcion')
            ->orderBy('Fecha', 'desc')
            ->get()->transform(function ($item) {
                return [
                    'IdEvolucion' => $item->IdEvolucion,
                    'Fecha' => $item->Fecha->format('d-m-Y H:i:s'),
                    'Prescripcion' => $item->PrescripcionItems,
                    'IdCuenta' => $item->Atencion->IdCuentaAtencion,
                    'Servicio' => $item->Servicio->Nombre,
                ];
            });
        return response()->json($records);
    }

    private function getMetaKardexRecetasFarm($request)
    {
        $validator = Validator::make($request->all(), ['IdAtencion' => 'required|integer']);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $closure = function ($query) {
            return $query->where('TipoProducto', 0);
        };
        // $records = \App\SIGH\Models\Common\RecetaFarm::query()
        $records = \App\SIGH\Models\Common\Evolucion::query()
            ->whereHas('RecetasFarm', function ($query) use ($closure) {
                $query->whereHas('Detalles', function ($query) use ($closure) {
                    $query->whereHas('Item', $closure);
                });
            })
            ->with([
                'Servicio',
                'Medico',
                'RecetasFarm' => function ($query) use ($closure) {
                    $query->whereHas('Detalles', function ($query) use ($closure) {
                        $query->whereHas('Item', $closure);
                    })->with([
                        'Detalles' => function ($query) use ($closure) {
                            $query->whereHas('Item', $closure)
                                ->with(['Item', 'Via', 'FrecuenciaModel']);
                        }
                    ]);
                }
            ])
            ->where('IdAtencion', $request->IdAtencion)
            ->orderBy('Fecha', 'desc')
            ->get();

        return response()->json(\Modules\Enfermeria\Http\Resources\KardexMetaRecetaFarmResource::collection($records));
    }

    private function getMetaKardexRecetasSrv($request)
    {
        $validator = Validator::make($request->all(), ['IdAtencion' => 'required|integer']);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $records = \App\SIGH\Models\Common\Evolucion::query()
            ->whereHas('RecetasServ', function ($query) {
                $query->whereHas('Detalles');
            })
            ->with([
                'Servicio',
                'Medico',
                'RecetasServ' => function ($query) {
                    $query->whereHas('Detalles')->with([
                        'Detalles' => function ($query) {
                            $query->with(['Item']);
                        }
                    ]);
                }
            ])
            ->where('IdAtencion', $request->IdAtencion)
            ->orderBy('Fecha', 'desc')
            ->get();

        return response()->json(\Modules\Enfermeria\Http\Resources\KardexMetaRecetaSrvResource::collection($records));
    }

    private function metaKardexSolucionAdministracion()
    {
        $meta['turnos'] = \Modules\Enfermeria\Models\Turno::DisplaySelect();
        $meta['estados'] = \Modules\Enfermeria\Models\EstadoEjecucion::DisplaySelect();
        return response()->json($meta);
    }

    private function metaKardexProcedimientoEjecucion()
    {
        $meta['turnos'] = \Modules\Enfermeria\Models\Turno::DisplaySelect();
        $meta['estados'] = \Modules\Enfermeria\Models\EstadoEjecucion::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaKardexInterconsultas($request)
    {
        $validator = Validator::make($request->all(), ['IdAtencion' => 'required|integer']);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $records = \App\SIGH\Models\Common\Evolucion::query()
            ->whereHas('Interconsultas')
            ->with([
                'Servicio',
                'Medico',
                'Interconsultas'
            ])
            ->where('IdAtencion', $request->IdAtencion)
            ->orderBy('Fecha', 'desc')
            ->get();

        return response()->json(\Modules\Enfermeria\Http\Resources\KardexMetaInterconsultaResource::collection($records));
    }

    private function closeKardexSeguimientos($request)
    {
        $validator = Validator::make($request->all(), ['IdKardex' => 'required|integer']);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $records = \Modules\Enfermeria\Models\KardexSeguimiento::closeAllOpen($request->IdKardex);
        $records = \Modules\Enfermeria\Http\Resources\KardexSeguimientoResource::collection($records);
        return response()->json($records);
    }
    public function getMetaEscalas(){
        $data['escalasList'] = EscalaCrud::DisplaySelect();
        return response()->json($data);
    }
    public function getMetaEscalasEdades(){
        $data['tipoEdades'] = EscalaTipoEdad::DisplaySelect();
        return response()->json($data);
    }
    public function getMetaSubEscalas(){
        $data['subescalasList'] = SubEscala::DisplaySelect();
        return response()->json($data);
    }
    public function getMetaCampos(){
        $data['subescalaList'] = SubEscala::DisplaySelect();
        $subescalaSeleccionado = $this->form->Idsubescala ?? null;  // Asumimos que el tipo de área viene de la solicitud
        $data['camposList'] = CampoSubEscala::displaySelect($subescalaSeleccionado);

        return response()->json($data);
    }
    public function getMetaValoresCampo(){
        $data['valoresCampoList'] = ValorCampo::DisplaySelect();
        return response()->json($data);
    }

    public function getMetaSubEscalasForm(Request $request) {
        $escalaId = $request->input('escalaId'); // Obtener el ID de la escala desde la solicitud
        $data['subescalasList'] = SubEscala::where('IdEscala', $escalaId)->get(); // Filtrar por IdEscala
        return response()->json($data);
    }
    public function getMetaCamposForm(Request $request) {
        $subescalaId = $request->input('subescalaId'); // Obtener el ID de la subescala desde la solicitud
        $data['camposList'] = CampoSubEscala::where('IdSubescala', $subescalaId)->get(); // Filtrar por IdSubescala
        return response()->json($data);
    }
    public function getMetaValoresCampoForm(Request $request) {
        $campoId = $request->input('campoId'); // Obtener el ID del campo desde la solicitud
        $data['valoresCampoList'] = ValorCampo::where('IdCampo', $campoId)->get(); // Filtrar por IdCampo
        return response()->json($data);
    }
}
