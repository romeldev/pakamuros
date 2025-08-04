<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\DepartamentoHospital;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\TipoProgramacion;
use Carbon\Carbon;
use Modules\Firma\Models\Doc;
use Modules\Reporte\Traits\ReporteHojaHis;

class ProgramacionMedica extends ModelSIGH {
    
    use ReporteHojaHis;

    protected $table = 'ProgramacionMedica';

    protected $primaryKey = 'IdProgramacion';

    protected $fillable = [
        'IdProgramacion',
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
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdMedico' => 'integer',
        'IdDepartamento' => 'integer',
        'IdTipoProgramacion' => 'integer',
        'IdTurno' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdTipoServicio' => 'integer',
        'Fecha' => 'datetime',
        'FechaReg' => 'datetime',
    ];

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function depatamento()
    {
        return $this->belongsTo(DepartamentoHospital::class, 'IdDepartamento', 'IdDepartamento')->withDefault();
    }

    public function tipoProgramacion()
    {
        return $this->belongsTo(TipoProgramacion::class, 'IdTipoProgramacion', 'IdTipoProgramacion')->withDefault();
    }

    public function turno()
    {
        return $this->belongsTo(Turno::class, 'IdTurno', 'IdTurno')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function citas(){
        return $this->hasMany(Cita::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function docHojaHis()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdProgramacion')
            ->where('TipoReporte', Doc::HOJA_HIS)
            ->withDefault(['TipoReporte' => Doc::HOJA_HIS]);
    }

    public function getCuposAttribute()
    {
        $tiempo = $this->TiempoPromedioAtencion;
        $fechaInicio = $this->FechaInicio->clone();
        $fechaFin = $this->FechaFin->clone();

        $cupos = [];
        //generar listado de cupos
        while($fechaInicio->lt($fechaFin)) {
            $cupos[] = [
                'FechaInicio' => $fechaInicio->format('Y-m-d H:i'),
                'FechaFin' => $fechaInicio->addMinutes($tiempo)->format('Y-m-d H:i'),
            ];
        }

        return collect($cupos);
    }

    public function getFechaInicioAttribute()
    {
        return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraInicio);
    }

    public function getFechaFinAttribute()
    {
        if($this->HoraInicio > $this->HoraFin) {
            return Carbon::parse($this->Fecha->format('d-m-Y').' '.$this->HoraFin)->addDay();
        }else {
            return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraFin);
        }
    }

    //get all programaciones through servicio and limit for Fecha
    public function programacionServicio(){
        return $this->hasManyThrough(
            ProgramacionMedica::class,
            Servicio::class,
            'IdServicio',
            'IdServicio',
            'IdServicio',
            'IdServicio')
            ->whereDate('Fecha', '=', $this->Fecha->format('Y-m-d'));
    }

}
