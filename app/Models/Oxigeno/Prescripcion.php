<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Prescripcion extends Model
{
    protected $table = 'ox_prescripciones';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha_apertura', 'fecha_cierre'];
    protected $fillable = [
        'id',
        'id_empleado_prescribe',
        'id_empleado_apertura',
        'id_empleado_cierre',
        'id_paciente',
        'id_atencion',
        'lote',
        'cantidad',
        'fecha_apertura',
        'hora_apertura',
        'fecha_cierre',
        'hora_cierre',
        'receta',
        'estado',
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_apertura' => 'datetime:d-m-Y',
        'fecha_cierre' => 'datetime:d-m-Y',
        'hora_apertura' => 'datetime:h:i A',
        'hora_cierre' => 'datetime:h:i A',
    ];

    public function getCarbonAperturaAttribute()
    {
        return   new Carbon(date('Y-m-d', strtotime($this->fecha_apertura)) . " " . date('H:i', strtotime($this->hora_apertura)));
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
}
