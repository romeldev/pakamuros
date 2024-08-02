<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\SubClasificacionDx;
use Carbon\Carbon;

class Egreso extends ModelSIGH
{
    protected $table = 'AtencionesDatosAdicionalesAlta';

    protected $primaryKey = 'IdAtencion';

    public $incrementing = false;

    protected $fillable = [
        'IdAtencion',
        'Pronostico',
        'RecomendacionesyTratamiento',
        'EnfermedadActual',
        'NroActaDef',
        'ProcQuirurgicos',
    ];

    protected $casts = [
        'FechaIngreso' => 'date',
    ];

    public function getRecomendacionesAttribute()
    {
        return $this->attributes['RecomendacionesyTratamiento'];
    }

    public function setRecomendacionesAttribute($value)
    {
        $this->attributes['RecomendacionesyTratamiento'] = $value;
    }

    public function getProcedimientosAttribute()
    {
        return $this->attributes['ProcQuirurgicos'];
    }

    public function setProcedimientosAttribute($value)
    {
        $this->attributes['ProcQuirurgicos'] = $value;
    }

    public function getEnfermedadAttribute()
    {
        return $this->attributes['EnfermedadActual'];
    }

    public function setEnfermedadAttribute($value)
    {
        $this->attributes['EnfermedadActual'] = $value;
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function saveData($request)
    {
        // 1. GUARDAR DATOS DE ALTA
        $this->Pronostico = $request->Pronostico;
        $this->Recomendaciones = $request->Recomendaciones;
        $this->Enfermedad = $request->Enfermedad;
        $this->NroActaDef = $request->NroActaDef;
        $this->Procedimientos = $request->Procedimientos;
        $this->save();
        
        // 2. GUARDAR DATOS DE ATENCION
        $fecha = $request->Fecha? Carbon::parse($request->Fecha): now();
        $this->Atencion->FechaEgreso = $fecha;
        $this->Atencion->HoraEgreso = $fecha->format('H:i');
        $this->Atencion->IdServicioEgreso = $request->IdServicio;
        $this->Atencion->IdMedicoEgreso = $request->IdMedico;
        $this->Atencion->IdCamaEgreso = $request->IdCama;
        $this->Atencion->IdDestinoAtencion = $request->IdDestino;
        $this->Atencion->IdTipoAlta = $request->IdTipo;
        $this->Atencion->IdCondicionAlta = $request->IdCondicion;
        $this->Atencion->save();

        // 3. GUARDAR ESTANCIA
        $this->saveEstancia();

        $estancia = $this->Atencion->EstanciaActual;
        if($estancia) {
            $estancia->FechaDesocupacion = $fecha->format('Y-m-d');
            $estancia->HoraDesocupacion = $fecha->format('H:i');
            $estancia->DiasEstancia = $estancia->calDiasEstancia();
            $estancia->IdUsuarioAuditoria = auth()->id();
            $estancia->save();
        }

        // 4. GUARDAR DIAGNOSTICOS
        $diagnosticos = collect($request->Diagnosticos)->map(function ($item) use ($fecha) {
            $subClasificacionEgreso = SubClasificacionDx::where([
                'IdClasificacionDx' => ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA,
                'Descripcion' => $item['SubClasificacion'],
            ])->first();

            $body = [
                'IdAtencion' => $this->IdAtencion,
                'IdClasificacionDx' => ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA,
                'IdDiagnostico' => $item['IdDiagnostico'],
                'IdSubclasificacionDx' => $subClasificacionEgreso->IdSubclasificacionDx,
                'IdDiagnostico' => $item['IdDiagnostico'],
                'idordenDx' => $item['IdOrden'],
                'GrupoHIS' => '0',
                'SubGrupoHIS' => '0',
            ];
            return new AtencionDiagnostico($body);
        });
        $this->Atencion->AtencionDiagnosticosEgreso()->delete();
        $this->Atencion->AtencionDiagnosticosEgreso()->saveMany($diagnosticos);

        return $this;
    }

    public function saveEstancia()
    {
        // verificamos si el servicio de egreso es igual al servicio de la estancia actual
        $estanciaActual = $this->Atencion->EstanciaActual;
        if($estanciaActual->IdServicio != $this->Atencion->IdServicioEgreso) {
            // dd('generar una nueva estancia desde la estancia actual', $estancia->toArray());

            //verificamos si la estancia actual ya fue recibida
            dd($estanciaActual->toArray());


            $estanciaFinal = new Estancia();
            $estanciaFinal->FechaRegistro = $request->FechaRegistro;
            $estanciaFinal->IdServicio = $this->Atencion->IdServicioEgreso;
            $estanciaFinal->IdMedicoEnvia = $estancia->IdMedicoRecibe;
            $estanciaFinal->IdProducto = $this->Servicio->IdProducto;
            $estanciaFinal->IdDiagnostico = $request->IdDiagnostico;
            $estanciaFinal->Recibido = false;
            $estanciaFinal->IdUsuarioAuditoria = auth()->id();
        }

        dd($this->Atencion->IdServicioEgreso, $this->Atencion->EstanciaActual->IdServicio);
    }
}