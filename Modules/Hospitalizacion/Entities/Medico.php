<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Medicos";
    public $timestamps = false;
    protected $primaryKey = "IdMedico";
    public $incrementing = true;
    protected $fillable = [
        "IdMedico",
        "Colegiatura",
        "IdEmpleado",
        "LoteHIS",
        "idColegioHIS",
        "rne",
        "egresado",
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }



}
