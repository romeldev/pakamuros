<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class SignosVitales extends ModelBase {

    protected $table = "em_signos_vitales";

    protected $primaryKey = 'IdSigno';

    const CREATED_AT = 'FechaCreacion';

    const UPDATED_AT = 'FechaEdicion';

    protected $fillable = [
        'IdIngreso',
        'Presion',
        'Temp',
        'Peso',
        'Talla',
        'Pulso',
        'Sato2',
        'Fc',
        'Fr',

        'IdUsuario',
        'FechaCreacion',
        'FechaEdicion',
        'Pab',
    ];

    protected $casts = [
        'IdIngreso' => 'integer',
        'IdUsuario' => 'integer',
        'FechaCreacion' => 'datetime',
        'FechaEdicion' => 'datetime',
    ];

    public function getPresionSistolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[0]?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[1]?? null;
    }

    public function ingreso()
    {
        return $this->belongsTo(Ingreso::class, 'IdIngreso', 'IdIngreso')->withDefault();
    }

    public function saveData($request)
    {
        $this->FechaCreacion = $request->FechaCreacion;
        $this->IdIngreso = $request->IdIngreso;
        $this->Presion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->Temp = $request->Temp;
        $this->Peso = $request->Peso;
        $this->Talla = $request->Talla;
        $this->Pulso = $request->Pulso;
        $this->Sato2 = $request->Sato2;
        $this->Fc = $request->Fc;
        $this->Fr = $request->Fr;
        $this->Pab = $request->Pab;

        $this->IdUsuario = auth()->id();
        $this->save();
        return $this;
    }

    public function saveSignosVitales($request)
    {
        $this->Presion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->Temp = $request->Temp;
        $this->Peso = $request->Peso;
        $this->Talla = $request->Talla;
        $this->Pulso = $request->Pulso;
        $this->Sato2 = $request->Sato2;
        $this->Fc = $request->Fc;
        $this->Fr = $request->Fr;
        $this->save();
        return $this;
    }

    public function saveTriaje($request)
    {
        $this->IdEmpleado = $request->IdEmpleado;
        $this->TipoAtencion = $request->TipoAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->IdCausaExternaMorbilidad = $request->IdCausaExternaMorbilidad;
        $this->MotivoConsulta = $request->MotivoConsulta;

        if($this->TipoAtencion==Triaje::TA_ALTA_DIRECTA){
            $this->IdServicio = null;
        }else if($this->TipoAtencion==Triaje::TA_CONSULTA_RAPIDA){
            $this->IdServicio = $this->IdServicioTriaje;
        }else {
            $this->IdServicio = $request->IdServicio;
        }

        $this->IdCama = null;
        if($this->IdServicio && $this->servicio->EsObservacionEmergencia){
            $this->IdCama = $request->IdCama;
        }

        $this->save();
        $this->saveDiagnosticos($request->diagnosticos);
        return $this;
    }

    private function saveDiagnosticos($items)
    {
        $this->triajeDiagnosticos()->delete();

        $triajeDiagnosticos = collect($items)->map(function($row){
            return new TriajeDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
            ]);
        });

        $this->triajeDiagnosticos()->saveMany($triajeDiagnosticos);
        $this->load('triajeDiagnosticos');
    }
}
