<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Hospitalizacion\Entities\Cama;
use Modules\Hospitalizacion\Entities\Hospitalizacion;
use Modules\Hospitalizacion\Entities\TipoServicio;

class EnfermeriaController extends Controller
{
    const defaultRecordsLength = 9;

    public function index()
    {
        $response = [
            "servicios" => TipoServicio::getServiciosOrderByEspecialidad(3)
        ];
        return $response;
    }

    public function listado(Request $request)
    {
        $type = $request->type;
        $input = $request->input;
        $service = $request->service;
        $pageSize = $request->pagesize ?? self::defaultRecordsLength;
        $reload = $request->reload;
        if($reload) { $request->merge(["page" => 1]); }

        $query = DB::connection('sqlsrv_sigh')->table('Hospitalizaciones as ate')
            ->join('Pacientes as pa', 'ate.IdPaciente', '=', 'pa.IdPaciente')
            ->join('TiposSexo as s', 'pa.IdTipoSexo', '=', 's.IdTipoSexo')
            ->join('Servicios as ser', 'ate.IdServicioEgreso', '=', 'ser.IdServicio')
            ->leftJoin('TiposDocIdentidad as doc', 'pa.IdDocIdentidad', '=', 'doc.IdDocIdentidad')
            ->leftJoin('Camas as c', 'pa.IdPaciente', '=', 'c.IdPaciente')
            ->select(['ate.id as IdCuentaAtencion',
                    'pa.NroHistoriaClinica',
                    DB::raw("CONCAT(pa.ApellidoPaterno,' ', pa.ApellidoMaterno ,' ', pa.PrimerNombre,' ',pa.SegundoNombre,' ',pa.TercerNombre) as Paciente"),
                    DB::raw("doc.Descripcion as TipoDocumento"),
                    "pa.NroDocumento",
                    DB::raw("FORMAT(ate.FechaIngreso, 'dd/MM/yyyy')+' '+LEFT(CAST(ate.HoraIngreso as varchar), 8) as FechaIngreso"),
                    DB::raw("FORMAT(ate.FechaEgreso, 'dd/MM/yyyy')+' '+CAST(ate.HoraEgreso as varchar) as FechaEgreso"),
                    DB::raw("c.CodigoFisico as Cama"),
                    DB::raw("LEFT(s.Descripcion, 1) as Sexo"),
                    DB::raw("'-' as Edad"),
                    DB::raw("'-' as TipoEdad"),
                    "ser.IdServicio",
                    DB::raw("ser.Nombre as ServicioActual"),
                ]
            )
        ->orderBy('ate.id', 'desc');

        if ($input) {
            switch ($type) {
                case 'IdAtencion':
                    $query->where('ate.id', $input);
                    break;
                case 'NroHistoriaClinica':
                    $query->where('pa.NroHistoriaClinica', $input);
                    break;
                case 'NroDocumento':
                    $query->where('pa.NroDocumento', $input);
                    break;
                case 'NombresCompletos':
                    $query->where(DB::raw("CONCAT(pa.ApellidoPaterno,' ', pa.ApellidoMaterno ,' ', pa.PrimerNombre,' ',pa.SegundoNombre,' ',pa.TercerNombre)"), "like", "%$input%");
                    break;
            }
        }

        if ($service && ($type === 'NombresCompletos' || empty($input))) {
            $query->where('ate.IdServicioEgreso', '=', $service);
        }
        return $query->paginate($pageSize);

    }

    public function getCamas($IdServicio)
    {
        return ["camas" => Cama::where('IdServicioPropietario', $IdServicio)->get()];
    }

    public function store(Request $request)
    {
        try
        {
            $cama = Hospitalizacion::registrar($request->all());
            return HelperController::response(200, "Registrado satisfactoriamente", ["cama" => $cama]);
        } catch (\Exception $e)
        {
            return HelperController::response(500, "Ha ocurrido un error: {$e->getMessage()}", ["error" => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        return view('hospitalizacion::show');
    }

    public function update(Request $request, $id)
    {

    }

    public function destroy($id)
    {

    }
}
