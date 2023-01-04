<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Jasper;
use App\Services\TicketGenerator;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaEstado;
use App\SIGH\Models\Maestra\RecetaVia;
use App\SIGH\Negocios\RecetaAdmin;
use App\SIGH\Negocios\SolicitudProcAdmin;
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
            'IdAtencion' => 'required',
        ]);

        $atencion = Atencion::with(['solicitudesProcedimientos.producto'])->find($request->IdAtencion);

        $data = Receta::with([
            'detallesV.diagnostico',
            'detallesV.via',
            'detallesV.dosis',
            'servicio',
            'medico',
            'estado',
        ])->where('idCuentaAtencion', $atencion->IdCuenta)
        ->orderBy('idReceta', 'desc')
        ->when($request->IdVisitaMedica, function($query) use($request){
            return $query->where('IdVisitaMedica', $request->IdVisitaMedica);
        }, function($query) {
            // return $query->whereNull('IdVisitaMedica');
        })
        ->get();

        return RecetaResource::collection($data);

        // $data['otrosCpt'] = $atencion->solicitudesProcedimientos->map(function($solpro) {
        //     return [
        //         "idReceta" => $solpro->IdSolicitudProc, //alias
        //         "idItem" => $solpro->IdProducto,        //alias
        //         "idDiagnostico" => null,        //no tiene diagnostico
        //         "CodigoDiagnostico" => null,    //no tiene diagnostico
        //         "CantidadPedida" =>$solpro->Cantidad,
        //         "NombreItem" => $solpro->producto->Nombre,
        //         "CodigoItem" => $solpro->producto->Codigo,
        //         "observaciones" => $solpro->Observación,
        //         "idDosisRecetada" => null,      //solo en farmacia
        //         "IdViaAdministracion" => null,  //solo en farmacia
        //     ];
        // });
        // return response()->json($data);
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

            if($request->IdPuntoCarga!=0) {
                $receta = (new RecetaAdmin())->saveData(
                    $request->IdPuntoCarga,
                    now(),
                    $request->IdCuenta,
                    $request->IdServicio,
                    $request->IdMedico,
                    $request->detalles,
                    $request->IdVisitaMedica,
                );

                // $extraRecetas = [];
                // if( isset($request->extraRecetas[0])){
                //     foreach($request->extraRecetas as $row) {
                //         $extraRecetas[] = (new RecetaAdmin())->saveData(
                //             $row['IdPuntoCarga'],
                //             now(),
                //             $row['IdCuenta'],
                //             $row['IdServicio'],
                //             $row['IdMedico'],
                //             $row['detalles'],
                //         );
                //     }
                // }
            }else {
                $receta = (new SolicitudProcAdmin())->saveData(
                    now(),
                    $request->IdCuenta,
                    $request->detalles,
                );
            }
            // return new RecetaResource($receta);
            DB::connection('sigh')->commit();
            return new RecetaResource($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(RecetaRequest $request, RecetaAdmin $receta)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta->saveData(
                $request->IdPuntoCarga,
                now(),
                $request->IdCuenta,
                $request->IdServicio,
                $request->IdMedico,
                $request->detalles,
                $request->IdVisitaMedica,
            );
            // return new RecetaResource($receta);
            DB::connection('sigh')->commit();
            return new RecetaResource($receta);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Receta $receta)
    {
        //TODO: cargar resultados solo para imagenes
        // $receta->loadResult();
        //cargar recetas
        return new RecetaResource($receta);
    }

    public function destroy(RecetaAdmin $receta)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $receta->removeData();
            // return response()->json(['deleted' => true]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function ticket(Receta $receta)
    {
        $title = $receta->IdPuntoCarga==5? 'RECETA MEDICA': 'SOLICITUD MEDICA';
        $subTitle = $receta->IdPuntoCarga==5? 'Receta': 'Solicitud';

        $view = view('emergencia::tickets.receta', compact('subTitle', 'title', 'receta'))->render();
        // return $view;
        return TicketGenerator::make($view, 80, 90);
    }

    public function recetaIndicacion(Receta $receta)
    {
        $subReportDir =  base_path("resources\\jasper\\receta\\");
        $subReportDir = str_replace("\\", "/", $subReportDir);

        $jasper = new Jasper();
        try
        {
            $params = [
                'SUBREPORT_DIR' => $subReportDir,
                // 'SUBREPORT_DIR' => "C:/laragon/www/sgh/resources/jasper/receta/",
                'ID_RECETA' => $receta->idReceta,
                // 'ID_RECETA' => '972',
            ];

            $input = base_path("resources\\jasper\\receta\\receta.jasper");
            // $input = base_path("resources\\jasper\\receta\\receta.jrxml");

            $options = [
                'format' => ['pdf'],
                'locale' => 'en',
                'params' => $params,
                'db_connection' => Jasper::conn('sigh'),
            ];

            $file = $jasper->generate($input, $options);

            $prettyName =  "RecetaMedicamentos_".date("d.m.Y_H:i:s").".pdf";

            return $jasper->response($file, $prettyName);
        }
        catch (\Exception $e){
            // throw new \Exception("Ha ocurrido un error: ".$e->getMessage());
            throw new \Exception("Ha ocurrido un error: ".$jasper->output());
        }
    }
}
