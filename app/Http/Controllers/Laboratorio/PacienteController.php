<?php

namespace App\Http\Controllers\Laboratorio;

use App\Http\Controllers\Controller;
use App\Models\OrdenLaboratorio;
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

        $pacienteQuery = Paciente::select(
            'IdPaciente',
            'IdTipoSexo',
            'NroHistoriaClinica',
            'NroDocumento',
            'DireccionDomicilio',
            'FechaNacimiento',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS ApellidosNombres")
        );
        switch ($tipoBusqueda) {
            case 'ApeNom':
                $pacienteQuery->LikeFullName($paramBusqueda);;
                break;
            case 'NroHistoriaClinica':
                $pacienteQuery->where('NroHistoriaClinica', $paramBusqueda);
                break;
            case 'IdPaciente':
                $pacienteQuery->where('IdPaciente', $paramBusqueda);
                break;
            default:
                $pacienteQuery->whereRaw("upper(" . $tipoBusqueda . ") like upper('%'+'" . $paramBusqueda . "' + '%')");
                break;
        }

        $pacientes = $pacienteQuery->paginate($pageSize);
        $pacientes->append('Edad');

        if (!$pacientes->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'pacientes' => $pacientes];
        } else {
            return ['status' => 200, 'message' => 'No se encontro el paciente buscado', 'pacientes' => $pacientes];
        }
    }
    public function buscarParam(Request $request)
    {
        $id = $request->id;
        if ($id != 0) {
            $calEdad = "FLOOR((CAST (GetDate() AS INTEGER) - CAST(FechaNacimiento AS INTEGER)) / 365.25)";
            $paciente = Paciente::select(
                'Pacientes.IdPaciente as id',
                DB::raw("case IdTipoSexo when 1 then 'hombre' else 'mujer' END AS sexo"),
                'FechaNacimiento as fechNac',
                DB::raw("$calEdad AS edad"),
                DB::raw("case when ($calEdad) > " . self::adulto . " then 'adulto' when ($calEdad) > " . self::niño . " then 'niño' Else 'neonato' END AS categoria"),
                DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS nombre")
            )->join(DB::Raw("SISJAEN.dbo.OrdenesLaboratorio as ol"), "Pacientes.IdPaciente", "=", DB::Raw("oL.IdPaciente"))
                ->where('ol.IdOrdenLaboratorio', $id)->first();

            if ($paciente == NULL) {
                $temp = OrdenLaboratorio::select('Sexo', 'ApellidosNombres')->where('IdOrdenLaboratorio', $id)->firstOrFail();
                $paciente = ['id' => 0, 'sexo' => $temp->Sexo, 'edad' => 0, 'fechNac' => 0, 'categoria' => 'INDEFINIDO', 'nombre' => $temp->ApellidosNombres];
            }
        }

        return $paciente;
    }
    public function listAllSelect()
    {
        $paciente = Paciente::select(
            'IdPaciente',
            'NroDocumento AS DNI',
            DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS ApellidosNombres")
        )->get();

        return ['status' => 200, 'message' => 'OK', 'personal' => $paciente];
    }
}
