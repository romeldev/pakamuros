<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\SIGH\Models\Common\Atencion;
use Hamcrest\Type\IsNumeric;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\v1\Orden;

class TestOrdenController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        $data = $query->paginate($request->per_page);

        return OrdenListResources::collection($data);
    }

    public function test(Request $request)
    {
        $records = Orden::with('atencion')
        ->where('id_atencion','>', 0)
        ->where('IdPaciente', 0)
        // ->whereNotIn('id_atencion',[635726, 560993, 512849, 483682, 422409])
        ->orderBy('IdOrdenLaboratorio', 'desc')
        ->get();
        $errors = collect();
        foreach ($records as $key => $row) {
            $err = [
                'Id' => $row->IdOrdenLaboratorio,
                'IdCuenta' => $row->id_atencion,
                'Tipo' => $row->TipoReferencia,
                'FullName' => $row->ApellidosNombres,
                'NewName' => null,
                'Date' => $row->FechaCreacion
            ];
            $cuenta = $row->atencion;
            if (!isset($cuenta->Paciente)) {
                $cuenta = Atencion::find($row->id_atencion);
            }
            if (!isset($cuenta->Paciente)) {
                $err['NewName'] = 'S/N';
                $errors->push($err);
                continue;
            }
            $fullname = $cuenta->Paciente->ApellidosNombres;
            // dd($fullname, $row->ApellidosNombres, $cuenta);
            if (str_replace(" ", "", $fullname) != str_replace(' ','',$row->ApellidosNombres)) {
                $err['NewName'] = $fullname;
                $errors->push($err);
                continue;
            }
            $row->IdPaciente = $cuenta->IdPaciente;
            $row->save();
        }
        dd($errors->toArray());
        return response()->json([
            'message' => 'Registros actualizados',
            'errors' => $errors->toArray()
        ]);
    }
    public function fixRecetas(Request $request)
    {
        $records = Orden::with('receta')
        ->where('TipoReferencia', 'N° Orden')
        ->whereHas('receta', function ($q) {
            $q->where('idEstado', 1);
        })
        ->whereNotNull('IdReceta')
        ->orderBy('IdOrdenLaboratorio', 'desc')
        ->get();
        $errors = collect();
        foreach ($records as $key => $row) {

            $row->despacharReceta();
            // if (ctype_digit($row->CodigoReferencia)) {
            //     $row->IdReceta = $row->CodigoReferencia;
            //     $row->save();
            // }else{
            //     $errors->push($row);
            // }
        }
        return response()->json([
            'message' => 'Registros actualizados',
            'errors' => $errors->toArray()
        ]);
    }

    public function fix()
    {
        // $records = Orden::where('Estado', 'Procesando')
        //     ->limit(100)
        //     ->orderBy('IdOrdenLaboratorio', 'desc')
        //     ->get();

        // foreach ($records as $record) {
        //     $record->updateEstado();
        // }

        // return response()->json([
        //     'message' => 'Estados actualizados'
        // ]);
        $updated = 0;
        $records = Orden::whereHas('atencion', function ($q) {
            $q->where('Atenciones.IdPaciente', '!=', DB::raw('OrdenesLaboratorio.IdPaciente'));
        })
            ->where('IdPaciente', '!=', 0)
            ->orderBy('IdOrdenLaboratorio', 'desc')
            ->get();
        foreach ($records as $key => $value) {
            $cuenta = Atencion::whereDate('FechaIngreso', $value->FechaCreacion)
                ->where('IdPaciente', $value->IdPaciente)
                ->first();
            if (!$cuenta) continue;
            $value->id_atencion = $cuenta->IdCuenta;
            $value->save();
            $updated++;
        }
        dd($updated, $records->toArray());
    }

    private function getData($request)
    {
        $query = Orden::with([
            'TipoServicio',
            'Areas',
            'CustomViews'
        ])
            ->orderBy('IdOrdenLaboratorio', 'desc');

        isset($request->Estado) && $query->where('Estado', $request->Estado);
        isset($request->hc) && $query->where('NroHistoriaClinica', $request->hc);
        isset($request->ApellidosNombres) && $query->where('ApellidosNombres', 'like', '%' . $request->ApellidosNombres . '%');
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaFin) && $query->whereDate('fechaCreacion', '<=', $request->fechaFin);
        isset($request->IdArea) && $query->whereHas('Examenes', function ($q) use ($request) {
            $q->where('IdAreaLaboratorio', $request->IdArea);
        });

        return $query;
    }
}
