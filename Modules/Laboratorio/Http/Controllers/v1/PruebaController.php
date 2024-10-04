<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\Models\Paciente;
use Hamcrest\Type\IsNumeric;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Laboratorio\Models\v1\Prueba;

class PruebaController extends Controller
{
    public function getResultadosPrevios(Request $request)
    {
        $respuesta = '';
        $IdPrueba = $request->IdPrueba;
        $prueba = Prueba::with(['Examen.Orden'])->find($IdPrueba);
        $examen = $prueba->Examen;

        $pruebas = Prueba::whereHas('Examen', function ($q) use ($examen) {
            $q->whereDate('FechaCreacion', '<', $examen->FechaCreacion->format('Y-m-d'))
                ->whereHas('Orden', function ($q) use ($examen) {
                    $orden = $examen->Orden;
                    if ($orden->IdPaciente > 0) return $q->where('IdPaciente', $orden->IdPaciente);
                    if (trim($orden->NroHistoriaClinica) > 0) return $q->where('NroHistoriaClinica', $orden->NroHistoriaClinica);
                    if (trim($orden->NroDocumento) != '') {
                        if (esEntero($orden->NroDocumento)) {
                            return $q->whereRaw("TRY_CAST(NroDocumento AS numeric) = " . $orden->NroDocumento);
                        } else {
                            return $q->where('NroDocumento', $orden->NroDocumento);
                        }
                    }
                    if (trim($orden->ApellidosNombres) != '') return $q->where('ApellidosNombres', $orden->ApellidosNombres);
                })
                ->whereHas('Plantilla', function ($q) use ($examen) {
                    $q->where('IdExamenPlantilla', $examen->clave_e);
                });
        })->whereHas('Plantilla', function ($q) use ($prueba) {
            $q->where('IdPruebaPlantilla', $prueba->IdPlantilla);
        })
            ->where('Resultado', '<>', '')
            ->whereNotNull('Resultado')
            ->orderBy('IdPrueba', 'desc')
            ->limit(3)
            ->get();

        $respuesta = '';
        if (count($pruebas) == 0) return response()->json(['respuesta' => $respuesta]);
        $respuesta = $pruebas->pluck('Resultado')->implode(', ');
        $respuesta = '(' . $respuesta . ')';
        return compact('respuesta');
    }

    public function fixedad(Request $request)
    {
        if (isset($request->date)) {
            $date = $request->date;
            $ordenes = Orden::orderby('IdOrdenLaboratorio', 'DESC')->where('FechaCreacion', '>', $date)->get();
            $ordenes->each(function ($item) {
                if ($item->IdPaciente != 0) {
                    $paciente = Paciente::find($item->IdPaciente);
                    $item->Edad = $paciente->Edad->Edad . " " . $paciente->Edad->TipoEdad;
                    $item->save();
                }
            });
            return response()->json("actualizado con exito");
        } else {
            return response()->json("ingrese edad");
        }
    }
}
