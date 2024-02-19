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
            ->whereHas('atencion')
            ->where('id_atencion', '>', 0)
            ->where('NroHistoriaClinica', 0)
            ->orderBy('IdOrdenLaboratorio', 'desc')
            // ->limit(5)
            ->get();
        $errors = collect();
        // dd($records->toArray());
        foreach ($records as $key => $row) {
            $cuenta = $row->atencion;
            $fullname = $row->ApellidosNombres;
            $temp = $row->atencion->paciente->ApellidosNombres;
            if ($fullname === $temp) {
                $row->NroHistoriaClinica = $cuenta->paciente->NroHistoriaClinica;
                $row->save();
            }
        }
        dd($errors->toArray());
        return response()->json([
            'message' => 'Registros actualizados',
            'errors' => $errors->toArray()
        ]);
    }
    public function fixReceta2(Request $request)
    {
        $records = Orden::with([
            'examenes.plantilla', 'atencion' => function ($q) {
                $q->with(['RecetasServ' => function ($q) {
                    $q->whereIn('IdPuntoCarga', [2, 3, 32])
                        ->with('Detalles.Item');
                }]);
            }
        ])
            ->whereHas('atencion', function ($q) {
                $q->whereHas('RecetasServ', function ($q) {
                    $q->whereIn('IdPuntoCarga', [2, 3, 32]);
                });
            })
            ->where('id_atencion', '>', 0)
            ->where('TipoReferencia', 'N° Boleta')
            ->whereNull('IdReceta')
            // ->where('IdPaciente', 0)
            // ->whereNotIn('id_atencion',[635726, 560993, 512849, 483682, 422409])
            ->whereDate('FechaCreacion', '>=', '2024-01-01')
            ->orderBy('IdOrdenLaboratorio', 'desc')
            // ->limit(5)
            ->get();
        $errors = collect();
        // dd($records->toArray());
        foreach ($records as $key => $row) {
            $err = [
                'Id' => $row->IdOrdenLaboratorio,
                'IdCuenta' => $row->id_atencion,
                'Tipo' => $row->TipoReferencia,
                'FullName' => $row->ApellidosNombres,
                'NewName' => null,
                'Date' => $row->FechaCreacion,
                'CptExams' => [],
                'CptReceta' => []
            ];
            $cuenta = $row->atencion;
            $cpt_exams = $row->examenes->map(function ($row) {
                return $row->plantilla->codigo;
            })->toArray();
            //remove null
            $cpt_exams = array_filter($cpt_exams);
            $cpt_exams = array_unique($cpt_exams);
            $cpt_exams = array_values($cpt_exams);
            $receta = $cuenta->RecetasServ->whereIn('IdPuntoCarga', 2)->first();
            $values = $cuenta->RecetasServ->map(function ($row) {
                return $row->Detalles->map(function ($row) {
                    return $row->Item->Codigo;
                })->toArray();
            })->toArray();
            $temp_Values = [];
            foreach ($values as $key => $value) {
                $temp_Values = array_merge($temp_Values, $value);
            }
            $values = array_unique($temp_Values);
            $err['CptExams'] = $cpt_exams;
            $err['CptReceta'] = $values;
            // dd($values);

            if ($receta) {
                $cpt = $receta->Detalles->map(function ($row) {
                    return $row->Item->Codigo;
                })->toArray();
                $cpt = array_unique($cpt);
                // dd($cpt, $cpt_exams);
                //check if theis are equals
                if (
                    count($cpt) > 0 && count($cpt_exams) > 0 &&
                    count($cpt) == count($cpt_exams)
                    && count(array_diff($cpt, $cpt_exams)) == 0
                ) {
                    $row->IdReceta = $receta->idReceta;
                    $row->save();
                } else {
                    $errors->push($err);
                }
            } else {
                $errors->push($err);
            }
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
