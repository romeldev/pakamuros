<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class VisitaMedica extends ModelBase {

    protected $table = 'visitas_medicas';

    protected $primaryKey = 'IdVisitaMedica';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'SecuenciaEstancia',
        'IdServicio',
        'IdMedico',
        'Fecha',

        'Data',

        // 'Subjetivo',
        // 'Apreciacion',
        // 'Plan',
        // 'Objetivo', // es el examen fisico
        // 'EFGeneral',
        // 'EFRespiratorio',
        // 'EFCardiovascular',
        // 'EFAbdomen',
        // 'EFNeurologico',
        // 'EFGenitouterino',
        // 'EFLocomotor',
        // 'Otros',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
        'Data' => 'array',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function visitaDiagnosticos()
    {
        return $this->hasMany(visitaDiagnostico::class, 'IdVisitaMedica', 'IdVisitaMedica');
    }

    public function visitaRecetas()
    {
        return $this->hasMany(Receta::class, 'IdVisitaMedica', 'IdVisitaMedica');
    }

    public function saveData($request)
    {
        $isNew = !$this->IdVisitaMedica;
        if($isNew) {
            $this->Fecha = $request->Fecha;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdServicio = $request->IdServicio;
            $this->IdMedico = $request->IdMedico;
        }
        $this->Data = $request->Data;
        $this->save();

        if($isNew) {
            $this->copiarDiagnosticosPrevios();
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
