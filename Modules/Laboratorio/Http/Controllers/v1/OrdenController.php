<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\Classes\MPDFClass;
use App\Events\Laboratorio\OrdenEvent;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Laboratorio\Http\Requests\OrdenStoreRequest;
use Modules\Laboratorio\Models\v1\Examen;

class OrdenController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $data = $query->paginate($request->per_page);

        return OrdenListResources::collection($data);
    }

    public function store(OrdenStoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $orden = (new Orden())->storeData($request);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        return response()->json('Ok');
    }

    public function update(Request $request, Orden $orden)
    {
        try {
            DB::beginTransaction();
            $orden->updateExamenes($request->examenes);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        return response()->json('Ok');
    }

    public function destroy(Orden $orden)
    {
        DB::beginTransaction();
        try {
            $ordenRes = $orden->anular();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return response()->json($ordenRes);
    }

    public function export(Orden $orden, Request $request)
    {
        $user = Auth::user();
        $idexamen = $request->idexamen;
        $customView = $request->custom_view;
        $idArea = $request->idarea;

        $usuarioGenera = $user->FullName;
        $onlyView = $request->onlyview ?? 1;
        $onlyView = (bool)$onlyView;
        $canSeeCondifencial = $user->canCargo("Ver examenes confidenciales (Laboratorio)");
        $idOrden = $orden->IdOrdenLaboratorio;
        $query = Examen::query()
            ->where('IdOrdenLaboratorio', $idOrden)
            ->haventParent()
            ->with([
                'childs.valido',
                'childs.verifico',
                'childs.pruebas',
                'valido',
                'verifico',
                'area',
                'pruebas',
            ]);
        if (!$canSeeCondifencial) {
            $query = $query->HaventConfidenciales();
        }
        if ($idexamen) {
            $query = $query->where('IdExamen', $idexamen);
        }

        if ($customView) {
            $query = $query->where('Examenes.custom_view', $customView);
        }

        if ($idArea) {
            $query = $query->where('Examenes.IdAreaLaboratorio', $idArea);
        }

        $tempQuery = clone $query;
        $items = $tempQuery->haventCustomView()->get()->groupBy('area.Nombre');
        $pdf = new MPDFClass();
        if ($onlyView) {
            $watermark = $user->generateWatermark();
            $pdf->getMpdf()->SetWatermarkImage($watermark, 0.12, 'P', 'P');
        } else {
            $pdf->getMpdf()->SetWatermarkImage(logoHospital('path'), 0.1, 'F', 'P');
        }
        $html = view('laboratorio::reports.pdf.orden.header', compact('orden'))->render();
        $pdf->loadHeaderHtml($html);
        $pdf->getMpdf()->SetFooter('Impreso el:{DATE d-m-Y h:i A}|' . "Generado por: " . $usuarioGenera . '|Página {PAGENO} de {nbpg}');
        $pageBreaker = true;
        $cantSinPlantilla = count($items);
        if ($cantSinPlantilla > 0) {
            $html = view('laboratorio::reports.pdf.orden.exportarResultadoPorAreaMPDF', compact('orden', 'items'))->render();
            $pdf->loadHTML($html);
        }

        $items = $query->haveCustomView()->get()->groupBy('area.Nombre', true);
        $p_area = null;
        $num = 0;
        foreach ($items as $akey => $area) {
            foreach ($area as $plkey => $plantilla) {
                if ($p_area === $akey) {
                    $num++;
                } else {
                    $num = 0;
                }
                if ($p_area === null) {
                    $p_area = $akey;
                } elseif ($p_area != $akey) {
                    $p_area = $akey;
                }
                if ($cantSinPlantilla === 0 || $plantilla->child) {
                    $pageBreaker = false;
                } elseif (!$plantilla->child) {
                    $pageBreaker = true;
                }
                $pdf->addView('laboratorio::reports.pdf.orden.custom_view.' . $plantilla->custom_view, compact('orden', 'plantilla', 'akey', 'area', 'num'), [], $pageBreaker);
            }
        }
        return $pdf->stream("Orden_" . $orden->IdOrdenLaboratorio . ".pdf");
    }

    public function asociarPago(Request $request)
    {
        $request->validate([
            'IdOrden' => 'required|integer',
            'Serie' => 'required',
            'Numero' => 'required'
        ]);
        $serie = $request->Serie;
        $numero = cajaDocNumeroFormat($request->Numero);
        $comprobante = CajaComprobantePago::where('NroSerie', $serie)
            ->where('NroDocumento', $numero)
            ->first();
        if (!$comprobante) {
            throw new \Exception('Comprobante no encontrado');
        }
        $exits = Orden::where('CodigoReferencia', $comprobante->ComprobanteFMT)->where('TipoReferencia', 'N° Boleta')->first();
        if ($exits) {
            throw new \Exception('Comprobante registrado en otra orden de laboratorio');
        }
        $orden = Orden::find($request->IdOrden);
        $orden->CodigoReferencia = $comprobante->ComprobanteFMT;
        $orden->TipoReferencia = 'N° Boleta';
        $orden->Estado = 'Ingresado';
        $orden->save();
        event(new OrdenEvent($orden->IdOrdenLaboratorio, "ActualizoImpresion", auth()->id()));
        return response()->json([
            'message' => 'Pago asociado correctamente'
        ]);
    }

    private function getData($request)
    {
        $query = Orden::with([
            'TipoServicio',
            'Areas',
            'CustomViews',
            'FuenteFinanciamiento'
        ])
            ->orderBy('IdOrdenLaboratorio', 'desc');

        isset($request->IdExamenPlantilla) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('clave_e', $request->IdExamenPlantilla);
        });
        // Manejo del campo combinado de búsqueda
        if ($request->BuscarTexto) {
            switch ($request->BuscarPor) {
                case 'Cuenta': // N° Cuenta (id_atencion)
                    $query->where('id_atencion', $request->BuscarTexto);
                    break;
                case 'hc': // Historia Clínica
                    $query->where('NroHistoriaClinica', $request->BuscarTexto);
                    break;
                case 'ApellidosNombres':
                    $query->where('ApellidosNombres', 'like', '%' . $request->BuscarTexto . '%');
                    break;
                // case 'IdReceta':
                //     $query->where('IdReceta', $request->BuscarTexto);
                //     break;
                // case 'CodigoReferencia':
                //     $query->where('CodigoReferencia', $request->BuscarTexto);
                //     break;
            }
        }
        // isset($request->NroDocumento) && $query->where('NroDocumento', $request->NroDocumento);
        isset($request->IdServicio) && $query->where('IdServicio', $request->IdServicio);
        isset($request->Estado) && $query->where('Estado', $request->Estado);
        // isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->IdReceta) && $query->where('IdReceta', $request->IdReceta);
        // isset($request->Cuenta) && $query->where('id_atencion', $request->Cuenta);
        isset($request->CodigoReferencia) && $query->where('CodigoReferencia', $request->CodigoReferencia);
        // isset($request->ApellidosNombres) && $query->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('IdAreaLaboratorio', $request->IdArea);
        });

        return $query;
    }
}
