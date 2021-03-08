<?php

namespace App\Http\Controllers\Laboratorio;
use App\Http\Controllers\Controller;

use App\Http\Requests\PruebaStoreRequest;
use App\Http\Requests\PruebaUpdateRequest;
use App\Models\Auditoria;
use App\Models\ExamenPlantilla;
use App\Models\Prueba;
use Illuminate\Http\Request;

class PruebaController extends Controller
{
    public function index(Request $request)
    {
        $itemsPlantilla = Prueba::plantilla()->get();

        if ($itemsPlantilla->isEmpty()) {
            return ['status' => 200, 'message' => 'No hay items de plantilla registrados', 'examenplantillas' => $itemsPlantilla];
        }
        return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $itemsPlantilla];
    }
    public function listPluck(Request $request)
    {
        $itemsPlantilla = Prueba::plantilla()->pluck('Descripcion')->toArray();

        return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $itemsPlantilla];
    }
    public function listarPorIdExamenPlantilla(Request $request)
    {
        $IdExamenPlantilla = $request->IdExamenPlantilla;
        $examen = ExamenPlantilla::find($IdExamenPlantilla);
        $pruebas = $examen->pruebas;
        //$pruebas = $pruebas->sortByDesc('Orden');
        if ($pruebas->isEmpty()) {
            return ['status' => 500, 'message' => 'OK'];
        }
        return ['status' => 200, 'message' => 'OK', 'examenplantillas' => $pruebas];
    }
    public function store(PruebaStoreRequest $request)
    {
        $prueba = Prueba::create([
            'Descripcion' => $request['Descripcion'],
            'Metodo'      => $request['Metodo'],
            'Medida'      => $request['Medida'],
            'Orden'      => $request['Orden'],
            'EsPlantilla' => true,
            'TieneValorReferencial' => $request['TieneValorReferencial'],
            'TipoValorReferencial' => $request['TipoValorReferencial'],
            'MinimoValorReferencial' => $request['MinimoValorReferencial'],
            'MaximoValorReferencial' => $request['MaximoValorReferencial'],
            'TipoCampo' => $request['TipoCampo'],
            'DatosCombo' => $request['DatosCombo'],
        ]);

        Auditoria::Registrar($request->IdEmpleado, 'Pruebas', 'Registrar', $prueba->IdPrueba,'Plantilla');
        return ['status' => 200, 'message' => 'Creado con exito'];
    }
    /**
     * Edita un registro de base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(PruebaUpdateRequest $request)
    {
        Prueba::where('IdPrueba', $request['IdPrueba'])->update([
            'Descripcion' => $request['Descripcion'],
            'Metodo'      => $request['Metodo'],
            'Medida'      => $request['Medida'],
            'Orden'      => $request['Orden'],
            'EsPlantilla' => true,
            'TieneValorReferencial' => $request['TieneValorReferencial'],
            'TipoValorReferencial' => $request['TipoValorReferencial'],
            'MinimoValorReferencial' => $request['MinimoValorReferencial'],
            'MaximoValorReferencial' => $request['MaximoValorReferencial'],
            'TipoCampo' => $request['TipoCampo'],
            'DatosCombo' => json_encode($request['DatosCombo']),
        ]);
        Auditoria::Registrar($request->IdEmpleado, 'Pruebas', 'Actualizar', $request['IdPrueba'],'Plantilla');
        return ['status' => 200, 'message' => 'Editado con exito'];
    }
}
