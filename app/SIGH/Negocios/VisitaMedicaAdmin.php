<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\VisitaMedica;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Illuminate\Support\Facades\DB;

class VisitaMedicaAdmin extends VisitaMedica {

    public $request;

    public $isNew = false;

    public function saveData($request)
    {
        $this->request = $request;

        $this->isNew = !$this->IdVisitaMedica;

        if($this->isNew) {
            $this->IdAtencion = $this->request->IdAtencion;
            $this->IdServicio = $this->request->IdServicio;
            $this->Fecha = $this->request->Fecha;
        }

        $this->IdMedico = $this->request->IdMedico;
        $this->Subjetivo = $this->request->Subjetivo;
        $this->Objetivo = $this->request->Objetivo;
        $this->Apreciacion = $this->request->Apreciacion;
        $this->Plan = $this->request->Plan;
        $this->Evolucion = $this->request->Evolucion;
        $this->save();


        if($this->isNew) {
            $this->copiarDiagnosticosPrevios();
        }else{
            dd('no es nuevo');
        }

        // copiar los diagnosticos anteriores
        return $this;
    }

    public function copiarDiagnosticosPrevios()
    {
        $ultimaVisita = VisitaMedica::where('IdAtencion', $this->IdAtencion)
        ->where('IdVisitaMedica', '<>', $this->IdVisitaMedica)
        ->orderBy('IdVisitaMedica', 'desc')
        ->first();

        if($ultimaVisita) {
            // dd('copiar diagnosticos de la ultima visita');
            $diagnosticosPrevios = $ultimaVisita->visitaDiagnosticos->map(function($item) {
                return new AtencionDiagnostico($item->only([
                    'IdAtencion',
                    'IdClasificacionDx',
                    'IdDiagnostico',
                    'IdSubclasificacionDx',
                    'labConfHIS',
                    'GrupoHIS',
                    'SubGrupoHIS',
                    'idordenDx',
                ]));
            });

            if($diagnosticosPrevios->count()) {
                $this->visitaDiagnosticos()->saveMany($diagnosticosPrevios);
            }
        }else {
            // dd('copiar diagnosticos de la consulta');
            //copiar diagnosticos de la consulta (solo la primera vez)
            $consultaDiagnosticos = AtencionDiagnostico::with('subClasificacionDx')->where('IdAtencion', $this->IdAtencion)->get();

            $diagnosticosPrevios = $consultaDiagnosticos->map(function($consultaDiagnostico) {
                $subClasificacionEvolucion = SubClasificacionDx::where('IdclasificacionDx', 7)
                    ->where('Descripcion', $consultaDiagnostico->subClasificacionDx->Descripcion)
                    ->first();
                if( $subClasificacionEvolucion ){
                    $consultaDiagnostico->IdSubclasificacionDx = $subClasificacionEvolucion->IdSubclasificacionDx;
                    $consultaDiagnostico->IdClasificacionDx = $subClasificacionEvolucion->IdClasificacionDx;
                }else {
                    $consultaDiagnostico->IdSubclasificacionDx = null;
                    $consultaDiagnostico->IdClasificacionDx = null;
                }

                return new AtencionDiagnostico($consultaDiagnostico->only([
                    'IdAtencion',
                    'IdClasificacionDx',
                    'IdDiagnostico',
                    'IdSubclasificacionDx',
                    'labConfHIS',
                    'GrupoHIS',
                    'SubGrupoHIS',
                    'idordenDx',
                ]));
            });

            if($diagnosticosPrevios->count()) {
                $this->visitaDiagnosticos()->saveMany($diagnosticosPrevios);
            }
        }
        // dd('TODO: CREAR UNA COPIA PARA LOS DIAGNOSTICOS DE ATENCIONES SINO SE ACTUALIZA EL ORIGINAL');
    }

    public function deleteData() {
        // $t1 = $visitaRecetas = $this->visitaRecetas()->delete();

        DB::connection('sigh')->beginTransaction();
        try {
            // Eliminar recetas de la visita
            foreach($this->visitaRecetas as $receta)
            {
                $receta->detalles()->delete();
                $x = $receta->delete();
            }

            // Eliminar diagnosticos de la visita
            $this->visitaDiagnosticos()->delete();

            // return response()->json(['deleted' => true]);
            DB::connection('sigh')->commit();
            return response()->json(['deleted' => true]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            throw new Exception($e->getMessage(), 500);
        }

        $this->delete();
        return true;
    }
}
