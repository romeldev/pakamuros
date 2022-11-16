<?php

namespace Modules\Emergencia\Http\Controllers;

use App\SIGH\SIGHModels\Common\Atencion;
use App\SIGH\SIGHModels\Common\Diagnostico;
use App\SIGH\SIGHModels\Common\Medico;
use App\SIGH\SIGHModels\Common\Receta;
use App\SIGH\SIGHModels\Common\Servicio;
use App\SIGH\SIGHModels\Maestra\RecetaDosis;
use App\SIGH\SIGHModels\Maestra\RecetaEstado;
use App\SIGH\SIGHModels\Maestra\RecetaVia;
use App\SIGH\Negocios\RecetaAdmin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\RecetaRequest;
use Modules\Emergencia\Http\Resources\RecetaResource;

class RecetaController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'IdCuenta' => 'required',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
            'Fecha' => 'bail|required|date',
        ]);

        $atencion = Atencion::with(['solicitudesProcedimientos.producto'])->where('IdCuentaAtencion', $request->IdCuenta)->first();

        $Fecha = Carbon::parse($request->Fecha)->format('Y-m-d H:i:00.000');

        $recetas = Receta::where([
                'idCuentaAtencion' => $request->IdCuenta,
                'idServicioReceta' => $request->IdServicio,
                'idMedicoReceta' => $request->IdMedico,
            ])
            ->whereRaw("FechaReceta = {ts'$Fecha'}")
            ->with([
                'puntoCarga',
                'detalles.diagnostico',
            ])
            ->get();

        $data['recetas'] = RecetaResource::collection($recetas);

        $data['otrosCpt'] = $atencion->solicitudesProcedimientos->map(function($solpro) {
            return [
                "idReceta" => $solpro->IdSolicitudProc, //alias
                "idItem" => $solpro->IdProducto,        //alias
                "idDiagnostico" => null,        //no tiene diagnostico
                "CodigoDiagnostico" => null,    //no tiene diagnostico
                "CantidadPedida" =>$solpro->Cantidad,
                "NombreItem" => $solpro->producto->Nombre,
                "CodigoItem" => $solpro->producto->Codigo,
                "observaciones" => $solpro->Observación,
                "idDosisRecetada" => null,      //solo en farmacia
                "IdViaAdministracion" => null,  //solo en farmacia
            ];
        });

        return response()->json($data);
    }

    public function getHeaderMeta(Request $request)
    {
        $request->validate([
            'IdCuenta' => 'required',
            'IdServicio' => 'required',
            'IdMedico' => 'required',
        ]);

        $atencion = Atencion::where('IdCuentaAtencion', $request->IdCuenta)->first();
        $servicio = Servicio::find($request->IdServicio);
        $medico = Medico::find($request->IdMedico);

        $data['header'] = [
            'Paciente' => $atencion->paciente->ApellidosNombres,
            'IdMedico' => $medico->IdMedico,
            'IdServicio' => $servicio->IdServicio,
            'Medico' => needle($medico)->empleado->ApellidosNombres,
            'Servicio' => $servicio->Nombre,
            'IdTipoFinanciamiento' => $atencion->IdFormaPago,
        ];

        $data['meta'] = [
            'recetaEstados' => RecetaEstado::displaySelect(),
            'recetaVias' => RecetaVia::displaySelect(),
            'recetaDosis' => RecetaDosis::displaySelect(),
            'diagnosticos' => Diagnostico::whereIn('IdDiagnostico', $atencion->diagnosticos->pluck('IdDiagnostico')->toArray())->displaySelect(),
            // 'almacenes' => DB::connection('sigh')->select('exec LitarFarmxTipoSErvicioyServicio ?, ?', [2, 129]),
            'almacenes' => [],
        ];

        return response()->json($data);
    }

    public function store(RecetaRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try {

            $data = (new RecetaAdmin())->saveRecetas(
                $request->IdCuenta,
                $request->IdServicio,
                $request->IdMedico,
            );

            return response()->json([
                'data' => $data
            ]);
            DB::connection('sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaRequest $request, Receta $receta)
    {

        $Fecha = Carbon::parse($request->Fecha)->format('Y-m-d H:i:00.000');

        // $recetas = Receta::where([
        //     'idCuentaAtencion' => $request->IdCuenta,
        //     'idServicioReceta' => $request->IdServicio,
        //     'idMedicoReceta' => $request->IdMedico,
        // ])
        // ->whereRaw("FechaReceta = {ts'$Fecha'}")
        // ->with([
        //     'puntoCarga',
        //     'detalles.diagnostico',
        // ])
        // ->get();

        DB::connection('sigh')->beginTransaction();
        try {

            return response()->json('Datos Guardados!');
            DB::connection('sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Receta $receta)
    {
        return new RecetaResource($receta);
    }

    public function destroy($id)
    {

    }
}
