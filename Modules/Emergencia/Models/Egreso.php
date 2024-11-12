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
        // TODO: no se esta generando una nueva estancia por el egreso administrativo
        // $this->saveEstancia();

        // 4. GUARDAR DIAGNOSTICOS
        $this->saveDiagnosticos($request->Diagnosticos);

        return $this;
    }

    public function saveEstancia()
    {
        // verificamos si el servicio de egreso es igual al servicio de la estancia actual
        $estanciaActual = $this->Atencion->EstanciaActual;

        if($estanciaActual->IdServicio != $this->Atencion->IdServicioEgreso) {
            // dd('generar una nueva estancia desde la estancia actual', $estancia->toArray());
            $estanciaFinal = new Estancia();
            $estanciaFinal->IdAtencion = $this->Atencion->IdAtencion;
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
            $estanciaActual->DiasEstancia = $estanciaActual->calDiasEstancia();
            $estanciaActual->IdUsuarioAuditoria = auth()->id();
            $estanciaActual->save();
        }
    }

    public function removeEstanca()
    {
        // 3.1 GUARDAR ESTANCIA INICIAL
        $estanciaInicial = $this->Atencion->estanciaInicial;
        if($estanciaInicial->IdEstancia) {
            $estanciaInicial->Recibido = false;
            $estanciaInicial->FechaDesocupacion = null;
            $estanciaInicial->HoraDesocupacion = null;
            $estanciaInicial->IdMedicoRecibe = null;
            $estanciaInicial->DiasEstancia = null;
            $estanciaInicial->IdUsuarioAuditoria = null;
            $estanciaInicial->save();
        }

        // 3.2 ELIMINAR ESTANCIA FINAL
        if($this->Atencion->Estancias()->count() > 1) {
            Estancia::find($this->Atencion->EstanciaActual->IdEstancia)->delete();
        }
    }

    public function saveDiagnosticos($data)
    {
        $diagnosticos = collect($data)->map(function ($item) {
            $dx = new AtencionDiagnostico();
            $dx->IdClasificacion = ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA;
            $dx->IdOrden = $item['IdOrden'];
            $dx->IdDiagnostico = $item['IdDiagnostico'];
            $dx->IdSubClasificacion = $item['IdTipo'];
            // dd($dx->toArray());
            return $dx;
        });
        $this->Atencion->AtencionDiagnosticosEgreso()->delete();
        $this->Atencion->AtencionDiagnosticosEgreso()->saveMany($diagnosticos);
    }

    public function deleteData()
    {
        // 1. GUARDAR DATOS DE ALTA
        $this->Pronostico = null;
        $this->Recomendaciones = null;
        $this->Enfermedad = null;
        $this->NroActaDef = null;
        $this->Procedimientos = null;
        $this->Tratamientos = null;
        $this->save();
        
        // 2. GUARDAR DATOS DE ATENCION
        $this->Atencion->FechaEgreso = null;
        $this->Atencion->HoraEgreso = null;
        $this->Atencion->IdServicioEgreso = $this->Atencion->IdServicioIngreso;
        $this->Atencion->IdMedicoEgreso = null;
        $this->Atencion->IdCamaEgreso = null;
        $this->Atencion->IdDestinoAtencion = null;
        $this->Atencion->IdTipoAlta = null;
        $this->Atencion->IdCondicionAlta = null;
        $this->Atencion->save();

        // 3.1 REMOVER ESTANCIA
        // $this->removeEstanca();

        // 4. ELIMINAR DIAGNOSTICOS DE EGRESO
        $this->Atencion->AtencionDiagnosticosEgreso()->delete();
        return true;
    }
}