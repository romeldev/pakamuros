<?php

namespace Modules\Laboratorio\Http\Controllers;

use App\Http\Resources\CAtencionResource;
use App\Http\Resources\PacienteResource;
use App\Models\Atencion;
use App\Models\Configuracion\SubclasificacionDiagnostico;
use App\Models\ExamenPlantilla;
use App\Models\Medico;
use App\Models\Servicio;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaServ;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Modules\Laboratorio\Http\Resources\OrdenMedResources;
use Modules\Laboratorio\Http\Resources\v1\ExamenResource;
use Modules\Laboratorio\Http\Resources\v1\OrdenResultResources;
use Modules\Laboratorio\Models\v1\Area;
use Modules\Laboratorio\Models\v1\Examen;
use Modules\Laboratorio\Models\v1\ExamenPlantilla as V1ExamenPlantilla;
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

    // public function getMedicos()
    // {
    //     $data = [];
    //     $data['medicos'] = Medico::join("Empleados as e", "e.IdEmpleado", "=", "Medicos.IdEmpleado")
    //         //->where('Medicos.carpet_id', 2)
    //         ->select(
    //             "Medicos.IdMedico",
    //             "Medicos.Colegiatura",
    //             "Medicos.IdEmpleado",
    //             "Medicos.LoteHIS",
    //             "Medicos.idColegioHIS",
    //             "Medicos.rne",
    //             DB::raw("e.ApellidoPaterno + ' ' + e.ApellidoMaterno + ' '+ e.Nombres+' - '+Medicos.Colegiatura AS ApellidosNombres")
    //         )
    //         ->get();
    //     return response()->json($data);
    // }

    // public function getServicios()
    // {
    //     $data = [];
    //     $data['servicios'] = Servicio::select('IdServicio', 'Servicios.Nombre', 'Servicios.IdTipoServicio', 'Especialidades.IdEspecialidad', 'DepartamentosHospital.IdDepartamento')
    //         ->join('Especialidades', 'Especialidades.IdEspecialidad', '=', 'Servicios.IdEspecialidad')
    //         ->join('DepartamentosHospital', 'DepartamentosHospital.IdDepartamento', '=', 'Especialidades.IdDepartamento')
    //         ->orderBy('Servicios.Nombre')
    //         ->get();
    //     return response()->json($data);
    // }

    public function getExamPlantillas()
    {
        $data = [];
        $data['exam_plantillas'] = Cache::rememberForever('OL.ExamePlantillaListarSelect', function () {
            return ExamenPlantilla::select('IdExamenPlantilla', 'Descripcion', 'IdAreaLaboratorio', 'child', 'prioridad', 'custom_view', 'codigo')
                ->without('subexamenes')
                ->leftJoin('plantilla_plantilla as p', 'ExamenPlantillas.IdExamenPlantilla', '=', 'p.child_id')
                ->where([['Estado', 'Activo'], ['p.child_id', '=', null]])->get();
        });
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
            ->with(['Pruebas', 'Childs.Pruebas', 'Plantilla', 'Valido' => function ($query) {
                $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
            }])
            ->orderBy('prioridad', 'DESC')
            ->orderBy('IdExamen', 'ASC')
            ->get();

        return ExamenResource::collection($records);
    }

    public function getMetaSelectCargaFuaForm($request)
    {
        $data['pruebaOptions'] = VPruebas::displaySelect();
        return response()->json($data);
    }

    private function getMetaPruebaPlantilla(){
        $meta['pruebas'] = PruebaPlantilla::DisplaySelect();
        return response()->json($meta);
    }

    private function getMetaCRUDExamenPlantilla(){
        $meta['areas'] = Area::DisplaySelect();
        $meta['parents'] = V1ExamenPlantilla::isParent()->DisplaySelect();
        $meta['customViews'] = V1ExamenPlantilla::customViewsOpt();
        return response()->json($meta);
    }
}
