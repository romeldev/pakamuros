<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtencionController extends Controller
{
    const nElementosPagina = 10;
    /**
     * @param Illuminate\Http\Request $request
     * @return Illuminate\Support\Collection
     */
    public function buscarAtencionesOxigeno(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $condicional = "";
        switch ($tipoBusqueda) {
            case 'ApeNom':
                $condicional = "upper(pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' '
                + COALESCE(pac.PrimerNombre,'')+ ' '
                 + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'')) like upper('%' +'" . $paramBusqueda . "' + '%')";
                break;
            case 'NroHistoriaClinica':
                $condicional = "pac." . $tipoBusqueda . " = " . $paramBusqueda;
                break;
            case 'IdAtencion':
                $condicional = "ate." . $tipoBusqueda . " = " . $paramBusqueda;
                break;
            default:
                $condicional = "upper(pac." . $tipoBusqueda . ") like upper('%'+'" . $paramBusqueda . "' + '%')";
                break;
        }

        //$condicional =  $condicional . " and ser.Nombre like '%covid%'";

        $atenciones = DB::connection("sqlsrv_sigh")->table("Atenciones AS ate")
            ->select(
                'pac.IdPaciente',
                'pac.IdTipoSexo',
                'pac.NroHistoriaClinica',
                'pac.NroDocumento',
                'pac.DireccionDomicilio',
                'pac.FechaNacimiento',
                DB::raw("pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS ApellidosNombres"),
                'ser.Nombre AS Servicio',
                'ser.IdServicio AS IdServicio',
                'ate.IdAtencion',
                'estCuen.Descripcion AS Estado',
                DB::raw('CAST(ate.FechaIngreso as date) AS Fecha')
            )
            ->join("Pacientes AS pac", "ate.IdPaciente", "pac.IdPaciente")
            ->join("Servicios AS ser", "ate.IdServicioIngreso", "ser.IdServicio")
            ->join("EstadosAtencion AS est", "ate.idEstadoAtencion", "est.IdEstadoAtencion")
            ->join('FacturacionCuentasAtencion AS fca','ate.IdAtencion','fca.IdCuentaAtencion')
            ->join('EstadosCuenta AS estCuen','fca.IdEstado','estCuen.IdEstado')
            ->orderByDesc("ate.FechaIngreso")
            ->whereRaw($condicional)->paginate($pageSize);

        return ['status' => 200, 'message' => 'OK', 'resultado' => $atenciones ?? []];
    }
}
