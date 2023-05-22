<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Prescripcion extends Model
{
    protected $table = 'v_ox_prescripciones_generales AS v_pres';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha_apertura', 'fecha_cierre', 'fecha_last_cal'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_apertura' => 'datetime:d-m-Y',
        'fecha_cierre' => 'datetime:d-m-Y',
        'fecha_last_cal' => 'datetime:d-m-Y',
        'last_date_update' => 'datetime:d-m-Y',
        'last_time_update' => 'datetime:h:i A',
        'hora_apertura' => 'datetime:h:i A',
        'hora_cierre' => 'datetime:h:i A',
        'hora_last_cal' => 'datetime:h:i A',
    ];

    public function getCarbonFechaInicioAttribute()
    {
        if ($this->fecha_last_cal != null) {
            return   new Carbon(date('Y-m-d', strtotime($this->fecha_last_cal)) . " " . date('H:i', strtotime($this->hora_last_cal)));
        }
        return   new Carbon(date('Y-m-d', strtotime($this->fecha_apertura)) . " " . date('H:i', strtotime($this->hora_apertura)));
    }

    public function getCarbonFechaCierreAttribute()
    {
        return   new Carbon(date('Y-m-d', strtotime($this->fecha_cierre)) . " " . date('H:i', strtotime($this->hora_cierre)));
    }
    public function getMedicoAttribute()
    {
        $medico = DB::connection('sqlsrv_sigh')->table('Empleados AS emp')
            ->select(
                DB::raw("emp.ApellidoPaterno + ' ' + emp.ApellidoMaterno + ' ' + COALESCE(emp.Nombres,'') AS ApellidosNombres"),
                "med.Colegiatura"
            )
            ->join("Medicos AS med", "emp.IdEmpleado", "med.IdEmpleado")
            ->where([["emp.IdEmpleado", $this->id_empleado_prescribe]])
            ->first();
        return $medico ?? ['ApellidosNombres' => null, 'Colegiatura' => null];
    }
    /**
     * The contenedores that belong to the prescripcion.
     */
    public function contenedores()
    {
        return $this->belongsToMany('App\Models\Oxigeno\Contenedor', "ox_prescripcion_contenedor", "id_ox_prescripcion", "id_ox_contenedor", "id", "id");
    }
}
