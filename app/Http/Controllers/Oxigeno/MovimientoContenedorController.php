<?php

namespace App\Http\Controllers\Oxigeno;

use App\Http\Controllers\Controller;
use App\Models\Oxigeno\MovimientoContenedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoContenedorController extends Controller
{
    const nElementosPagina = 10;
    public function index(Request $request)
    {
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $search = (object) $request->all();
        $tipo = $search->tipo;
        $param = $search->param;
        $estadoBusSelec = $search->estadoBusSelec;
        $estadoQuery = $estadoBusSelec == 0 ? " " : " and v_pres.id_estado = '$estadoBusSelec'";
        $rawQuery = "1 = 1";

        if (strlen($param) > 0) {
            $rawQuery = "$tipo = $param";
            if ($tipo === "ApeNom") {
                $rawQuery = "upper(pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' '
                + COALESCE(pac.PrimerNombre,'')+ ' '
                 + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'')) like upper('%' +'" . $param . "' + '%')";
            }
        }
        $rawQuery = $rawQuery . $estadoQuery;

        $data = MovimientoContenedor::selectRaw(
            "id, nro_grupo,
            pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
            + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS paciente, mot.nombre AS motivo,
            serv_o.Nombre as servicio_origen, serv_d.Nombre as servicio_destino
            "
        )
            ->join(DB::raw('SIGH.dbo.Pacientes AS pac'), 'ox_movimientos_contenedor.id_paciente', 'pac.IdPaciente')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_o'), 'ox_movimientos_contenedor.id_servicio_origen', 'serv_o.IdServicio')
            ->join(DB::raw('SIGH.dbo.Servicios AS serv_d'), 'ox_movimientos_contenedor.id_servicio_destino', 'serv_d.IdServicio')
            ->join('ox_motivos_movimiento_contenedor AS mot', 'ox_movimientos_contenedor.id_motivo', 'mot.id')
            ->whereRaw($rawQuery)
            ->paginate($pageSize);
        return ['status' => 200, 'resultado' => $data];
    }

    public function store(Request $request)
    {
        MovimientoContenedor::create($request->all());
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    public function movimientoFormFilters()
    {
        $motivos = DB::table('ox_motivos_movimiento_contenedor')->get();
        $servicios = DB::connection('sqlsrv_sigh')->table('Servicios')->selectRaw("IdServicio,Nombre")->get();
        $dependencias = collect(DB::connection("sqlsrv_sigh")->select("EXEC FarmAlmacenesDevuelveListaDependenciasExternas"));
        $contenedores = DB::table('ox_contenedor')
            ->select('ox_contenedor.id', 'id_tipo_contenedor', 'disponibilidad', 'capacidad', 'serie', 'n_iden_propietario', 'tc.descripcion as tipo')
            ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id')
            ->whereRaw("ox_contenedor.estado = 1 AND n_iden_propietario = '20230089630' AND ox_contenedor.id_tipo_contenedor IN (1)")
            ->get()->transform(function ($item) {
                return [
                    'id'                 => $item->id,
                    'id_tipo_contenedor' => $item->id_tipo_contenedor,
                    'disponibilidad'     => $item->disponibilidad,
                    'capacidad'          => $item->capacidad,
                    'serie'              => $item->serie,
                    'n_iden_propietario' => $item->n_iden_propietario,
                    'tipo'               => $item->tipo,
                    'text'               => $item->serie . "-" . $item->tipo,
                ];
            });
        return compact('motivos', 'servicios', 'contenedores','dependencias');
    }
}
