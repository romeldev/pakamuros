<?php

namespace App\SIGH\Negocios;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\VisitaDiagnostico;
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
            $this->IdEstancia = $this->request->IdEstancia;
            $this->Fecha = $this->request->Fecha;
        }

        $this->IdMedico = $this->request->IdMedico;
        $this->Subjetivo = $this->request->Subjetivo;
        $this->Objetivo = $this->request->Objetivo;
        $this->Apreciacion = $this->request->Apreciacion;
        $this->Plan = $this->request->Plan;
        $this->Evolucion = $this->request->Evolucion;
        $this->save();
        // dd('visitaMedica', $this->toArray());

        if($this->isNew) {
            $this->copiarDiagnosticosPrevios();
        }else{
            // dd('no es nuevo');
        }
        return $this;
    }

    public function copiarDiagnosticosPrevios()
    {
        $diagnosticosPrevios = collect([]); //diagnosticos previos copiados
        
        $ultimaVisita = VisitaMedica::where('IdAtencion', $this->IdAtencion)
        ->where('IdVisitaMedica', '<>', $this->IdVisitaMedica)
        ->orderBy('IdVisitaMedica', 'desc')
        ->first();


        if($ultimaVisita) {
            // dd('copiar diagnosticos de visita anterior para las visitas posteriores');
            $diagnosticosPrevios = $ultimaVisita->visitaDiagnosticos->map(function($item) {
                return new VisitaDiagnostico([
                    'IdDiagnostico' => $item->IdDiagnostico,
                    'IdSubClasificacionDx' => $item->IdSubClasificacionDx,
                    'IdOrdenDx' => $item->IdOrdenDx,
                    'IdClasificacionDx' => $item->IdClasificacionDx,
                ]);
            });
            // dd($diagnosticosPrevios->toArray());
        }else {
            //copiar diagnosticos de la consulta (solo para la primera visita)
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

                return new VisitaDiagnostico([
                    'IdDiagnostico' => $consultaDiagnostico->IdDiagnostico,
                    'IdSubClasificacionDx' => $consultaDiagnostico->IdSubclasificacionDx,
                    'IdOrdenDx' => $consultaDiagnostico->idordenDx,
                    'IdClasificacionDx' => $consultaDiagnostico->IdClasificacionDx,
                ]);
            });
        }

        if($diagnosticosPrevios->count()) {
            $this->visitaDiagnosticos()->saveMany($diagnosticosPrevios);
        }

        return $diagnosticosPrevios;
    }

    public function deleteData() {
        // $t1 = $visitaRecetas = $this->visitaRecetas()->delete();
     
        // Eliminar recetas de la visita

        foreach($this->visitaRecetas as $receta)
        {
            $receta->detalles()->delete();
            $x = $receta->delete();
        }

        // Eliminar diagnosticos de la visita
        $this->visitaDiagnosticos()->delete();
        // Elminar visita
        $this->delete();
        return true;
    }
}
