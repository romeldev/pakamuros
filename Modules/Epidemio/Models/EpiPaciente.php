<?php

namespace Modules\Epidemio\Models;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Atencion;
use Carbon\Carbon;
use Modules\Epidemio\Models\Diabetes\Seguimiento;

class EpiPaciente extends Paciente
{

    public function cuentaDetectoDiabetes()
    {
        return $this->hasOne(Atencion::class, 'IdPaciente', 'IdPaciente')
            ->where(function ($query) {
                $query->whereHas('diagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                })->orWhereHas('atencionDiagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                });
            })
            ->orderBy('FechaIngreso', 'desc');
    }

    public function cePorDiabetes12Meses()
    {
        $now = Carbon::now()->subMonths(12);
        return $this->hasMany(Atencion::class, 'IdPaciente', 'IdPaciente')
            ->where(function ($query) {
                $query->whereHas('diagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                })->orWhereHas('atencionDiagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                });
            })
            ->whereDate('FechaIngreso', '>=', $now->format('Y-m-d'))
            ->where('IdTipoServicio', 1)
            ->orderBy('FechaIngreso', 'desc');
    }

    public function hospPorDiabetes12Meses()
    {
        $now = Carbon::now()->subMonths(12);
        return $this->hasMany(Atencion::class, 'IdPaciente', 'IdPaciente')
            ->where(function ($query) {
                $query->whereHas('diagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                })->orWhereHas('atencionDiagnosticos.diagnostico', function ($query) {
                    $query->where('Descripcion', 'like', '%diabete%');
                });
            })
            ->whereDate('FechaIngreso', '>=', $now->format('Y-m-d'))
            ->where('IdTipoServicio', 3)
            ->orderBy('FechaIngreso', 'desc');
    }

    public function controles(){
        return $this->hasMany(Seguimiento::class, 'IdPaciente', 'IdPaciente')->where('EsControl', 1);
    }

    public function captaciones(){
        return $this->hasMany(Seguimiento::class, 'IdPaciente', 'IdPaciente')->where('EsControl', 0);
    }

    public function getTiempoEnfermedadAttribute()
    {
        $atencion = $this->cuentaDetectoDiabetes;
        if (!$atencion) return [null, null];
        $fecha = $atencion->FechaIngreso;
        $hoy = Carbon::now();
        $interval = $fecha->diff($hoy);
        return [$interval->y, $interval->m];
    }

}
