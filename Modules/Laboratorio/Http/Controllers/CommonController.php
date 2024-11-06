<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Http\Resources\CAtencionResource;
use App\Http\Resources\PacienteResource;
use App\Models\Atencion;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Common\Servicio;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Resources\OrdenMedResources;
use Modules\Laboratorio\Http\Resources\v1\ExamenResource;
use Modules\Laboratorio\Http\Resources\v1\OrdenResultResources;
use Modules\Laboratorio\Models\v1\Area;
use Modules\Laboratorio\Models\v1\Examen;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;
use Modules\Laboratorio\Models\VPruebas;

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

    public function getEmpleados()
    {
        $data = [];
        $data['empleados'] = User::where('esActivo', true)->DisplaySelect();
        return response()->json($data);
    }

    public function getExamPlantillas()
    {
        $data = [];
        $data['exam_plantillas'] = ExamenPlantilla::whereDoesntHave('parents')
            ->IsActive()
            ->select('IdExamenPlantilla', DB::raw("Descripcion COLLATE SQL_Latin1_General_CP1_CI_AI as Descripcion"), 'IdAreaLaboratorio', 'child', 'prioridad', 'custom_view', 'codigo')
            ->orderBy('Descripcion')
            ->get();

        return response()->json($data);
    }

    public function getOrdenMedica($request)
    {
        $ordenId = $request->ordenId;
        $orden = RecetaServ::where('idReceta', $ordenId)
            ->with(['detalles.item', 'atencion', 'medico', 'servicio'])->first();
        if ($orden) {
            $data = [];
            $data['orden'] = new OrdenMedResources($orden);
            $atencion = Atencion::where('IdCuentaAtencion', $orden->idCuentaAtencion)->first();
            $data['atencion'] = new CAtencionResource($atencion);
            $data['paciente'] = new PacienteResource($atencion->paciente);
            return response()->json($data);
        }
        return response()->json(['message' => 'Orden no encontrada'], 404);
    }

    public function getMetaOrden($request)
    {
        $meta = [];
        $meta['areas'] = Area::DisplaySelect();

        return response()->json($meta);
    }

    public function getMetaResult($request)
    {
        $orden = Orden::with(['Areas'])->find($request->IdOrden);

        if (!$orden) {
            throw new \Exception("Orden no encontrada", 404);
        }

        return response()->json(OrdenResultResources::make($orden));
    }

    public function getExamenByOrdenArea($request)
    {
        $records = Examen::where('IdAreaLaboratorio', $request->IdArea)
            ->haventParent()
            ->where('IdOrdenLaboratorio', $request->IdOrden)
            ->with([
                'Pruebas',
                'Childs.Pruebas.Plantilla',
                'Plantilla',
                'Valido' => function ($query) {
                    $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
                }
            ])
            ->orderBy('prioridad', 'DESC')
            ->orderBy('IdExamen', 'ASC')
            ->get();

        return ExamenResource::collection($records);
    }

    public function getMetaSelectCargaFuaForm($request)
    {
        $data['pruebaOptions'] = PruebaPlantilla::displaySelect();
        return response()->json($data);
    }

    private function getMetaListPruebaPlantilla()
    {
        $meta['examenes'] = ExamenPlantilla::whereHas('PruebasPlantilla')->DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaPruebaPlantilla()
    {
        $meta['pruebas'] = PruebaPlantilla::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDExamenPlantilla()
    {
        $meta['areas'] = Area::DisplaySelect();
        $meta['parents'] = ExamenPlantilla::isParent()->DisplaySelect();
        $meta['customViews'] = ExamenPlantilla::customViewsOpt();
        return response()->json($meta);
    }

    private function getMetaEditarExamenes($request)
    {
        $select = "IdExamenPlantilla, ExamenPlantillas.Descripcion COLLATE SQL_Latin1_General_CP1_CI_AI as Descripcion, codigo, ExamenPlantillas.child";
        $query = ExamenPlantilla::whereDoesntHave('parents')
            ->IsActive()
            ->orderBy('ExamenPlantillas.Descripcion');

        $meta['examenes'] = $query->selectRaw($select)->get();
        $meta['currents'] = $query->selectRaw("$select ,IdEmpleadoValido")
            ->join('Examenes as e', 'e.clave_e', '=', 'ExamenPlantillas.IdExamenPlantilla')
            ->where('e.IdOrdenLaboratorio', $request->IdOrden)
            ->get();
        return response()->json($meta);
    }

    public function buscarPrevias(Request $request)
    {
        $idPaciente = (int) $request['IdPaciente'];
        $NroHistoriaClinica = (int) $request['NroHistoriaClinica'];
        $NroDocumento = (int) $request['NroDocumento'];
        $ApellidosNombres = $request['ApellidosNombres'];

        $condition = " ";
        if ($idPaciente !== 0) {
            $condition = $condition . "IdPaciente = '$idPaciente' or ";
        }
        if ($NroHistoriaClinica !== 0) {
            $condition = $condition . "NroHistoriaClinica = '$NroHistoriaClinica' or ";
        }
        if ($NroDocumento !== 0) {
            $condition = $condition . "NroDocumento = '$NroDocumento' or ";
        }

        $condition = $condition . "ApellidosNombres = '$ApellidosNombres'";

        $resultado = Orden::whereRaw("OrdenesLaboratorio.FechaCreacion >= DATEADD(day, -1, GETDATE()) AND (" . $condition . ")")
            ->withCount('customviews')
            ->orderBy('FechaCreacion', 'desc')
            ->get();
        return response()->json($resultado);
    }

    public function getMetaResultadoServicio()
    {
        $meta['areas'] = Area::DisplaySelect();
        $meta['servicios'] = Servicio::orderBy('Nombre')->DisplaySelect();
        $meta['examenes'] = ExamenPlantilla::whereDoesntHave('parents')
            ->IsActive()
            ->displaySelect();
        return response()->json($meta);
    }

    public function fixCitaLaboratorio(Request $request){
        try {
            $IdAtencion = $request->IdAtencion;
            $admision = \Modules\ConsultaExterna\Models\Admision::where('IdCuentaAtencion',$IdAtencion)->first();
            $cita = $admision->Cita;
            if ($admision->servicioIngreso->SincronizaLab) {
                Orden::storeInCita($admision->IdCuentaAtencion, $admision->IdRecetaV, $cita->IdEmpleadoPrueba, $cita->EsPrograma);
            }
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
        return response()->json(['message' => 'Cita sincronizada correctamente']);
    }

    public function crudProduccionArea(){
        $meta['areas'] = Area::DisplaySelect();
        return response()->json($meta);
    }
}
