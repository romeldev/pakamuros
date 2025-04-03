<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use App\SIGH\Models\Maestra\TipoServicio;
use Awobaz\Compoships\Compoships;
use Modules\Common\Models\Interconsulta;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Emergencia\Models\EvolucionFuncionBiologica;
use Modules\Emergencia\Models\EvolucionIndicacion;
use Modules\Emergencia\Models\FbValor;
use Modules\Emergencia\Models\FuncionBiologica;
use Modules\Enfermeria\Models\SignoVital;

class Evolucion extends ModelBase {

    use Compoships;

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

        // (new)
        'Motivo',
        'TiempoEnfermedad',
        'Relato',
        'Antecedentes',
        'Secuencia',

        'Prescripcion',
        'Extras',
        'GeneraEnfermedadActual',
        'SeHospitaliza',

        'EstadoEvolucion',
        'Pronostico',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
        'Secuencia' => 'integer',
        'IdSignoVital' => 'integer',
        'Extras' => 'array',
        'GeneraEnfermedadActual' => 'boolean',
        'SeHospitaliza' => 'boolean',
    ];

    public function getExamenFisicoAttribute()
    {
        return [
            'General' => $this->EFGeneral,
            'Respiratorio' => $this->EFRespiratorio,
            'Cardiovascular' => $this->EFCardiovascular,
            'Abdomen' => $this->EFAbdomen,
            'Neurologico' => $this->EFNeurologico,
            'Genitourinario' => $this->EFGenitourinario,
            'Locomotor' => $this->EFLocomotor,
            'Otros' => $this->Otros,
        ];
    }


    public function getPrescripcionItemsAttribute()
    {
        $value = trim($this->attributes['Prescripcion']?? '');

        $lines = collect(explode("\n", $value))->filter(function($item){
            return trim($item) != '';
        })->toArray();

        return $lines;
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, ['IdAtencion', 'SecuenciaEstancia'], ['IdAtencion', 'Secuencia']);
    }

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

    public function signoVital()
    {
        return $this->belongsTo(SignoVital::class, 'IdSignoVital', 'IdSignoVital')->withDefault();
    }

    public function evolucionIndicaciones()
    {
        return $this->hasMany(EvolucionIndicacion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionRecetasFarmDetalles()
    {
        return $this->hasManyThrough(
            RecetaDetalleFarm::class,
            RecetaFarm::class,
            'IdEvolucion',
            'IdRecetaFarm',
            'IdEvolucion',
            'IdRecetaFarm'

        );
    }

    public function recetasDetallesFarm()
    {
        return $this->hasManyThrough(
            RecetaDetalleFarm::class,
            RecetaFarm::class,
            'IdEvolucion',  // Foreign key on the RecetaFarm table
            'idReceta',     // Foreign key on the RecetaDetalleFarm table
            'IdEvolucion',  // Local key on the Evolucion table
            'idReceta'      // Local key on the RecetaFarm table
        )
        ->where('recetaCabecera.IdPuntoCarga', 5)
        ;
    }

    public function recetasDetallesServ()
    {
        return $this->hasManyThrough(
            RecetaDetalleServ::class,
            RecetaServ::class,
            'IdEvolucion',  // Foreign key on the RecetaFarm table
            'idReceta',     // Foreign key on the RecetaDetalleFarm table
            'IdEvolucion',  // Local key on the Evolucion table
            'idReceta'      // Local key on the RecetaFarm table
        )
        ->where('recetaCabecera.IdPuntoCarga', '<>', 5)
        ;
    }

    public function evolucionRecetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionDietas()
    {
        return $this->hasMany(EvolucionDieta::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionInterconsultas()
    {
        return $this->hasMany(Interconsulta::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function interconsultas()
    {
        return $this->hasMany(Interconsulta::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function recetasFarm()
    {
        return $this->hasMany(RecetaFarm::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function recetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function procedimientos()
    {
        return $this->hasMany(AtencionProcedimiento::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionProcedimientos()
    {
        return $this->hasMany(AtencionProcedimiento::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionFuncionBiologica()
    {
        return $this->hasMany(EvolucionFuncionBiologica::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function getFuncionesBiologicasAttribute(){
        return $this->EvolucionFuncionBiologica->groupBy('IdFuncionBiologica')->mapWithKeys(function ($items, $key) {
            return [
                $key => $items->map(function ($item) {
                    return (Object)[
                        'IdFuncionBiologica' => $item->IdFuncionBiologica ?? null,
                        'IdFbValor' => $item->IdFbValor ?? null,
                        'Resultado' => $item->Resultado ?? null,
                        'Categoria' => $item->FbValor->Categoria->Descripcion ?? null
                    ];
                })->values()
            ];
        });
    }

    public function saveData($request)
    {
        $this->Fecha = $request->Fecha;
        $this->IdAtencion = $request->IdAtencion;
        $this->SecuenciaEstancia = $request->SecuenciaEstancia;
        $this->IdServicio = $request->IdServicio;
        $this->IdMedico = $request->IdMedico;
        $this->Motivo = $this->Atencion->triajeIngreso->MotivoConsulta;

        $this->save();

        //$this->generaNuevoIngreso();

        $this->copiarDiagnosticosPrevios();

        $this->generaEnfermedadActual();

        return $this;
    }

    public function /*generaNuevoIngreso()*/ generaEnfermedadActual() {
        
        $fechaIngreo = $this->Atencion->FechaHoraIngreso;
        $horasTranscurridas = $fechaIngreo->diffInHours($this->Fecha);

        if($horasTranscurridas >= 24) {
            // verificar si aun no hay una evolucion que ya haya generado "enfermedad actual"
            $existe = $this->Atencion->Evoluciones()
                ->where('GeneraEnfermedadActual', true)
                ->where('IdEvolucion', '<>', $this->IdEvolucion)
                ->exists();

            if($existe===false) {
                $this->GeneraEnfermedadActual = true;
            }else {
                $this->GeneraEnfermedadActual = false;
            }
        }else {
            $this->GeneraEnfermedadActual = false;
        }
        $this->save();
    }

    public function updateData($request)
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

        $this->Motivo = $request->Motivo;
        $this->TiempoEnfermedad = $request->TiempoEnfermedad;
        $this->Relato = $request->Relato;
        $this->Antecedentes = $request->Antecedentes;
        $this->Secuencia = $request->Secuencia;
        // $this->Prescripcion = $request->Prescripcion;

        $this->IdSignoVital = $request->IdSignoVital;

        $this->EstadoEvolucion = $request->EstadoEvolucion;
        $this->Pronostico = $request->Pronostico;


        // Datos extras
        $extras = $this->Extras;
        $extras['Rams'] = $request->Rams;
        $extras['Transfusiones'] = $request->Transfusiones;
        $this->Extras = $extras;

        $this->SeHospitaliza = $request->SeHospitaliza == 'SI' ? true : false;

        $this->save();

        if($isNew) {
            $this->copiarDiagnosticosPrevios();
        }

        // sincronizar con la el modelo de atencion de emergencia
        $this->syncAtencionEmergencia();
        // dd('evolucion', $this->toArray());
        $this->saveFuncionesBiologicas($request->FuncionesBiologicas);
        return $this;
    }

    public function syncAtencionEmergencia()
    {
        // actualizar atencion de emergencia, si es la primera evolucion
        $primeraEvolucion = $this->atencion->evoluciones()->orderBy('IdEvolucion')->first();
        if($primeraEvolucion->IdEvolucion != $this->IdEvolucion) return false;

        $atencionEmergencia = $this->atencion->atencionEmergencia;
        $atencionEmergencia->IdMedico = $this->IdMedico;
        $atencionEmergencia->FechaRegistro = $this->Fecha;
        $atencionEmergencia->Motivo = $this->Motivo;
        $atencionEmergencia->TE = $this->TiempoEnfermedad;
        $atencionEmergencia->Relato = $this->Relato;
        $atencionEmergencia->Antecedentes = $this->Antecedentes;
        $atencionEmergencia->EFGeneral = $this->EFGeneral;
        $atencionEmergencia->EFRespiratorio = $this->EFRespiratorio;
        $atencionEmergencia->EFCardiovascular = $this->EFCardiovascular;
        $atencionEmergencia->EFAbdomen = $this->EFAbdomen;
        $atencionEmergencia->EFNeurologico = $this->EFNeurologico;
        $atencionEmergencia->EFGentouriano = $this->EFGenitourinario;
        $atencionEmergencia->EFLocomotor = $this->EFLocomotor;
        $atencionEmergencia->Otros = $this->Otros;
        $atencionEmergencia->Evolucion = $this->Evolucion;
        $atencionEmergencia->save();

        if($this->atencion->IdTipoServicio == TipoServicio::EMERGENCIA)$this->update(['Subjetivo' => $this->Motivo]);
        // dd('atencionEmergencia', $atencionEmergencia->toArray());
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

            // dd($consultaDiagnosticos->toArray());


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

                $body = [
                    'IdDiagnostico' => $consultaDiagnostico->IdDiagnostico,
                    'IdSubClasificacionDx' => $consultaDiagnostico->IdSubclasificacionDx,
                    'IdOrdenDx' => $consultaDiagnostico->idordenDx,
                    'IdClasificacionDx' => $consultaDiagnostico->IdClasificacionDx,
                ];

                return new EvolucionDiagnostico($body);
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

        // ELIMINAR DIETAS
        $deletes = $this->evolucionDietas()->delete();

        // ELIMINAR INTERCONSULTA
        $deletes = $this->evolucionInterconsultas()->count();

        // ELIMINAR MEDICAMENTOS
        $deletes = $this->evolucionRecetasFarm->each(function(RecetaFarm $receta){
            $receta->removeData();
        });

        // ELIMINAR PROCEDIMIENTOS
        $deletes = $this->evolucionRecetasServ->each(function(RecetaServ $receta){
            $receta->removeData();
        });

        // ELIMINAR PROCEDIMIENTOS EJECUTADOS EN LA EVOLUCION
        $deletes = $this->evolucionProcedimientos()->delete();

        $deleted = $this->delete();

        // ELIMINA FUNCIONES BIOLÓGICAS
        $this->evolucionFuncionBiologica()->delete();

        return [
            'status' => true,
            'message' => 'Evolucion eliminada'
        ];
    }

    public function saveFuncionesBiologicas($funciones)
    {
        $this->evolucionFuncionBiologica()->delete();
        foreach ($funciones as $key => $values) {
            if(!is_array($values)) $values = [$values];
            $fn = $key;
            foreach ($values as $key => $value) {
                if(!$value) continue;
                $funcion = FuncionBiologica::where('Value',$fn)->first();
                $valor = $funcion->TieneValores ? FbValor::find($value) : null;
                EvolucionFuncionBiologica::create([
                    'IdEvolucion' => $this->IdEvolucion,
                    'IdFuncionBiologica' => $funcion->Id,
                    'IdFbValor' => $funcion->TieneValores ?  $valor->Id : null,
                    'Resultado' => $funcion->TieneValores ? $valor->Descripcion : $value,
                ]); 
            }
           
        }

    }
}
