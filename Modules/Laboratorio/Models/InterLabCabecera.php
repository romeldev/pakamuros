<?php

namespace Modules\Laboratorio\Models;

use Illuminate\Database\Eloquent\Model;

class InterLabCabecera extends Model
{
    public $table = 'InterLabCabecera';
    protected $primaryKey = 'identificador';
    protected $dateFormat = 'd-m-Y H:i';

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
        'fnacimiento',
        'cama',
        'dxCodigo',
        'dx',
        'medicoDNI',
        'medicoDocIdent',
        'medico',
        'medicoColegiatura',
        'servicioCodigo',
        'servicio',
        'fechaHoraMuestra',
        'isEstado',
    ];

    protected $casts = [
        'fechaHoraMuestra' => 'datetime',
    ];


    public function detalles(){
        return $this->hasMany(InterLabDetalle::class,'identificador','identificador');
    }
}
