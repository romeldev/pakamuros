<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Emergencia\CausaExternaMorbilidad;
use App\SIGH\Models\Maestra\Gravedad;

class Triaje extends ModelBase {

    const TA_CONSULTA_RAPIDA = 1;
    const TA_DERIVACION_SERVICIO = 2;
    const TA_ALTA_DIRECTA = 3;

    protected $table = "em_triajes";

    protected $primaryKey = 'IdTriaje';

    const CREATED_AT = 'FechaCreacion';

    const UPDATED_AT = 'FechaEdicion';

    protected $fillable = [
        'IdIngreso',
        'TipoAtencion',
        'IdTipoGravedad',
        'IdServicio',
        'IdCama',
        'IdCausaExternaMorbilidad',
        'MotivoConsulta',
        'IdUsuario',
        'IdAtencion',

        'TiempoEfermedad',
        'Relato',
        'Antecedentes',
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGentourinario',
        'EFLocomotor',
        'Otros',
        'Evolucion',
    ];

    protected  $appends  = [
        'TipoAtencionText'
    ];

    protected $casts = [
        'IdIngreso' => 'integer',
        'TipoAtencion' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdServicio' => 'integer',
        'IdCama' => 'integer',
        'IdCausaExternaMorbilidad' => 'integer',
        'IdUsuario' => 'integer',
        'IdAtencion' => 'IdAtencion',
    ];

    public static function tiposAtencion()
    {
        return collect([
            (object) [ 'value' => self::TA_CONSULTA_RAPIDA, 'text' => 'CONSULTA RAPIDA' ],
            (object) [ 'value' => self::TA_DERIVACION_SERVICIO, 'text' => 'DERIVACION A SERVICIO' ],
            (object) [ 'value' => self::TA_ALTA_DIRECTA, 'text' => 'ALTA DIRECTA' ],
        ]);
    }

    public function getTipoAtencionTextAttribute()
    {
        $item = Triaje::tiposAtencion()->firstWhere('value', $this->TipoAtencion);
        return $item? $item->text: 'Unkonwn';
    }

    public function ingreso()
    {
        return $this->belongsTo(Ingreso::class, 'IdIngreso', 'IdIngreso')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public function triajeDiagnosticos()
    {
        return $this->hasMany(TriajeDiagnostico::class, 'IdTriaje', 'IdTriaje');
    }

    public function tipoGravedad()
    {
        return $this->belongsTo(Gravedad::class, 'IdTipoGravedad', 'IdTipoGravedad')->withDefault();
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama')->withDefault();
    }

    public function causaEM()
    {
        return $this->belongsTo(CausaExternaMorbilidad::class, 'IdCausaExternaMorbilidad', 'IdCausaExternaMorbilidad')->withDefault();
    }

    public function deleteData()
    {
        $this->triajeDiagnosticos()->delete();
        return $this->delete();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function signosVitales()
    {
        return $this->hasOne(SignosVitales::class, 'IdIngreso', 'IdIngreso')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdIngreso = $request->IdIngreso;
        $this->IdUsuario = $request->IdEmpleado;
        $this->TipoAtencion = $request->TipoAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->IdCausaExternaMorbilidad = $request->IdCausaExternaMorbilidad;
        $this->MotivoConsulta = $request->MotivoConsulta;

        if($this->TipoAtencion==Triaje::TA_ALTA_DIRECTA){
            $this->IdServicio = null;
        }else if($this->TipoAtencion==Triaje::TA_CONSULTA_RAPIDA){
            $this->IdServicio = $this->ingreso->IdServicioTriaje;
        }else {
            $this->IdServicio = $request->IdServicio;
        }

        $this->IdCama = null;
        if($this->IdServicio && $this->servicio->EsObservacionEmergencia){
            $this->IdCama = $request->IdCama;
        }

        // $this->TiempoEfermedad = $request->TiempoEfermedad;
        // $this->Relato = $request->Relato;
        // $this->Antecedentes = $request->Antecedentes;
        // $this->EFGeneral = $request->EFGeneral;
        // $this->EFRespiratorio = $request->EFRespiratorio;
        // $this->EFCardiovascular = $request->EFCardiovascular;
        // $this->EFAbdomen = $request->EFAbdomen;
        // $this->EFNeurologico = $request->EFNeurologico;
        // $this->EFGentourinario = $request->EFGentourinario;
        // $this->EFLocomotor = $request->EFLocomotor;
        // $this->Otros = $request->Otros;
        // $this->Evolucion = $request->Evolucion;


        $this->save();
        $this->saveDiagnosticos($request->diagnosticos);
        // dd('triaje', $this->toArray());
        return $this;
    }

    private function saveDiagnosticos($items)
    {
        $this->triajeDiagnosticos()->delete();

        $triajeDiagnosticos = collect($items)->map(function($row){
            return new TriajeDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'IdOrdenDx' => $row['IdOrdenDx'],
            ]);
        });

        $this->triajeDiagnosticos()->saveMany($triajeDiagnosticos);
        $this->load('triajeDiagnosticos');
    }
}
