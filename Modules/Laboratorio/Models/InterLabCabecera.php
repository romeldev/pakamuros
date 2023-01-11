<?php

namespace Modules\Laboratorio\Models;

use Illuminate\Database\Eloquent\Model;

class InterLabCabecera extends Model
{
    public $table = 'InterLabCabecera';
    protected $primaryKey = 'identificador';

    protected $fillable = [
        'num_orden',
        'Historia',
        'PacienteEmail',
        'PacienteFiliacion',
        'PacienteId',
        'PacienteTipoDocumento',
        'PacienteDocumento',
        'aPaterno',
        'aMaterno',
        'primerNombre',
        'segundoNombre',
        'sexo',
        'fechaNacimiento',
        'cama',
        'dxCodigo',
        'dx',
        'medicoDNI',
        'medico',
        'servicioCodigo',
        'fechaHoraMuestra',
        'isEstado',
        'medicoColegiatura',
        'servicio',
    ];


    public function detalles(){
        return $this->hasMany(InterLabDetalle::class,'identificador','identificador');
    }
}
