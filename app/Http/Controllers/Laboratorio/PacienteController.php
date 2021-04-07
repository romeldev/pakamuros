<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    const nElementosPagina = 10;
    const adulto = 17;
    const niño = 0;
    public function buscar(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::nElementosPagina;
        $paciente = "";
        $condicional = "";
        switch ($tipoBusqueda) {
            case 'ApeNom':
                $condicional = "upper(ApellidoPaterno + ' ' + ApellidoMaterno + ' '
                + COALESCE(PrimerNombre,'')+ ' '
                 + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'')) like upper('%' +'" . $paramBusqueda . "' + '%')";
                break;
            case 'NroHistoriaClinica':
                $condicional = $tipoBusqueda . " = " . $paramBusqueda;
                break;
            case 'IdPaciente':
                $condicional = $tipoBusqueda . " = " . $paramBusqueda;
                break;
            default:
                $condicional = "upper(" . $tipoBusqueda . ") like upper('%'+'" . $paramBusqueda . "' + '%')";
                break;
        }

        $paciente = Paciente::select(
            'IdPaciente',
            'IdTipoSexo',
            'NroHistoriaClinica',
            'NroDocumento',
            'DireccionDomicilio',
            'FechaNacimiento',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS ApellidosNombres")
        )->whereRaw($condicional)->paginate($pageSize);

        if (!$paciente->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'pacientes' => $paciente];
        } else {
            return ['status' => 200, 'message' => 'No se encontro el paciente buscado', 'pacientes' => $paciente];
        }
    }
    public function buscarParam(Request $request)
    {
        $calEdad = "FLOOR((CAST (GetDate() AS INTEGER) - CAST(FechaNacimiento AS INTEGER)) / 365.25)";
        $id = $request->id;
        $paciente = Paciente::select(
            'IdPaciente as id',
            'IdTipoSexo as idSexo',
            'FechaNacimiento as fechNac',
            DB::raw("$calEdad AS edad"),
            DB::raw("case when ($calEdad) > " . self::adulto . " then 'adulto' when ($calEdad) > " . self::niño . " then 'niño' Else 'neonato' END AS categoria"),
        )->where('IdPaciente', $id)->firstOrFail();

        return $paciente;
    }
}
