<?php

namespace Modules\Laboratorio\Http\Controllers\v1;

use App\Events\Laboratorio\OrdenEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Laboratorio\Http\Resources\v1\ExamenResource;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\v1\Examen;

class ExamenController extends Controller
{
    public function show(Examen $examen)
    {
        return $examen;
    }

    public function update(Examen $examen, Request $request)
    {
        $this->saveExamen($request->all(), $examen);
        $examen->orden->updateEstado();

        event(new OrdenEvent($examen->IdOrdenLaboratorio, "Resultado", auth()->id()));
        return ExamenResource::make($examen);
    }

    public function validar(Examen $examen){
        $examen->IdEmpleadoValido = auth()->id();
        $date = Carbon::now();
        $examen->FechaValidacion = $date->format('Y-m-d');
        $examen->HoraValidacion = $date->format('H:i');
        $examen->save();
        auditStore($examen, 'Validar', null,  json_encode(['clave_e' => $examen->clave_e]));
        $examen->orden->updateEstado();
        return ExamenResource::make($examen);
    }

    public function rmValidar(Examen $examen){
        $examen->IdEmpleadoValido = null;
        $examen->FechaValidacion = null;
        $examen->HoraValidacion = null;
        $examen->save();
        auditStore($examen, 'RmValidar', null,  json_encode(['clave_e' => $examen->clave_e]));
        $examen->orden->updateEstado();
        return ExamenResource::make($examen);
    }

    public function verificar(Examen $examen){
        $examen->IdEmpleadoVerifico = auth()->id();
        $date = Carbon::now();
        $examen->FechaVerificacion = $date->format('Y-m-d');
        $examen->save();
        auditStore($examen, 'Verificar', null,  json_encode(['clave_e' => $examen->clave_e]));
        $examen->orden->updateEstado();
        return ExamenResource::make($examen);
    }

    public function rmVerificar(Examen $examen){
        $examen->IdEmpleadoVerifico = null;
        $examen->FechaVerificacion = null;
        $examen->save();
        auditStore($examen, 'RmVerificar', null,  json_encode(['clave_e' => $examen->clave_e]));
        $examen->orden->updateEstado();
        return ExamenResource::make($examen);
    }

    public function interfaz(Examen $examen)
    {
        $pruebas = $examen->pruebas->load('plantilla');
        $cab = InterLabCabecera::where('num_orden', $examen->IdOrdenLaboratorio)->with('detalles')->first();
        $detalles = $cab->detalles;
        $codigosPruebas = $pruebas->whereNotNull('plantilla.ClaveInterfazado')->pluck('plantilla.ClaveInterfazado');
        $resultados = $detalles->whereIn('Codigo', $codigosPruebas)->whereNotNull('itemResultado');

        foreach ($resultados as $item) {
            foreach ($pruebas as $prueba) {
                if(strtolower($prueba->plantilla->ClaveInterfazado) != strtolower($item->Codigo))continue;
                $prueba->Resultado = trim($item->itemResultado);
                $prueba->save();
                $item->Consultado = true;
                $item->save();
            }
        }

        // $detalles->each(function ($item, $key) use ($pruebas) {
        //     $prueba = $pruebas->where('Plantilla.Codigo', $item->Codigo)->first();
        //     dd($item->Codigo, $prueba->toArray());
        //     $pruebas->each(function ($prueba, $key) use ($item) {
        //         $plantilla = $prueba->plantilla;
        //         if ($plantilla->ClaveInterfazado == $item->Codigo && strlen($item->itemResultado) > 0) {
        //             $prueba->Resultado = $item->itemResultado;
        //             $prueba->save();
        //             $item->Consultado = true;
        //             $item->save();
        //         }
        //     });
        // });

        $examen->fresh();
        return new ExamenResource($examen);
    }

    private function saveExamen($value, Examen $examen)
    {
        $examen->Comentarios = $value['Comentarios'];
        $examen->FechaTomaPrueba = $value['FechaTomaPrueba'];
        $examen->HoraTomaPrueba = $value['HoraTomaPrueba'];
        $examen->TipoMuestra = $value['TipoMuestra'];
        $examen->save();

        $pruebasOri = $examen->Pruebas;
        $pruebas = $value['Pruebas'];
        $ingreso_resul_count = 0;
        $edito_resul_count = 0;
        $corrigio_resul_val_count = 0;

        foreach ($pruebas as $prueba) {
            $resultado = trim($prueba['Resultado']);
            if (strlen($resultado) === 0) {
                $resultado = NULL;
            }

            $pruebaOri = $pruebasOri->where('IdPrueba', $prueba['IdPrueba'])->first();
            if (!$pruebaOri || !isset($resultado)) continue;
            if (!$pruebaOri->Resultado) {
                $ingreso_resul_count += 1;
                auditStore($pruebaOri, 'Resultado', null, $resultado);
            } else if ($pruebaOri->Resultado != $resultado) {
                $acccion = 'Editar';
                $edito_resul_count += 1;
                if ($examen->IdEmpleadoValido) {
                    $edito_resul_count -= 1;
                    $corrigio_resul_val_count += 1;
                    $acccion = 'Corregir';
                }
                auditStore($pruebaOri, $acccion, null, $resultado);
            }

            $pruebaOri->Resultado = $resultado;
            $pruebaOri->Metodo = $prueba['Metodo'];
            $pruebaOri->adicional = $prueba['Adicional'];
            $pruebaOri->save();
        }

        $detalle_json = json_encode(['clave_e' => $examen->clave_e, 'IdOrdenLaboratorio' => (string) $examen->IdOrdenLaboratorio]);
        if ($ingreso_resul_count > 0) {
            auditStore($examen, 'INGRESO RESUL.', null, $detalle_json);
        }
        if ($edito_resul_count > 0) {
            auditStore($examen, 'EDITO RESUL.', null, $detalle_json);
        }
        if ($corrigio_resul_val_count > 0) {
            auditStore($examen, 'EDITO RESUL. VAL.', null, $detalle_json);
        }

        //SAVE CHILDS EXAMS
        $childsOri = $examen->Childs;
        $childs = $value['Childs'];
        foreach ($childs as $child) {
            $childExamen = $childsOri->where('IdExamen', $child['IdExamen'])->first();
            $this->saveExamen($child, $childExamen);
        }
    }
}
