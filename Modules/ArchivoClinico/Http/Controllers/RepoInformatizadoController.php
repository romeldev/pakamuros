<?php

namespace Modules\ArchivoClinico\Http\Controllers;

use App\Models\Atencion;
use App\Models\Paciente;
use App\Services\FTPSrv;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\ArchivoClinico\Http\Resources\RepoCuentasRes;

class RepoInformatizadoController extends Controller
{
    const ROOT_DIR = "/HC_ELECTRONICA";

    function index(Request $request)
    {
        $query = Atencion::select('Atenciones.*')
            ->with([
                'facturacionCuentasAtencion',
                'servicio',
                'medico.empleado',
                'fuenteFinanciamiento_sgh',
                'paciente'
            ])
            ->whereHas('facturacionCuentasAtencion', function ($query) {
                $query->where('IdEstado', '!=', 9);
            })
            ->join('Pacientes as PAC', 'Atenciones.IdPaciente', '=', 'PAC.IdPaciente')
            // ->orderBy('PAC.ApellidoPaterno', 'asc')
            // ->orderBy('PAC.ApellidoMaterno', 'asc')
            // ->orderBy('PAC.PrimerNombre', 'asc')
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('IdCuentaAtencion', 'desc');

        isset($request->hc) && $query->where('PAC.NroHistoriaClinica', $request->hc);
        isset($request->idCuenta) && $query->where('IdCuentaAtencion', $request->idCuenta);
        isset($request->medicoId) && $query->where('IdMedicoIngreso', $request->medicoId);
        isset($request->servicioId) && $query->where('IdServicioIngreso', $request->servicioId);
        isset($request->especialidadId) && $query->where('IdEspecialidadMedico', $request->especialidadId);
        isset($request->fechaInicio) && $query->whereDate('FechaIngreso','>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('FechaIngreso','<=', $request->fechaFin);

        $records = $query->paginate();
        // return $records;
        return RepoCuentasRes::collection($records);
    }

    public function show($cuenta)
    {
        $paciente = Paciente::whereHas('atenciones', function ($query) use ($cuenta) {
            $query->where('IdCuentaAtencion', $cuenta);
        })->first();
        $hc = $paciente->NroHistoriaClinica;
        $iden = null;

        $root_dir = self::ROOT_DIR;
        $ftpSrv = new FTPSrv();
        $pac_dir = $ftpSrv->where('name', 'like', "$hc%")->list($root_dir);
        $pac_dir = $pac_dir->first();

        $cuenta_dir = $ftpSrv->list($pac_dir->getDir());
        $filter_cuenta = null;
        foreach ($cuenta_dir as $dir) {
            if ($dir->is_file()) {
                $iden = $dir;
                break;
            }
            if (likeCondition($dir->getName(), "$cuenta%")) {
                $filter_cuenta = $dir;
            }
        }

        $files_arr = $ftpSrv->list($filter_cuenta->getDir());
        $records = (object)[
            'ident' => $iden,
            'data' => $files_arr
        ];
        return response()->json($records);
    }

    public function stream(Request $request)
    {
        $file_dir = $request->input('file_dir');
        $temp_dir = sys_get_temp_dir();
        //concat temp_dir with file name
        $filename = basename($file_dir);
        $temp = $temp_dir . '/' . $filename;
        $ftpSrv = new FTPSrv();
        $ftpSrv->get($file_dir, $temp);
        $content = file_get_contents($temp);
        unlink($temp);
        return new Response($content, 200, array(
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ));
    }

    private function show_dir($dir)
    {
        $hc_dir = "/ARCHIVO CLINICO VIRTUAL";
        $hc_dir .= "/" . $dir;
        $ftpSrv = new FTPSrv();
        $files_arr = $ftpSrv->list($hc_dir);
        $readers = $files_arr->filter(function ($reader) {
            return $reader->is_file();
        });

        //extract ident from readers
        $iden = null;
        $data = [];
        $readers = $readers->each(function ($reader) use (&$iden, &$data) {
            if (strpos($reader->getName(), 'IDENTIFICACION') !== false) {
                $iden = $reader;
            } else {
                $data[] = $reader;
            }
        });

        $records = (object)[
            'ident' => $iden,
            'data' => $data
        ];

        return response()->json($records);
    }

    private function show_file($dir)
    {
        $ftpSrv = new FTPSrv();
        $fp = tmpfile();
        $ftpSrv->get($dir, $fp);
        return response()->file($dir);
    }

    // function files(Request $request)
    // {
    //     $ftpSrv = new FTPSrv();
    //     $hc_dir = "/ARCHIVO CLINICO VIRTUAL";
    //     $files_arr = $ftpSrv->list($hc_dir);
    //     $readers = $files_arr->filter(function ($reader) {
    //         return $reader->is_dir();
    //     });

    //     $per_page = $request->input('per_page', 15);
    //     $page = $request->input('page', 1);
    //     $paginated = paginate($readers, $per_page, $page);

    //     return response()->json($paginated);
    // }
}
