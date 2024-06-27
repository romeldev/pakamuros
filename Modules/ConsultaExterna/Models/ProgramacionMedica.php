<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;

class ProgramacionMedica extends ModelSIGH {

    protected $table = 'ProgramacionMedica';

    protected $primaryKey = 'IdProgramacion';

    public $timestamps = false;

    protected $fillable = [
        'IdMedico',
        'IdDepartamento',
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdTipoProgramacion',
        'Descripcion',
        'IdTurno',
        'IdEspecialidad',
        'Color',
        'IdServicio',
        'IdTipoServicio',
        'FechaReg',
        'TiempoPromedioAtencion',
        'HoraFinProgramacion',
        'IdPeriodoProgramacion',
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdMedico' => 'integer',
        'IdDepartamento' => 'integer',
        'Fecha' => 'datetime',
        'IdTipoProgramacion' => 'integer',
        'IdTurno' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdTipoServicio' => 'integer',
        'HoraFinProgramacion' => 'integer',
        'IdPeriodoProgramacion' => 'integer',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }
}
