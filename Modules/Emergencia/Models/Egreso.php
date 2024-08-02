<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Estancia;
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
        'Tratamientos',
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
        $this->Tratamientos = $request->Tratamientos;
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

        // 4. GUARDAR DIAGNOSTICOS
        // $this->saveDiagnosticos($request->Diagnosticos);

        return $this;
    }

    public function saveEstancia()
    {
        // verificamos si el servicio de egreso es igual al servicio de la estancia actual
        $estanciaActual = $this->Atencion->EstanciaActual;

        if($estanciaActual->IdServicio != $this->Atencion->IdServicioEgreso) {
            // dd('generar una nueva estancia desde la estancia actual', $estancia->toArray());
            $estanciaFinal = new Estancia();
            $estanciaFinal->Secuencia = $this->Atencion->Estancias()->max('Secuencia') + 1;
            $estanciaFinal->FechaRegistro = $this->Atencion->FechaHoraEgreso;
            $estanciaFinal->FechaOcupacion = $this->Atencion->FechaHoraEgreso->format('Y-m-d');
            $estanciaFinal->HoraOcupacion = $this->Atencion->FechaHoraEgreso->format('H:i');
            
            $estanciaFinal->IdServicio = $this->Atencion->IdServicioEgreso;
            $estanciaFinal->IdMedicoEnvia = $this->Atencion->IdMedicoEgreso;
            $estanciaFinal->IdProducto = $this->Atencion->ServicioEgreso->IdProducto;
            $estanciaFinal->IdDiagnostico = null;

            $estanciaFinal->Recibido = true;
            $estanciaFinal->FechaDesocupacion = $this->Atencion->FechaHoraEgreso->format('Y-m-d');
            $estanciaFinal->HoraDesocupacion = $this->Atencion->FechaHoraEgreso->format('H:i');
            $estanciaFinal->IdMedicoRecibe = $this->Atencion->IdMedicoEgreso;
            $estanciaFinal->DiasEstancia = $estanciaFinal->calDiasEstancia();
            $estanciaFinal->IdUsuarioAuditoria = auth()->id();
            $estanciaFinal->save();
            $this->Atencion->setRelation('EstanciaActual', $estanciaFinal);
            // dd('estanciaFinal', $estanciaFinal->toArray());
        }else {
            $estanciaActual->Recibido = true;
            $estanciaActual->FechaDesocupacion = $this->Atencion->FechaHoraEgreso->format('Y-m-d');
            $estanciaActual->HoraDesocupacion = $this->Atencion->FechaHoraEgreso->format('H:i');
            $estanciaActual->IdMedicoRecibe = $this->Atencion->IdMedicoEgreso;
            $estanciaActual->DiasEstancia = $estanciaAnterior->calDiasEstancia();
            $estanciaActual->IdUsuarioAuditoria = auth()->id();
            $estanciaActual->save();
        }


    }

    public function saveDiagnosticos($data)
    {
        dd('saveDx', $data);
        $diagnosticos = collect($data)->map(function ($item) use ($fecha) {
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
    }
}