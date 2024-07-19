<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\Events\Laboratorio\OrdenEvent;
use App\Models\Atencion;
use App\SIGH\Models\Common\RecetaServ;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Orden;
use Illuminate\Support\Facades\Validator;

class OrdenController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $data = $query->paginate($request->per_page);

        return OrdenListResources::collection($data);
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

    public function test(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdCuenta' => 'required|numeric',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $atencion = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->first();
        $idCuenta = $request->IdCuenta;
        $idOrden = $atencion->IdRecetaV;
        $idTomoPrueba = $atencion->cita->IdEmpleadoPrueba;
        $esPrograma = $atencion->cita->EsPrograma;
        // dd($idCuenta, $idOrden, $idTomoPrueba, $esPrograma);
        $test = Orden::storeInCita($idCuenta, $idOrden, $idTomoPrueba, $esPrograma);
        return response()->json([
            'message' => 'Registros actualizados',
            'errors' => 'test'
        ]);
    }

    public function fix()
    {
        $updated = 0;
        $records = Orden::whereNull('IdReceta')
            ->where('TipoReferencia', 'N° Orden')
            ->orderBy('IdOrdenLaboratorio', 'desc')
            ->get();
        foreach ($records as $key => $row) {
            //check if CodigoReferencia is unsigned number
            if (ctype_digit($row->CodigoReferencia)) {
                $receta = RecetaServ::find($row->CodigoReferencia);
                if ($receta) {
                    $row->IdReceta = $row->CodigoReferencia;
                    $row->save();
                    $updated++;
                }
            }
        }
        dd($updated, $records->toArray());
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

        isset($request->Estado) && $query->where('Estado', $request->Estado);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->IdReceta) && $query->where('IdReceta', $request->IdReceta);
        isset($request->Cuenta) && $query->where('id_atencion', $request->Cuenta);
        isset($request->CodigoReferencia) && $query->where('CodigoReferencia', $request->CodigoReferencia);
        isset($request->ApellidosNombres) && $query->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('IdAreaLaboratorio', $request->IdArea);
        });

        return $query;
    }
}
