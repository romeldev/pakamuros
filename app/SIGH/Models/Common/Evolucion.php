<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Modules\Emergencia\Models\Interconsulta;

class Evolucion extends ModelBase {

    // protected $table = 'evoluciones';
    protected $table = 'SISJAEN.dbo.evoluciones';

    protected $primaryKey = 'IdEvolucion';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'SecuenciaEstancia',
        'IdServicio',
        'IdMedico',
        'Fecha',

        'Subjetivo',
        'Apreciacion',
        'Plan',
        // 'Objetivo', // es el examen fisico
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGenitourinario',
        'EFLocomotor',
        'Otros',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
        // 'Data' => 'array',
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

    public function evolucionDiagnosticos()
    {
        return $this->hasMany(EvolucionDiagnostico::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionRecetasFarm()
    {
        return $this->hasMany(RecetaFarm::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionRecetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionPrescripciones()
    {
        return $this->hasMany(EvolucionPrescripcion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionDietas()
    {
        return $this->hasMany(EvolucionDieta::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionInterconsultas()
    {
        return $this->hasMany(Interconsulta::class, 'IdEvolucion', 'IdEvolucion');
    }


    public function saveData($request)
    {
        $isNew = !$this->IdEvolucion;
        if($isNew) {
            $this->Fecha = $request->Fecha;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdServicio = $request->IdServicio;
            $this->IdMedico = $request->IdMedico;
        }

        $this->Subjetivo = $request->Subjetivo;
        $this->Apreciacion = $request->Apreciacion;
        $this->Plan = $request->Plan;
        $this->EFGeneral = $request->EFGeneral;
        $this->EFRespiratorio = $request->EFRespiratorio;
        $this->EFCardiovascular = $request->EFCardiovascular;
        $this->EFAbdomen = $request->EFAbdomen;
        $this->EFNeurologico = $request->EFNeurologico;
        $this->EFGenitourinario = $request->EFGenitourinario;
        $this->EFLocomotor = $request->EFLocomotor;
        $this->Otros = $request->Otros;

        $this->Evolucion = $request->Evolucion;
        $this->save();
        // dd('evolucion', $this->toArray(), $request->EFNeurologico);

        if($isNew) {
            $this->copiarDiagnosticosPrevios();
        }

        return $this;
    }

    public function copiarDiagnosticosPrevios()
    {
        $diagnosticosPrevios = collect([]); //diagnosticos previos copiados

        $ultimaEvolucion = Evolucion::where('IdAtencion', $this->IdAtencion)
        ->where('IdEvolucion', '<>', $this->IdEvolucion)
        ->orderBy('IdEvolucion', 'desc')
        ->first();

        if($ultimaEvolucion) {
            // dd('copiar diagnosticos de visita anterior para las visitas posteriores');
            $diagnosticosPrevios = $ultimaEvolucion->evolucionDiagnosticos->map(function($item) {
                return new EvolucionDiagnostico([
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

                return new EvolucionDiagnostico([
                    'IdDiagnostico' => $consultaDiagnostico->IdDiagnostico,
                    'IdSubClasificacionDx' => $consultaDiagnostico->IdSubclasificacionDx,
                    'IdOrdenDx' => $consultaDiagnostico->idordenDx,
                    'IdClasificacionDx' => $consultaDiagnostico->IdClasificacionDx,
                ]);
            });
        }

        // dd('diagnosticos previos', $diagnosticosPrevios->toArray());

        if($diagnosticosPrevios->count()) {
            $this->evolucionDiagnosticos()->saveMany($diagnosticosPrevios);
        }

        return $diagnosticosPrevios;
    }

    public function deleteData() {

        $recetasFarmDifRegistradas = $this->evolucionRecetasFarm->filter(function($receta){
            return $receta->idEstado != Receta::ESTADO_REGISTRO;
        });

        $recetasServDifRegistradas = $this->evolucionRecetasServ->filter(function($receta){
            return $receta->idEstado != Receta::ESTADO_REGISTRO;
        });

        if($recetasFarmDifRegistradas->count() || $recetasServDifRegistradas->count()) {
            return [
                'status' => false,
                'message' => 'No se puede eliminar la evolucion porque tiene recetas con estado diferente a "Registrado"'
            ];
        }

        // ELIMINAR DIAGNOSTICOS
        $deletes = $this->evolucionDiagnosticos()->delete();

        // ELIMINAR PRESCRIPCIONES
        $deletes = $this->evolucionPrescripciones()->delete();

        // ELIMINAR DIETAS
        $deletes = $this->evolucionDietas()->delete();

        // ELIMINAR INTERCONSULTA
        $deletes = $this->evolucionInterconsultas()->count();

        // ELIMINAR MEDICAMENTOS
        $deletes = $this->evolucionRecetasFarm->each(function(RecetaFarm $receta){
            // $receta->removeData();
        });

        // ELIMINAR PROCEDIMIENTOS
        $deletes = $this->evolucionRecetasServ->each(function(RecetaServ $receta){
            // $receta->removeData();
        });

        $deleted = $this->delete();

        return [
            'status' => true,
            'message' => 'Evolucion eliminada'
        ];
    }
}
