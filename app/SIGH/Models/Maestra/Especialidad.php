<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\MedicoEspecialidad;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use Modules\Common\Models\ServicioCatalogo;
use Modules\Common\Models\Ups;
use Modules\Common\Models\UpsHis;

class Especialidad extends ModelSIGH {

    protected $table = 'Especialidades';
    protected $primaryKey = 'IdEspecialidad';

    const ESTADO_HABILITADO = 1;
    const ESTADO_DESACTIVADO = 0;

    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'TiempoPromedioAtencion',
        'IdServicioCatalogo',
        'Piso',
        'IdUps',
        'IdUpsHis',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdDepartamento' => 'integer',
        'IdTipoServicio2' => 'integer',
        'IdServicioCatalogo' => 'integer',
        'IdUps' => 'integer',
        'IdUpsHis' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Nombre,
                'IdDepartamento' => $item->IdDepartamento,
            ];
        });
    }

    public function especialidadCe()
    {
        return $this->hasOne(EspecialidadCe::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function medicos()
    {
        return $this->hasManyThrough(Medico::class, MedicoEspecialidad::class, 'IdEspecialidad', 'IdMedico', 'IdEspecialidad', 'IdMedico');
    }

    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function programacionesMedicas()
    {
        return $this->hasMany(ProgramacionMedica::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function programaciones() {
        return $this->hasMany(ProgramacionMedica::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function departamento()
    {
        return $this->belongsTo(DepartamentoHospital::class, 'IdDepartamento', 'IdDepartamento');
    }

    public function servicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class,'IdServicioCatalogo')->withDefault();
    }

    public function ups(){
        return $this->belongsTo(Ups::class, 'IdUps');
    }

    public function upsHis(){
        return $this->belongsTo(UpsHis::class, 'IdUpsHis', 'Id');
    }
}
