<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHGalen\AdmisionEmergenciaAgregar;
use App\SIGH\SIGHGalen\AtencionEmergenciaModificar;
use App\SIGH\SIGHModels\Common\Atencion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\AgregarTransferenciaRequest;
use Modules\Emergencia\Http\Requests\RegitrarAdminHosRequest;
use Modules\Emergencia\Http\Resources\AtencionDetalleResource;
use sghOpciones;

class AtencionControllerOId extends Controller
{
    public function index(Request $request)
    {
        $data = Atencion::allEmergencia($request);
        return response()->json($data);
    }

    public function store(RegitrarAdminHosRequest $request)
    {
        // RegitrarAdminHosRequest = validarDatosObligatorios() + validarReglas()
        DB::connection('sqlsrv_sigh')->beginTransaction();
        try {
            $miOpcion = sghOpciones::sghAgregar;
            $IdTipoServicio = $request['registro.IdTipoServicio'];

            $admin = new AdmisionEmergenciaAgregar($miOpcion, $IdTipoServicio);
            $admin->cargarDatos();
            $IdAtencion = $admin->agregarDatos();
            return response()->json('Datos Guardados!');
            DB::connection('sqlsrv_sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sqlsrv_sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RegitrarAdminHosRequest $request, $id)
    {
        DB::connection('sqlsrv_sigh')->beginTransaction();
        try {
            $admin = new AtencionEmergenciaModificar($request, $id);
            $admin->cargar();
            $admin->agregar();
            return response()->json('Datos Guardados!');
            DB::connection('sqlsrv_sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sqlsrv_sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show($IdAtencion)
    {
        $atencion = Atencion::with([
            'paciente.historia',
            'cuentaAtencion',
            'historiaSolicitada',
            'atencionDiagnosticos.diagnostico',
            'factOrdenServicio',
            'estancias' => function($query) {
                return $query->with(['cama', 'medicoOrdena.empleado', 'medicoOrdenaOrigen.empleado']);
            }
        ])->find($IdAtencion);

        // $factOrdenServicio = FactOrdenServicio::with([
        //     'factOrdenServicioPago.facturacionServicioPagos',
        //     'facturacionServicioDespachos',
        //     'facturacionServicioFinanciamiento'
        // ])->find($atencion->factOrdenServicio->IdOrden);

        $data = new AtencionDetalleResource($atencion);
        return response()->json($data);
    }

    public function destroy($id)
    {
        dd('destroy', $id);
    }


    public function validateAddTransf(AgregarTransferenciaRequest $request)
    {
        $ocupaciones = AgregarTransferenciaRequest::orderedOcupaciones($request->ocupaciones);
        return response()->json(['ocupaciones' => $ocupaciones ]);
    }
}
