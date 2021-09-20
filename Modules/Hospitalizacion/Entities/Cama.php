<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Camas";
    protected $primaryKey = "IdCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $with = ['estado_cama', 'paciente', 'estancias_hospitalarias'];
    protected $fillable = [
        "Codigo",
        "IdServicioPropietario",
        "IdServicioUbicacionActual",
        "IdTiposCama",
        "IdCondicionOcupacion",
        "IdEstadoCama",
        "IdPaciente",
        "X",
        "Y",
        "CodigoFisico",
        "EsVirtual"
    ];


    public function estado_cama()
    {
        return $this->hasOne(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function getServicioPacienteActualAttribute()
    {
        $atenciones = Atencion::where('IdPaciente', 129160)->pluck('IdAtencion')->toArray();

    }

//    public function estancias_hospitalarias()
//    {
//        //$atenciones = Atencion::where('IdPaciente', 129160)->pluck('IdAtencion')->toArray();
//        //return Atencion::where('IdPaciente', $IdPaciente)->pluck('IdAtencion')->toArray();
//        //$atenciones = Atencion::getNumerosAtencion($this->IdPaciente);
//
//        return $this
//            ->hasMany(AtencionEstanciaHospitalaria::class, 'IdCama', 'IdCama')
//            ->leftJoin('Camas', 'AtencionesEstanciaHospitalaria.IdCama', 'Camas.IdCama')
//            ->whereRaw("AtencionesEstanciaHospitalaria.IdAtencion in (select IdAtencion from Atenciones where IdPaciente = Camas.IdPaciente)")
////            ->whereIn('IdAtencion', $atenciones)
////            ->whereNull('FechaDesocupacion')
//            ->orderBy('Secuencia', 'desc');
//    }
}
