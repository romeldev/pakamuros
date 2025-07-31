<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\SubClasificacionDx;

class AtencionAlta extends ModelSIGH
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

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function saveData($request)
    {
        $fecha = $request->Fecha? Carbon::parse($request->Fecha): now();

        // 1. GUARDAR DATOS DE ATENCION
        $this->Atencion->FechaEgreso = $fecha->format('Y-m-d');
        $this->Atencion->HoraEgreso = $fecha->format('H:i');
        $this->Atencion->IdServicioEgreso = $request->IdServicio;
        $this->Atencion->IdMedicoEgreso = $request->IdMedico;
        $this->Atencion->IdCamaEgreso = $request->IdCama;
        $this->Atencion->IdDestinoAtencion = $request->IdDestino;
        $this->Atencion->IdTipoAlta = $request->IdTipo;
        $this->Atencion->IdCondicionAlta = $request->IdCondicion;
        $this->Atencion->save();

        // 2. GUARDAR DATOS DE ALTA
        $this->Pronostico = $request->Pronostico;
        $this->Recomendaciones = $request->Recomendaciones;
        $this->EnfermedadActual = $request->Enfermedad;
        $this->NroActaDef = $request->NroActaDef;
        $this->ProcQuirurgicos = $request->Procedimientos;
        $this->Tratamientos = $request->Tratamientos;
        $this->save();

        // 3. GUARDAR ESTANCIA
        $estancia = $this->Atencion->EstanciaActual;
        if($estancia) {
            $estancia->FechaDesocupacion = $fecha->format('Y-m-d');
            $estancia->HoraDesocupacion = $fecha->format('H:i');
            $estancia->DiasEstancia = $estancia->calDiasEstancia();
            $estancia->IdUsuarioAuditoria = auth()->id();
            $estancia->save();

            if($estancia->IdCama) {
                Cama::desocupar($this->Atencion->IdPaciente);
            }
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

        // 5. Dar el alta medica a la cuenta
        $this->Atencion->Cuenta->IdEstado = EstadoCuenta::ALTA_MEDICA;
        $this->Atencion->Cuenta->save();

        $this->Atencion->ultimaEvolucion->SeHospitaliza = true;
        $this->Atencion->ultimaEvolucion->save();

        return $this;
    }

    public function deleteData($request)
    {
        // 1. GUARDAR DATOS DE ATENCION
        $this->Atencion->update([
            'FechaEgreso' => null,
            'HoraEgreso' => null,
            'IdServicioEgreso' => null,
            'IdMedicoEgreso' => null,
            'IdCamaEgreso' => null,
            'IdDestinoAtencion' => null,
            'IdTipoAlta' => null,
            'IdCondicionAlta' => null,
        ]);

        // 2. GUARDAR DATOS DE ALTA
        $this->update([
            'Pronostico' => null,
            'RecomendacionesyTratamiento' => null,
            'EnfermedadActual' => null,
            'NroActaDef' => null,
            'ProcQuirurgicos' => null,
            'Tratamientos' => null,
        ]);

        // 3. GUARDAR ESTANCIA
        $estancia = $this->Atencion->EstanciaActual;
        if($estancia) {
            $estancia->update([
                'FechaDesocupacion' => null,
                'HoraDesocupacion' => null,
                'DiasEstancia' => null,
                'IdUsuarioAuditoria' => null,
            ]);
        }

        // 4. GUARDAR DIAGNOSTICOS
        $this->Atencion->AtencionDiagnosticosEgreso()->delete();

        // 5. GUARDAR MOTIVO DE ANULACION
        $this->Atencion->MotivoEliminarAlta()->create([
            'motivo' => $request->Motivo,
            'idusuario' => auth()->id(),
            'fecha' => now(),
        ]);

        // 5. Revertir alta medica a la cuenta
        $this->Atencion->Cuenta->IdEstado = EstadoCuenta::ABIERTO;
        $this->Atencion->Cuenta->save();
        $this->Atencion->ultimaEvolucion->SeHospitaliza = false;
        $this->Atencion->ultimaEvolucion->save();

        return true;
    }
}